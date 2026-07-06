<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display customer's orders
     */
    public function customerIndex()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Display order details
     */
    public function customerShow(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $items = $order->items;

        return view('customer.orders.show', compact('order', 'items'));
    }

    /**
     * Cancel customer order
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return redirect()->back()->with('error', 'Order cannot be cancelled at this stage.');
        }

        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('customer.orders.show', $order)->with('success', 'Order cancelled successfully.');
    }

    /**
     * Display vendor's orders
     */
    public function vendorIndex()
    {
        $vendorId = auth()->id();

        $orders = OrderItem::where('vendor_id', $vendorId)
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('vendor.orders.index', compact('orders'));
    }

    /**
     * Display vendor's order details
     */
    public function vendorShow(Order $order)
    {
        // Check if the order has items for this vendor
        $hasAccess = $order->items()->where('vendor_id', auth()->id())->exists();

        if (!$hasAccess) {
            abort(403);
        }

        $items = $order->items()->where('vendor_id', auth()->id())->get();

        return view('vendor.orders.show', compact('order', 'items'));
    }

    /**
     * Update order status (vendor only)
     */
    public function updateStatus(Request $request, Order $order)
    {
        // Check if order has items for this vendor
        $hasAccess = $order->items()->where('vendor_id', auth()->id())->exists();

        if (!$hasAccess || auth()->user()->role !== 'vendor') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Order status updated');
    }
}
