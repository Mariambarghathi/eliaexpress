@extends('layout.admin')

@section('title', 'قنوات التواصل')
@section('header', 'قنوات التواصل')

@section('content')
  <div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('admin.contacts.create') }}" class="btn btn-primary">
      إضافة قناة تواصل
     <i class="bi bi-plus-lg"></i></a>
  </div>

  <div class="row g-4">
    @foreach($contacts as $contact)
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card p-4 h-100 shadow-sm">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <i class="bi {{ $contact->icon }} display-6"></i>
            <form 
              action="{{ route('admin.contacts.destroy', $contact) }}" 
              method="POST" 
              onsubmit="return confirm('هل أنت متأكد من تعطيل هذه القناة؟')"
            >
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash-fill"></i>
              </button>
            </form>
          </div>
          <h5 class="fw-semibold mb-2 text-capitalize">{{ $contact->channel }}</h5>
          <p class="text-muted small mb-3">{{ $contact->value }}</p>
          <a 
            href="{{ route('admin.contacts.edit', $contact) }}" 
            class="btn btn-sm btn-outline-secondary"
          >
            <i class="bi bi-pencil-fill"></i> تعديل
          </a>
        </div>
      </div>
    @endforeach

    {{-- Pagination --}}
    <div class="col-12 d-flex justify-content-center mt-4">
      {{ $contacts->links() }}
    </div>
  </div>
@endsection
