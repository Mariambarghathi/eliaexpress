@extends('layout.admin')

@section('title', 'الخدمات')
@section('header', 'الخدمات')

@section('content')
  <div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
     إضافة خدمة
   <i class="bi bi-plus-lg"></i>  </a>
  </div>

  <div class="row g-4">
    @foreach($services as $service)
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card p-4 h-100 shadow-sm">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <i class="bi {{ $service->icon }} display-6"></i>
            <form 
              action="{{ route('admin.services.destroy', $service) }}" 
              method="POST" 
              onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة؟')"
            >
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash-fill"></i>
              </button>
            </form>
          </div>
          <h5 class="fw-semibold mb-2">{{ $service->title }}</h5>
          <p class="text-muted small mb-3">{{ $service->description }}</p>
          <a 
            href="{{ route('admin.services.edit', $service) }}" 
            class="btn btn-sm btn-outline-secondary"
          >
            <i class="bi bi-pencil-fill"></i> تعديل
          </a>
        </div>
      </div>
    @endforeach

    {{-- Pagination --}}
    <div class="col-12 d-flex justify-content-center mt-4">
      {{ $services->links() }}
    </div>
  </div>
@endsection
