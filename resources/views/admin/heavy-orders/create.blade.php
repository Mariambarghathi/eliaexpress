@extends('layout.admin')

@section('content')
@section('header', '  اضافة طلب ثقيل جديد')

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('admin.heavy-orders.index') }}" class="btn btn-secondary">رجوع</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="heavyOrderForm" action="{{ route('admin.heavy-orders.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- رقم الطلب --}}
                    <div class="mb-3">
                        <label class="form-label">رقم الطلب <span class="text-danger">*</span></label>
                        <input type="text" name="order_number" class="form-control" value="{{ old('order_number', $orderNumber) }}" required>
                    </div>

                    {{-- نوع الطلب --}}
                    <div class="mb-3">
                        <label class="form-label">نوع الطلب <span class="text-danger">*</span></label>
                        <select name="order_type" id="order_type" class="form-control" required>
                            <option value="">اختر النوع</option>
                            @foreach(['حاوية', 'شاحنة', 'سفينة', 'أخرى'] as $type)
                                <option value="{{ $type }}" {{ old('order_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- نوع مخصص --}}
                    <div class="mb-3" id="custom_type_div" style="display: none;">
                        <label class="form-label">نوع مخصص</label>
                        <input type="text" name="custom_type" class="form-control" id="custom_type">
                    </div>

                    {{-- نوع المنتج --}}
                    <div class="mb-3">
                        <label class="form-label">نوع المنتج <span class="text-danger">*</span></label>
                        <input type="text" name="product_type" class="form-control" value="{{ old('product_type') }}" required>
                    </div>

                    {{-- تاريخ الطلب --}}
                    <div class="mb-3">
                        <label class="form-label">تاريخ الطلب <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="ordering_date" class="form-control"
                               value="{{ old('ordering_date', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>

                    {{-- تاريخ التسليم --}}
                    <div class="mb-3">
                        <label class="form-label">تاريخ التسليم</label>
                        <input type="datetime-local" name="delivery_date" class="form-control" value="{{ old('delivery_date') }}">
                    </div>

                    {{-- حالة الدفع --}}
                    <div class="mb-3">
                        <label class="form-label">حالة الدفع <span class="text-danger">*</span></label>
                        <select name="payment_status" class="form-control" required>
                            @php
                                $paymentStatuses = ['pending'=>'قيد الانتظار','paid_online'=>'مدفوع أونلاين','cod'=>'الدفع عند التسليم','installments'=>'أقساط','failed'=>'فشل الدفع'];
                            @endphp
                            @foreach($paymentStatuses as $key => $label)
                                <option value="{{ $key }}" {{ old('payment_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- حالة الطلب --}}
                    <div class="mb-3">
                        <label class="form-label">حالة الطلب <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            @php
                                $statuses = ['pending'=>'قيد الانتظار','in_transit'=>'قيد النقل','delivered'=>'تم التسليم','rejected'=>'مرفوض','canceled'=>'ملغى'];
                            @endphp
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ old('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- سعر الشراء --}}
                    <div class="mb-3">
                        <label class="form-label">سعر الشراء</label>
                        <input type="number" step="0.01" name="purchase_price" class="form-control" value="{{ old('purchase_price') }}">
                    </div>

                    {{-- سعر البيع --}}
                    <div class="mb-3">
                        <label class="form-label">سعر البيع</label>
                        <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price') }}">
                    </div>

                    {{-- رفع صورة --}}
                    <div class="mb-3">
                        <label class="form-label">رفع صورة / ملف</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    {{-- ملاحظة --}}
                    <div class="mb-3">
                        <label class="form-label">ملاحظة</label>
                        <textarea name="note" class="form-control">{{ old('note') }}</textarea>
                    </div>

                    {{-- هاتف العميل --}}
                    <div class="mb-3">
                        <label class="form-label">رقم هاتف العميل</label>
                        <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}">
                    </div>

                    <button type="submit" class="btn btn-success">إضافة الطلب</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderType = document.getElementById('order_type');
    const customDiv = document.getElementById('custom_type_div');
    const customInput = document.getElementById('custom_type');

    // Only show custom type if "أخرى" selected
    orderType.addEventListener('change', () => {
        if(orderType.value === 'أخرى'){
            customDiv.style.display = 'block';
            customInput.required = true;
        } else {
            customDiv.style.display = 'none';
            customInput.required = false;
            customInput.value = '';
        }
    });
});
</script>
@endpush
