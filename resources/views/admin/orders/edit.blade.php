@extends('layout.admin')

@section('content')
@section('header', 'تعديل الطلب')

<div class="container mt-4">
    <!-- Back Button -->
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-4">رجوع</a>

    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Order Number (Read-only but submitted) -->
        <div class="mb-3">
            <label for="order_number" class="form-label">رقم الطلب *</label>
            <input 
                type="text" 
                id="order_number_display" 
                class="form-control" 
                value="{{ $order->order_number }}" 
                readonly
            >
            <input type="hidden" name="order_number" value="{{ $order->order_number }}">
        </div>

        <!-- Ordering Date -->
        <div class="mb-3">
            <label for="ordering_date" class="form-label">تاريخ الطلب</label>
            <input 
                type="text"
                id="ordering_date"
                class="form-control"
                value="{{ $order->ordering_date ? $order->ordering_date->format('m/d/Y h:i A') : '' }}"
                readonly
            >
        </div>

        <!-- Delivery Date -->
        <div class="mb-3">
            <label for="delivery_date" class="form-label">تاريخ التسليم</label>
            <input 
                type="datetime-local" 
                id="delivery_date" 
                name="delivery_date" 
                class="form-control" 
                value="{{ $order->delivery_date ? $order->delivery_date->format('Y-m-d\TH:i') : '' }}"
            >
        </div>

        <!-- Payment Status -->
        <div class="mb-3">
            <label for="payment_status" class="form-label">حالة الدفع</label>
            <select 
                id="payment_status" 
                name="payment_status" 
                class="form-select" 
                required
            >
                @foreach(['pending' => 'قيد الانتظار', 'paid_online' => 'مدفوع اونلاين', 'cod' => 'الدفع عند الاستلام', 'installments' => 'أقساط', 'failed' => 'فشل الدفع'] as $value => $label)
                    <option value="{{ $value }}" {{ $order->payment_status === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Upload File (Optional) -->
        <div class="mb-3">
            <label for="image" class="form-label">رفع صورة / ملف (اختياري)</label>
            <input 
                type="file" 
                id="image" 
                name="image" 
                class="form-control"
            >
            @if($order->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $order->image) }}" alt="صورة الطلب" class="img-thumbnail" style="max-width: 200px;">
                </div>
            @endif
        </div>

        <!-- Note -->
        <div class="mb-3">
            <label for="note" class="form-label">ملاحظة</label>
            <textarea 
                id="note" 
                name="note" 
                class="form-control"
            >{{ $order->note }}</textarea>
        </div>

        <!-- Purchase Price (Optional) -->
        <div class="mb-3">
            <label for="purchase_price" class="form-label">سعر الشراء (اختياري)</label>
            <input 
                type="number" 
                step="0.01" 
                id="purchase_price" 
                name="purchase_price" 
                class="form-control"
                value="{{ $order->purchase_price }}"
            >
        </div>

        <!-- Selling Price (Optional) -->
        <div class="mb-3">
            <label for="selling_price" class="form-label">سعر البيع (اختياري)</label>
            <input 
                type="number" 
                step="0.01" 
                id="selling_price" 
                name="selling_price" 
                class="form-control"
                value="{{ $order->selling_price }}"
            >
        </div>

        <!-- City -->
        <div class="mb-3">
            <label for="city" class="form-label">المدينة</label>
            <input 
                type="text" 
                id="city" 
                name="city" 
                class="form-control" 
                value="{{ $order->city }}" 
                required
            >
        </div>

        <!-- Customer Phone -->
        <div class="mb-3">
            <label for="customer_phone" class="form-label">هاتف العميل (اختياري)</label>
            <input 
                type="text" 
                id="customer_phone" 
                name="customer_phone" 
                class="form-control" 
                value="{{ $order->customer_phone }}"
            >
        </div>

        <!-- Order Status -->
        <div class="mb-3">
            <label for="status" class="form-label">حالة الطلب</label>
            <select 
                id="status" 
                name="status" 
                class="form-select" 
                required
            >
                @foreach(['pending' => 'قيد الانتظار', 'in_transit' => 'قيد التوصيل', 'delivered' => 'تم التوصيل', 'rejected' => 'مرفوض', 'canceled' => 'ملغي'] as $value => $label)
                    <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </form>
</div>
@endsection
