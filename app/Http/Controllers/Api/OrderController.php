<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // GET /api/orders (Listar órdenes de más recientes a más antiguas)
    public function index()
    {
        return response()->json(Order::orderBy('created_at', 'desc')->get(), 200);
    }

    // GET /api/orders/{id}
    public function show($id)
    {
        $order = Order::findOrFail($id);
        return response()->json($order, 200);
    }

    // GET /api/orders/invoice/{invoice}
    public function searchByInvoice($invoice)
    {
        $order = Order::where('invoice_number', $invoice)->firstOrFail();
        return response()->json($order, 200);
    }

    // POST /api/orders
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number'     => 'required|string|max:100|unique:orders,invoice_number',
            'customer_number'    => 'required|integer|exists:customers,id',
            'created_by_user_id' => 'nullable|integer|exists:users,id',
            'order_date'         => 'required|date',
            'notes'              => 'nullable|string',
        ]);

        $validated['current_status'] = 'Ordered';
        $validated['created_by_user_id'] = $validated['created_by_user_id'] ?? (auth()->id() ?? 1);

        $order = Order::create($validated);
        return response()->json($order, 201);
    }

    // PUT /api/orders/{id}
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'invoice_number'  => 'sometimes|required|string|max:100|unique:orders,invoice_number,' . $order->id,
            'customer_number' => 'sometimes|required|integer|exists:customers,id',
            'order_date'      => 'sometimes|required|date',
            'notes'           => 'nullable|string',
            'current_status'  => 'sometimes|required|string|in:Ordered,In process,In route,Delivered',
        ]);

        $order->update($validated);
        return response()->json($order, 200);
    }

    // DELETE /api/orders/{id} (Soft Delete / Archivar)
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json(['message' => 'Order archived successfully'], 200);
    }

    // GET /api/orders/archived
    public function archived()
    {
        return response()->json(Order::onlyTrashed()->get(), 200);
    }
}