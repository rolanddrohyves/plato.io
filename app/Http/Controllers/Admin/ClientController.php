<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        // Recherche
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par type
        if ($request->has('client_type') && $request->client_type != '') {
            $query->where('client_type', $request->client_type);
        }

        $clients = $query->withCount('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.clients.index', compact('clients'));
    }

    public function show(Client $client)
    {
        $client->load(['user']);

        // Statistiques des commandes
        $orderStats = [
            'total_orders' => $client->orders()->count(),
            'total_spent' => $client->orders()->where('status', 'delivered')->sum('total'),
            'last_order_date' => $client->orders()->latest()->first()?->created_at,
        ];

        // Dernières commandes
        $recentOrders = $client->orders()
            ->with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.clients.show', compact('client', 'orderStats', 'recentOrders'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'client_type' => 'required|in:individual,company,reseller,vip',
            'company' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'credit_limit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'addresses' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->has('addresses')) {
            $validated['addresses'] = json_encode($request->addresses);
        }

        $client->update($validated);

        // Mettre à jour l'utilisateur associé
        if ($client->user) {
            $client->user->update([
                'name' => $client->first_name . ' ' . $client->last_name,
                'email' => $client->email,
                'phone' => $client->phone,
            ]);
        }

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client mis à jour avec succès !');
    }

    public function destroy(Client $client)
    {
        // Vérifier si le client a des commandes
        if ($client->orders()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un client qui a des commandes.');
        }

        // Supprimer l'utilisateur associé
        if ($client->user) {
            $client->user->delete();
        }

        Client::destroy($client->id);

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client supprimé avec succès !');
    }

    public function orders(Client $client)
    {
        $orders = $client->orders()
            ->with(['user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.clients.orders', compact('client', 'orders'));
    }

    public function addLoyaltyPoints(Request $request, Client $client)
    {
        $validated = $request->validate([
            'points' => 'required|integer|min:1',
            'action' => 'required|in:add,subtract',
        ]);

        if ($request->action === 'add') {
            $client->increment('loyalty_points', $request->points);
        } else {
            $client->decrement('loyalty_points', $request->points);
        }

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Points de fidélité mis à jour avec succès !');
    }

    public function export()
    {
        $clients = Client::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="clients_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($clients) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Nom',
                'Email',
                'Téléphone',
                'Type',
                'Entreprise',
                'Points fidélité',
                'Statut'
            ]);

            foreach ($clients as $client) {
                fputcsv($file, [
                    $client->first_name . ' ' . $client->last_name,
                    $client->email,
                    $client->phone ?? '',
                    $client->client_type,
                    $client->company ?? '',
                    $client->loyalty_points ?? 0,
                    $client->is_active ? 'Actif' : 'Inactif'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
