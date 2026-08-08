<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Client;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['client', 'user']);

        // Filtre par statut
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filtre par date
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['client', 'user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,confirmed,shipped,delivered,cancelled,returned',
        ]);

        $order->update([
            'status' => $validated['status'],
            'processing_date' => $validated['status'] === 'processing' ? now() : $order->processing_date,
            'shipping_date' => $validated['status'] === 'shipped' ? now() : $order->shipping_date,
            'delivery_date' => $validated['status'] === 'delivered' ? now() : $order->delivery_date,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Statut de la commande mis à jour avec succès !');
    }

    public function generateInvoice(Order $order)
    {
        $order->load(['client', 'items.product']);

        // Logique de génération de facture (PDF)
        // Vous pouvez utiliser Dompdf ou autre bibliothèque

        return view('admin.orders.invoice', compact('order'));
    }

    public function cancel(Order $order)
    {
        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Cette commande ne peut pas être annulée.');
        }

        $order->update([
            'status' => 'cancelled',
            'cancellation_date' => now(),
        ]);

        // Libérer le stock
        foreach ($order->items as $item) {
            $product = $item->product;
            if ($product) {
                $product->update([
                    'stock_quantity' => $product->stock_quantity + $item->quantity
                ]);
            }
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Commande annulée avec succès !');
    }

    public function export(Request $request)
    {
        $query = Order::with(['client']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="commandes_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'N° Commande',
                'Client',
                'Total',
                'Statut',
                'Paiement',
                'Date'
            ]);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->client->name ?? '',
                    $order->total,
                    $order->status_label,
                    $order->payment_status_label,
                    $order->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
