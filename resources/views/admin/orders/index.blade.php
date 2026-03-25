{{-- resources/views/admin/orders/index.blade.php --}}
@extends('layout.admin')

@section('title', 'الطلبات')
@section('header', 'الطلبات')

@section('content')
  {{-- Add Order Button --}}
  <div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
      إضافة طلب جديد
     <i class="bi bi-plus-lg"></i></a>
  </div>

  {{-- Orders Table --}}
  <div class="table-responsive">
    <table class="table table-hover align-middle text-center">
      <thead class="table-light">
        <tr>
          <th>رقم الطلب</th>
          <th>تاريخ الطلب</th>
          <th>تاريخ التسليم</th> {{-- New Delivery Date Column --}}
          <th>حالة الدفع</th>
          <th>صورة</th>
          <th>ملاحظة</th>
          <th>سعر الشراء</th>
          <th>سعر البيع</th>
          <th>الربح</th>
          <th>المدينة</th>
          <th>هاتف العميل</th>
          <th>حالة الطلب</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @foreach($orders as $order)
          <tr>
            <td>{{ $order->order_number }}</td>
            <td>{{ $order->ordering_date->format('Y-m-d H:i') }}</td>
            <td>
              {{ $order->delivery_date ? $order->delivery_date->format('Y-m-d H:i') : '—' }}
            </td>

            {{-- Payment Status --}}
            <td>
              @switch($order->payment_status)
                @case('pending')
                  <span class="badge bg-warning text-dark">قيد الانتظار</span>
                  @break
                @case('paid_online')
                  <span class="badge bg-success">مدفوع أونلاين</span>
                  @break
                @case('cod')
                  <span class="badge bg-primary">الدفع عند الاستلام</span>
                  @break
                @case('installments')
                  <span class="badge bg-info text-dark">أقساط</span>
                  @break
                @case('failed')
                  <span class="badge bg-danger">فشل</span>
                  @break
              @endswitch
            </td>

            {{-- Image --}}
            <td>
              @if($order->image)
                <img
                  src="{{ asset('storage/'.$order->image) }}"
                  alt="صورة الطلب"
                  class="img-thumbnail"
                  style="width:50px; height:50px;"
                >
              @else
                — 
              @endif
            </td>

            <td>{{ $order->note ?: '—' }}</td>
            <td>{{ number_format($order->purchase_price,2) }}</td>
            <td>{{ number_format($order->sale_price,2) }}</td>
            <td>{{ number_format($order->profit,2) }}</td>
            <td>{{ $order->city }}</td>
            <td>{{ $order->customer_phone ?: '—' }}</td>

            {{-- Order Status --}}
            <td>
              @switch($order->status)
                @case('pending')
                  <span class="badge bg-secondary">معالجة</span>
                  @break
                @case('in_transit')
                  <span class="badge bg-info text-dark">قيد الشحن</span>
                  @break
                @case('delivered')
                  <span class="badge bg-success">تم التوصيل</span>
                  @break
                @case('rejected')
                  <span class="badge bg-danger">مرفوض</span>
                  @break
                @case('canceled')
                  <span class="badge bg-dark">ملغي</span>
                  @break
              @endswitch
            </td>

            {{-- Actions --}}
            <td>
              <a
                href="{{ route('admin.orders.edit', $order) }}"
                class="btn btn-sm btn-outline-secondary"
              >
                <i class="bi bi-pencil-fill"></i>
              </a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  <div class="d-flex justify-content-center mt-4">
    {{ $orders->links() }}
  </div>
@endsection
