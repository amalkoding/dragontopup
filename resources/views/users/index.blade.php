@extends('layouts.app')

@section('title', 'Users')

@section('breadcrumb')
  <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
  <div class="breadcrumb-item active">Users</div>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h4>All Users</h4>
      <div class="card-header-action">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Add New User
        </a>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="table-users">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Created At</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($users as $user)
              <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                  <img alt="image" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6777ef&color=fff" class="rounded-circle" width="35" style="margin-right:8px">
                  {{ $user->name }}
                </td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td class="text-center">
                  <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-pencil-alt"></i>
                  </a>
                  <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('#table-users').DataTable({
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          className: 'btn btn-success btn-sm ml-2',
          text: '<i class="fas fa-file-excel"></i> Export Excel',
          exportOptions: {
            columns: [0, 1, 2, 3]
          }
        }
      ]
    });
  });
</script>
@endpush
