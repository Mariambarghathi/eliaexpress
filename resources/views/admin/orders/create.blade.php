@extends('layout.admin')

@section('title', 'إنشاء طلب جديد')
@section('header', 'إنشاء طلب جديد')

@section('content')
<div class="row justify-content-center">
    <div class="">

        {{-- Back Button --}}
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-4">
            <i class="bi bi-arrow-left"></i> رجوع  
        </a>

        <div class="card p-4 shadow-sm">
            <form action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Order Number --}}
                <div class="mb-3">
                    <label class="form-label">رقم الطلب <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="order_number"
                        class="form-control @error('order_number') is-invalid @enderror"
                        value="{{ old('order_number', $orderNumber) }}"
                        required
                    >
                    @error('order_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Ordering Date --}}
                <div class="mb-3">
                    <label for="ordering_date" class="form-label">تاريخ الطلب</label>
                    <input
                        type="datetime-local"
                        id="ordering_date"
                        name="ordering_date"
                        class="form-control @error('ordering_date') is-invalid @enderror"
                        value="{{ old('ordering_date', now()->format('Y-m-d\TH:i')) }}"
                        required
                    >
                    @error('ordering_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Delivery Date --}}
                <div class="mb-3">
                    <label for="delivery_date" class="form-label"> تاريخ التسليم</label>
                    <input
                        type="datetime-local"
                        id="delivery_date"
                        name="delivery_date"
                        class="form-control @error('delivery_date') is-invalid @enderror"
                        value="{{ old('delivery_date') }}"
                    >
                    @error('delivery_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Payment Status --}}
                <div class="mb-3">
                    <label for="payment_status" class="form-label">حالة الدفع</label>
                    <select
                        id="payment_status"
                        name="payment_status"
                        class="form-select @error('payment_status') is-invalid @enderror"
                        required
                    >
                        <option value="pending" {{ old('payment_status')=='pending' ? 'selected':'' }}>قيد الانتظار</option>
                        <option value="paid_online" {{ old('payment_status')=='paid_online' ? 'selected':'' }}>مدفوع أونلاين</option>
                        <option value="cod" {{ old('payment_status')=='cod' ? 'selected':'' }}>الدفع عند الاستلام</option>
                        <option value="installments" {{ old('payment_status')=='installments' ? 'selected':'' }}>أقساط</option>
                        <option value="failed" {{ old('payment_status')=='failed' ? 'selected':'' }}>فشل</option>
                    </select>
                    @error('payment_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label">رفع صورة / ملف (اختياري)</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        class="form-control @error('image') is-invalid @enderror"
                    >
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Note --}}
                <div class="mb-3">
                    <label for="note" class="form-label">ملاحظة</label>
                    <textarea
                        id="note"
                        name="note"
                        class="form-control @error('note') is-invalid @enderror"
                        rows="3"
                    >{{ old('note') }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Purchase & Sale Prices (optional) --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="purchase_price" class="form-label">سعر الشراء (اختياري)</label>
                        <input
                            type="number"
                            step="0.01"
                            id="purchase_price"
                            name="purchase_price"
                            class="form-control @error('purchase_price') is-invalid @enderror"
                            value="{{ old('purchase_price') }}"
                        >
                        @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sale_price" class="form-label">سعر البيع (اختياري)</label>
                        <input
                            type="number"
                            step="0.01"
                            id="sale_price"
                            name="sale_price"
                            class="form-control @error('sale_price') is-invalid @enderror"
                            value="{{ old('sale_price') }}"
                        >
                        @error('sale_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- City & Customer Phone --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">المدينة</label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            class="form-control @error('city') is-invalid @enderror"
                            value="{{ old('city') }}"
                            required
                        >
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="customer_phone" class="form-label">هاتف العميل (اختياري)</label>
                        <input
                            type="text"
                            id="customer_phone"
                            name="customer_phone"
                            class="form-control @error('customer_phone') is-invalid @enderror"
                            value="{{ old('customer_phone') }}"
                        >
                        @error('customer_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Order Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label">حالة الطلب</label>
                    <select
                        id="status"
                        name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="pending" {{ old('status')=='pending' ? 'selected':'' }}>معالجة</option>
                        <option value="in_transit" {{ old('status')=='in_transit' ? 'selected':'' }}>قيد الشحن</option>
                        <option value="delivered" {{ old('status')=='delivered' ? 'selected':'' }}>تم التوصيل</option>
                        <option value="rejected" {{ old('status')=='rejected' ? 'selected':'' }}>مرفوض</option>
                        <option value="canceled" {{ old('status')=='canceled' ? 'selected':'' }}>ملغي</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary mx-3">إضافة الطلب</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
