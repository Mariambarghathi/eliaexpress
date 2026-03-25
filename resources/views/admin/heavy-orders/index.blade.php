@extends('layout.admin')

@section('content')
@section('header', 'الطلبات الثقيلة')

<div class="container">

    {{-- Add Heavy Order Button --}}
  <div class="mb-3 d-flex justify-content-end">
        <a href="{{ route('admin.heavy-orders.create') }}" class="btn btn-primary">  إضافة طلب ثقيل

        <i class="bi bi-plus-lg"></i> </a>
    </div>

    {{-- Orders Table --}}
    <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>رقم الطلب</th>
                <th>نوع الطلب</th>
                <th>الوزن</th>
                <th>الحجم</th>
                <th>نوع المنتج</th>
                <th>تاريخ الطلب</th>
                <th>تاريخ التسليم</th>
                <th>حالة الدفع</th>
                <th>الحالة</th>
                <th>سعر الشراء</th>
                <th>سعر البيع</th>
                <th>الربح</th>
                <th>المدينة</th>
                <th>هاتف العميل</th>
                <th>صورة</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->order_type }}</td>
                    <td>{{ $order->weight ?? '-' }}</td>
                    <td>{{ $order->volume ?? '-' }}</td>
                    <td>{{ $order->product_type ?? '-' }}</td>
                    <td>{{ $order->ordering_date?->format('Y-m-d H:i') }}</td>
                    <td>{{ $order->delivery_date?->format('Y-m-d H:i') ?? '-' }}</td>

                    {{-- Payment Status Badge --}}
                    <td>
                        @php
                            $paymentColors = [
                                'paid_online' => 'success',
                                'pending' => 'warning',
                                'cod' => 'info',
                                'installments' => 'primary',
                                'failed' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $paymentColors[$order->payment_status] ?? 'secondary' }}">
                            {{ $order->payment_status }}
                        </span>
                    </td>

                    {{-- Order Status Badge --}}
                    <td>
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'in_transit' => 'info',
                                'delivered' => 'success',
                                'rejected' => 'danger',
                                'canceled' => 'secondary'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                            {{ $order->status }}
                        </span>
                    </td>

                    <td>{{ number_format($order->purchase_price, 2) }}</td>
                    <td>{{ number_format($order->sale_price, 2) }}</td>
                    <td>{{ number_format($order->profit ?? ($order->sale_price - $order->purchase_price), 2) }}</td>
                    <td>{{ $order->city ?? '-' }}</td>
                    <td>{{ $order->customer_phone ?? '-' }}</td>

                    {{-- Image --}}
                    <td>
                        @if($order->image)
                            <img src="{{ asset('storage/'.$order->image) }}" width="80" class="img-thumbnail border border-1 border-secondary">
                        @else
                            -
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td>
                        <a href="{{ route('admin.heavy-orders.edit', $order->id) }}" class="btn btn-sm btn-secondary">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="16" class="text-center text-muted">لا توجد طلبات ثقيلة</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
