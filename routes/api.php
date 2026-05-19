<?php

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/arduino/pending-orders', function () {
    $pending = Order::where('status', 'Pending')
        ->orderBy('order_id')
        ->pluck('order_id');

    return response()->json([
        'pending_orders' => $pending,
    ]);
});

Route::get('/arduino/order/{id}', function ($id) {
    $order = Order::with(['customer.user', 'items.product', 'items.shop', 'collectionSlot'])
        ->where('order_id', $id)
        ->first();

    if (!$order) {
        return response()->json(['error' => 'Order not found'], 404);
    }

    return response()->json([
        'order_id' => $order->order_id,
        'customer_name' => $order->customer?->user?->firstname . ' ' . $order->customer?->user?->lastname,
        'total' => $order->totalamount,
        'status' => $order->status,
        'items' => $order->items->map(fn($i) => [
            'product' => $i->product?->product_name ?? 'Unknown',
            'quantity' => $i->quantity,
            'shop' => $i->shop?->shop_name ?? '',
        ]),
        'collection' => $order->collectionSlot ? [
            'day' => $order->collectionSlot->day_of_week,
            'time' => $order->collectionSlot->time_range,
        ] : null,
    ]);
});

Route::post('/arduino/complete-order', function (Request $request) {
    $data = $request->validate([
        'order_id' => 'required|integer|exists:ORDERS,order_id',
    ]);

    $order = Order::findOrFail($data['order_id']);

    if ($order->status !== 'Pending') {
        return response()->json(['error' => 'Order is not in Pending status'], 400);
    }

    $order->update(['status' => 'Collected']);

    return response()->json([
        'success' => true,
        'order_id' => $order->order_id,
        'new_status' => 'Collected',
    ]);
});
