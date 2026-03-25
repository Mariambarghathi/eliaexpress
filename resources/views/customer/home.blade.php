@extends('layout.customer')

@section('title','الرئيسية')

@section('content')
  <div class="text-center py-5">
    <img src="{{ asset('images/logo.png') }}" alt="إيليا اكسبريس" style="max-width:200px;">
    <h1>مرحبًا بكم في إيليا اكسبريس</h1>
    <p class="lead text-muted">أفضل خدمات الشحن والتوصيل على مدار الساعة.</p>
  </div>
@endsection
