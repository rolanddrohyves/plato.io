<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Votre panier est vide');
        }

        $total = $this->calculateTotal($cart);
        $client = Auth::user()->client ?? null;
        $shipping_cost = $this->calculateShipping($total);

        return view('front.checkout', compact('cart', 'total', 'client', 'shipping_cost'));
    }

    public function process(Request $request)
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Votre panier est vide');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'required|string|max:100',
            'payment_method' => 'required|in:cash,card,mobile_money,bank_transfer',
            'notes' => 'nullable|string',
        ]);

        $total = $this->calculateTotal($cart);
        $shipping_cost = $this->calculateShipping($total);

        // Créer la commande
        $order = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'client_id' => $this->getOrCreateClient($validated)->id,
            'user_id' => Auth::id() ?? 1,
            'order_type' => 'online',
            'status' => 'pending',
            'payment_status' => 'pending',
            'shipping_status' => 'pending',
            'order_date' => now(),
            'subtotal' => $total,
            'discount' => 0,
            'tax' => $total * 0.18, // TVA 18%
            'shipping_cost' => $shipping_cost,
            'insurance_cost' => 0,
            'total' => $total + ($total * 0.18) + $shipping_cost,
            'shipping_address' => json_encode([
                'address' => $validated['address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'] ?? '',
                'country' => $validated['country'],
            ]),
            'billing_address' => json_encode([
                'address' => $validated['address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'] ?? '',
                'country' => $validated['country'],
            ]),
            'shipping_method' => 'standard',
            'notes' => $validated['notes'] ?? null,
            'payment_method' => $validated['payment_method'],
        ]);

        // Créer les items
        foreach ($cart as $id => $item) {
            $product = \App\Models\Product::find($id);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'discount' => 0,
                'total' => $item['price'] * $item['quantity'],
                'warranty_months' => $product->warranty_months ?? 12,
            ]);

            // Réduire le stock
            if ($product) {
                $product->decrement('stock_quantity', $item['quantity']);
            }
        }

        // Vider le panier
        Session::forget('cart');

        // Rediriger vers la page de confirmation
        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        return view('front.checkout-success', compact('order'));
    }

    public function cancel()
    {
        return redirect()->route('shop.index')->with('error', 'Paiement annulé');
    }

    private function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    private function calculateShipping($total)
    {
        // Livraison gratuite pour les commandes > 100 000 FCFA
        if ($total >= 100000) {
            return 0;
        }
        return 5000;
    }

    private function getOrCreateClient($data)
    {
        $user = Auth::user();

        if ($user && $user->client) {
            // Mettre à jour les informations du client
            $user->client->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ]);
            return $user->client;
        }

        // Créer un nouveau client
        return Client::create([
            'user_id' => $user->id ?? null,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);
    }
}
