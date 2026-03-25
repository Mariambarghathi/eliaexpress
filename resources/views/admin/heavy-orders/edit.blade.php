@extends('layout.admin')

@section('content')
@section('header', 'تعديل الطلبات الثقيلة')

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('admin.heavy-orders.index') }}" class="btn btn-secondary">رجوع</a>
        </div>
    <form action="{{ route('admin.heavy-orders.update', $heavyOrder->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- رقم الطلب --}}
        <div class="mb-3">
            <label class="form-label">رقم الطلب</label>
            <input type="text" name="order_number" class="form-control" value="{{ old('order_number', $heavyOrder->order_number) }}" readonly>
        </div>

        {{-- نوع الطلب --}}
        <div class="mb-3">
            <label class="form-label">نوع الطلب</label>
            <select name="order_type" id="order_type" class="form-control">
                @foreach(['Container', 'Truck', 'Ship', 'Other'] as $type)
                    <option value="{{ $type }}" {{ old('order_type', $heavyOrder->order_type) === $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- نوع مخصص --}}
        <div class="mb-3" id="custom_type_div" style="display: {{ old('order_type', $heavyOrder->order_type) === 'Other' ? 'block' : 'none' }};">
            <label class="form-label">نوع مخصص</label>
            <input type="text" name="custom_type" class="form-control" value="{{ old('custom_type', $heavyOrder->custom_type) }}">
        </div>

        {{-- الوزن --}}
        <div class="mb-3">
            <label class="form-label">الوزن (طن)</label>
            <input type="number" step="0.01" name="weight" class="form-control" value="{{ old('weight', $heavyOrder->weight) }}">
        </div>

        {{-- الحجم --}}
        <div class="mb-3">
            <label class="form-label">الحجم (م³)</label>
            <input type="number" step="0.01" name="volume" class="form-control" value="{{ old('volume', $heavyOrder->volume) }}">
        </div>

        {{-- نوع المنتج --}}
        <div class="mb-3">
            <label class="form-label">نوع المنتج</label>
            <input type="text" name="product_type" class="form-control" value="{{ old('product_type', $heavyOrder->product_type) }}">
        </div>

        {{-- المدينة --}}
        <div class="mb-3">
            <label class="form-label">المدينة</label>
            <input type="text" name="city" class="form-control" value="{{ old('city', $heavyOrder->city) }}">
        </div>

        {{-- تاريخ الطلب --}}
        <div class="mb-3">
            <label class="form-label">تاريخ الطلب</label>
            <input type="datetime-local" name="ordering_date" class="form-control" value="{{ old('ordering_date', optional($heavyOrder->ordering_date)->format('Y-m-d\TH:i')) }}">
        </div>

        {{-- تاريخ التسليم --}}
        <div class="mb-3">
            <label class="form-label">تاريخ التسليم</label>
            <input type="datetime-local" name="delivery_date" class="form-control" value="{{ old('delivery_date', optional($heavyOrder->delivery_date)->format('Y-m-d\TH:i')) }}">
        </div>

        {{-- حالة الدفع --}}
        <div class="mb-3">
            <label class="form-label">حالة الدفع</label>
            <select name="payment_status" class="form-control">
                @php
                    $paymentStatuses = [
                        'pending' => 'قيد الانتظار',
                        'paid_online' => 'مدفوع أونلاين',
                        'cod' => 'الدفع عند التسليم',
                        'installments' => 'أقساط',
                        'failed' => 'فشل الدفع'
                    ];
                @endphp
                @foreach($paymentStatuses as $key => $label)
                    <option value="{{ $key }}" {{ old('payment_status', $heavyOrder->payment_status) === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- حالة الطلب --}}
        <div class="mb-3">
            <label class="form-label">حالة الطلب</label>
            <select name="status" class="form-control">
                @php
                    $statuses = [
                        'pending' => 'قيد الانتظار',
                        'in_transit' => 'قيد النقل',
                        'delivered' => 'تم التسليم',
                        'rejected' => 'مرفوض',
                        'canceled' => 'ملغى'
                    ];
                @endphp
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ old('status', $heavyOrder->status) === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- سعر الشراء --}}
        <div class="mb-3">
            <label class="form-label">سعر الشراء</label>
            <input type="number" step="0.01" name="purchase_price" id="purchase_price" class="form-control" value="{{ old('purchase_price', $heavyOrder->purchase_price) }}">
        </div>

        {{-- سعر البيع --}}
        <div class="mb-3">
            <label class="form-label">سعر البيع</label>
            <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" value="{{ old('sale_price', $heavyOrder->sale_price) }}">
        </div>

    
        {{-- صورة --}}
        <div class="mb-3">
            <label class="form-label">الصورة</label>
            @if($heavyOrder->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$heavyOrder->image) }}" alt="Order Image" width="120">
                </div>
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        {{-- ملاحظة --}}
        <div class="mb-3">
            <label class="form-label">ملاحظة</label>
            <textarea name="note" class="form-control">{{ old('note', $heavyOrder->note) }}</textarea>
        </div>

        {{-- هاتف العميل --}}
        <div class="mb-3">
            <label class="form-label">رقم هاتف العميل</label>
            <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone', $heavyOrder->customer_phone) }}">
        </div>

        <button type="submit" class="btn btn-primary">تحديث الطلب</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderType = document.getElementById('order_type');
    const customDiv = document.getElementById('custom_type_div');

    orderType.addEventListener('change', () => {
        customDiv.style.display = orderType.value === 'Other' ? 'block' : 'none';
    });

    // حساب الربح تلقائيًا
    const purchase = document.getElementById('purchase_price');
    const sale = document.getElementById('sale_price');
    const profit = document.getElementById('profit');

    const calculateProfit = () => {
        const p = parseFloat(purchase.value) || 0;
        const s = parseFloat(sale.value) || 0;
        profit.value = (s - p).toFixed(2);
    };

    purchase.addEventListener('input', calculateProfit);
    sale.addEventListener('input', calculateProfit);
    calculateProfit();
});
</script>
@endpush
