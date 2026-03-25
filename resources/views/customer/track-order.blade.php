@extends('layout.customer')

@section('title','تتبع طلبك')

@section('content')
  <div class="text-center mb-5">
    <h2 class="mb-3 py-5" style="color: var(--prussian-blue);">تتبع طلبك</h2>
    <p class="text-muted">أدخل رقم الطلب الخاص بك لمعرفة الحالة</p>
  </div>

  <!-- Search Form -->
  <div class="card p-4 mx-auto mb-4" style="max-width:480px;  border: 1px solid var(--state-grey);">
    <form method="POST" action="{{ route('customer.track-order.track') }}" class="d-flex">
      @csrf
      <input
        type="text"
        name="order_code"
        class="form-control me-2 @error('order_code') is-invalid @enderror"
        placeholder="رقم الطلب"
        value="{{ old('order_code') }}"
        required
        style="border: 1px solid var(--state-grey);"
      >
      @error('order_code')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
      <button class="btn btn-primary" style="margin-right:30px; width:120px;">تتبع</button>
    </form>
  </div>

  @isset($order)
    @if($order)
      <div class="card p-4 mx-auto" style="max-width:480px; margin-bottom: 80px; background-color: var(--powder-blue); border: 1px solid var(--state-grey);">
        <h5 class="mb-4 text-center" style="color: var(--prussian-blue);">تفاصيل الطلب</h5>

        <dl class="row">
          <dt class="col-sm-5 text-muted">رقم الطلب</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">{{ $order->order_number }}</dd>

          <dt class="col-sm-5 text-muted">تاريخ الطلب</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">{{ $order->ordering_date->format('Y-m-d H:i') }}</dd>

          <dt class="col-sm-5 text-muted">تاريخ التوصيل</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">
            {{ $order->delivery_date ? $order->delivery_date->format('Y-m-d H:i') : 'لم يتم تحديده بعد' }}
          </dd>

          <dt class="col-sm-5 text-muted">حالة الدفع</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">
            @switch($order->payment_status)
              @case('pending') في الانتظار @break
              @case('paid_online') مدفوع أونلاين @break
              @case('cod') الدفع عند الاستلام @break
              @case('installments') أقساط @break
              @case('failed') فشل @break
              @default {{ $order->payment_status }}
            @endswitch
          </dd>

          <dt class="col-sm-5 text-muted">السعر</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">{{ number_format($order->sale_price,2) }} دينار ليبي</dd>

          <dt class="col-sm-5 text-muted">المدينة</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">{{ $order->city }}</dd>

          <dt class="col-sm-5 text-muted">حالة الطلب</dt>
          <dd class="col-sm-7" style="color: var(--prussian-blue);">
            @switch($order->status)
              @case('pending') معالجة @break
              @case('in_transit') قيد الشحن @break
              @case('delivered') تم التوصيل @break
              @case('rejected') مرفوض @break
              @case('canceled') ملغي @break
              @default {{ $order->status }}
            @endswitch
          </dd>

          @if($order->image)
            <dt class="col-sm-5 text-muted">صورة</dt>
            <dd class="col-sm-7">
              <img 
                src="{{ asset('storage/'.$order->image) }}" 
                alt="صورة الطلب" 
                class="img-fluid rounded"
                style="max-height:150px; border: 1px solid var(--state-grey);"
              >
            </dd>
          @endif

          @if($order->note)
            <dt class="col-sm-5 text-muted">ملاحظة</dt>
            <dd class="col-sm-7" style="color: var(--prussian-blue);">{{ $order->note }}</dd>
          @endif

          @if($order->customer_phone)
            <dt class="col-sm-5 text-muted">هاتف العميل</dt>
            <dd class="col-sm-7" style="color: var(--prussian-blue);">{{ $order->customer_phone }}</dd>
          @endif
        </dl>
      </div>
    @else
      <div class="alert alert-warning text-center">
        لم يتم العثور على طلب بهذا الرقم.
      </div>
    @endif
  @endisset
@endsection
