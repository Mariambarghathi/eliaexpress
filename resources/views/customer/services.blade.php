@extends('layout.customer')

@section('title','خدماتنا')

@section('content')
  <h2 class="text-center mb-5  py-5">خدماتنا</h2>
  <div class="row g-4">
    @foreach($services as $service)
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card p-4 h-100 text-center shadow-sm rounded">
          <i class="bi {{ $service->icon }} display-4 mb-3"></i>
          <h5 class="fw-semibold">{{ $service->title }}</h5>
          <p class="text-muted small">{{ $service->description }}</p>
        
        </div>
      </div>
    @endforeach
  </div>
@endsection
