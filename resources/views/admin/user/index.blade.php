@extends('layout.admin')

@section('title','المستخدمون')
@section('header','المستخدمون')

@section('content')
  <div class="mb-3 d-flex justify-content-end">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
      إضافة مستخدم
   <i class="bi bi-plus-lg"></i>  </a>
  </div>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>اسم المستخدم</th>
        <th>إجراءات</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
        <tr>
          <td>{{ $loop->iteration + ($users->currentPage()-1)*$users->perPage() }}</td>
          <td>{{ $user->username }}</td>
          <td>
            <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-pencil-fill"></i>
            </a>
            <form
              action="{{ route('admin.users.destroy',$user) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');"
            >
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">
                <i class="bi bi-trash-fill"></i>
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="3" class="text-center">لا يوجد مستخدمون.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="d-flex justify-content-center">
    {{ $users->links() }}
  </div>
@endsection
