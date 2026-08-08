<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = $this->calculateTotal($cart);

        return view('front.cart', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock_quantity <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Ce produit n\'est plus en stock'
            ], 422);
        }

        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->final_price,
                'quantity' => 1,
                'image' => $product->image,
                'max_quantity' => $product->stock_quantity,
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté au panier',
            'cart_count' => $this->getCartCount(),
            'cart_total' => $this->calculateTotal($cart),
        ]);
    }

    public function update(Request $request, $id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $quantity = $request->input('quantity', 1);

            // Vérifier le stock
            $product = Product::find($id);
            if ($product && $quantity > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Quantité demandée non disponible en stock'
                ], 422);
            }

            if ($quantity <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['quantity'] = $quantity;
            }

            Session::put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Panier mis à jour',
            'cart_count' => $this->getCartCount(),
            'cart_total' => $this->calculateTotal($cart),
        ]);
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produit retiré du panier',
            'cart_count' => $this->getCartCount(),
            'cart_total' => $this->calculateTotal($cart),
        ]);
    }

    public function clear()
    {
        Session::forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Panier vidé',
        ]);
    }

    public function getCartCount()
    {
        $cart = Session::get('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }

    private function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}
