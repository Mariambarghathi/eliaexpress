@extends('layout.customer')

@section('title','قنوات التواصل')

@section('content')
  <h2 class="text-center mb-4 py-5">قنوات التواصل</h2>
  <div class="row g-4">
    @foreach($contacts as $contact)
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card p-4 h-100 text-center shadow-sm">
          <i class="bi {{ $contact->icon }} display-4 mb-3"></i>
          <h5 class="fw-semibold text-capitalize">{{ $contact->channel }}</h5>
          <p class="text-muted small">{{ $contact->value }}</p>
        </div>
      </div>
    @endforeach
  </div>
@endsection
