<?php

namespace App\Http\Controllers;

use App\Models\HeavyOrder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HeavyOrderController extends Controller
{
    public function index()
    {
        $orders = HeavyOrder::latest()->paginate(10);
        return view('admin.heavy-orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $orderNumber = HeavyOrder::generateNextNumber();
        return view('admin.heavy-orders.create', compact('orderNumber'));
    }

   public function store(Request $request)
{
    $rules = [
        'order_number'   => 'required|unique:heavy_orders,order_number',
        'order_type'     => 'required|string',
        'weight'         => 'nullable|numeric|min:0',
        'volume'         => 'nullable|numeric|min:0',
        'product_type'   => 'required|string',
        'city'           => 'nullable|string',
        'ordering_date'  => 'required|date',
        'payment_status' => ['required', Rule::in(['pending','paid_online','cod','installments','failed'])],
        'image'          => 'nullable|image|max:2048',
        'note'           => 'nullable|string',
        'purchase_price' => 'nullable|numeric|min:0',
        'sale_price'     => 'nullable|numeric|min:0',
        'customer_phone' => 'nullable|string',
        'status'         => ['required', Rule::in(['pending','in_transit','delivered','rejected','canceled'])],
    ];

    if ($request->filled('delivery_date')) {
        $rules['delivery_date'] = 'date|after_or_equal:ordering_date';
    }

    $data = $request->validate($rules);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('heavy-orders', 'public');
    }

    HeavyOrder::create($data);

    return redirect()->route('admin.heavy-orders.index')->with('success', 'تم تحديث الطلب الثقيل بنجاح.');
    }


    public function edit(HeavyOrder $heavyOrder)
    {
        return view('admin.heavy-orders.edit', compact('heavyOrder'));
    }

    public function update(Request $request, HeavyOrder $heavyOrder)
    {
        $data = $request->validate([
            'order_number'   => 'required|unique:heavy_orders,order_number,'.$heavyOrder->id,
            'order_type'     => 'required|string',
            'weight'         => 'nullable|numeric|min:0',
            'volume'         => 'nullable|numeric|min:0',
            'product_type'   => 'required|string',
            'city'           => 'nullable|string',
            'ordering_date'  => 'nullable|date',
            'delivery_date'  => 'nullable|date|after_or_equal:ordering_date',
            'payment_status' => ['required', Rule::in(['pending','paid_online','cod','installments','failed'])],
            'image'          => 'nullable|image|max:2048',
            'note'           => 'nullable|string',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'customer_phone' => 'nullable|string',
            'status'         => ['required', Rule::in(['pending','in_transit','delivered','rejected','canceled'])],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('heavy-orders', 'public');
        }

        if (empty($data['ordering_date'])) {
            $data['ordering_date'] = now();
        }

        $heavyOrder->update($data);

        return redirect()->route('admin.heavy-orders.index')
                         ->with('success', 'تم تحديث الطلب الثقيل بنجاح.');
    }

    public function destroy(HeavyOrder $heavyOrder)
    {
        $heavyOrder->delete();
        return back()->with('success', 'تم حذف الطلب الثقيل.');
    }
}
