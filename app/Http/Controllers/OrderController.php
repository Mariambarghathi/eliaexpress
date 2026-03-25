<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $start = $request->query('start');
        $orderNumber = Order::generateNextNumber($start);
        return view('admin.orders.create', compact('orderNumber'));
    }

    public function store(Request $request)
    {
        // Convert empty strings to null for optional fields
        $request->merge([
            'purchase_price' => $request->purchase_price ?: null,
            'sale_price'     => $request->sale_price ?: null,
            'delivery_date'  => $request->delivery_date ?: null,
        ]);

        $data = $request->validate([
            'order_number'   => 'required|unique:orders,order_number',
            'ordering_date'  => 'required|date',
            'delivery_date'  => 'nullable|date|after_or_equal:ordering_date',
            'payment_status' => ['required', Rule::in(['pending','paid_online','cod','installments','failed'])],
            'image'          => 'nullable|image|max:2048',
            'note'           => 'nullable|string',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'city'           => 'required|string',
            'customer_phone' => 'nullable|string',
            'status'         => ['required', Rule::in(['pending','in_transit','delivered','rejected','canceled'])],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('orders', 'public');
        }

        Order::create($data);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم إضافة الطلب بنجاح.');
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        // Convert empty strings to null for optional fields
        $request->merge([
            'purchase_price' => $request->purchase_price ?: null,
            'sale_price'     => $request->sale_price ?: null,
            'delivery_date'  => $request->delivery_date ?: null,
        ]);

        $data = $request->validate([
            'order_number'   => 'required|unique:orders,order_number,' . $order->id,
            'ordering_date'  => 'required|date',
            'delivery_date'  => 'nullable|date|after_or_equal:ordering_date',
            'payment_status' => ['required', Rule::in(['pending','paid_online','cod','installments','failed'])],
            'image'          => 'nullable|image|max:2048',
            'note'           => 'nullable|string',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'city'           => 'required|string',
            'customer_phone' => 'nullable|string',
            'status'         => ['required', Rule::in(['pending','in_transit','delivered','rejected','canceled'])],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('orders', 'public');
        }

        $order->update($data);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'تم تحديث الطلب بنجاح.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', 'تم حذف الطلب.');
    }
}
