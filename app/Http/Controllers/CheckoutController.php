<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Show checkout form
     */
    public function index()
    {
        $cart = auth()->user()->cart;

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('customer.cart')->with('error', 'Your cart is empty');
        }

        return view('customer.checkout', compact('cart'));
    }

    /**
     * Process the order
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => 'required|string',
        ]);

        $cart = auth()->user()->cart;

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('customer.cart')->with('error', 'Your cart is empty');
        }

        // Verify all products have sufficient stock
        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return redirect()->back()->with('error', 'Insufficient stock for ' . $item->product->name);
            }
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $cart->items->sum(function ($item) {
                return $item->quantity * $item->price;
            }),
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'phone' => $request->phone,
        ]);

        // Create order items and update stock
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'vendor_id' => $item->product->vendor_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->quantity * $item->price,
            ]);

            // Reduce product stock
            $item->product->decrement('stock', $item->quantity);
        }

            // Clear cart
        $cart->items()->delete();

        return redirect()->route('checkout.confirmation', $order)->with('success', 'Order placed successfully!');
    }

    /**
     * Show order confirmation page
     */
    public function confirmation(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $items = $order->items;

        return view('customer.order-confirmation', compact('order', 'items'));
    }
}
