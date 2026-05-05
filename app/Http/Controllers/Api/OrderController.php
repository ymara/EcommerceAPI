<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {   
        $orders = $request->user()
            ->orders()
            ->with(['items.product', 'payment'])
            ->latest()
            ->paginate(10);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'shipping_address' => 'required|string',
        ]);

        $total = 0;
        $orderItems = [];

        foreach ($data['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($product->stock < $item['quantity']) {
                return response()->json([
                    'message' => "Stock insuffisant pour : {$product->name}"
                ], 422);
            }

            $total += $product->price * $item['quantity'];
            $orderItems[] = [
                'product_id' => $product->id,
                'quantity'   => $item['quantity'],
                'unit_price' => $product->price,
            ];

            $product->decrement('stock', $item['quantity']);
        }

        $order = $request->user()->orders()->create([
            'status'           => 'pending',
            'total_amount'     => $total,
            'shipping_address' => $data['shipping_address'],
        ]);

        $order->items()->createMany($orderItems);

        return response()->json($order->load(['items.product', 'payment']), 201);
    }

    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);
        return response()->json($order->load(['items.product', 'payment']));
    }
}