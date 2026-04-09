@extends('layouts.app')

@section('title', 'Topup Packages')

@section('breadcrumb')
  <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
  <div class="breadcrumb-item active">Packages</div>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h4>All Topup Packages</h4>
      <div class="card-header-action">
        <a href="{{ route('topup-packages.create') }}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Add New Package
        </a>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="table-packages">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>Image</th>
              <th>Name</th>
              <th>Chip Amount</th>
              <th>Price</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($packages as $package)
              <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                  @if($package->image)
                    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}" width="50" class="img-thumbnail">
                  @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($package->name) }}&background=6777ef&color=fff" alt="placeholder" width="50" class="rounded">
                  @endif
                </td>
                <td>{{ $package->name }}</td>
                <td>{{ number_format($package->chip_amount, 0, ',', '.') }} Chips</td>
                <td>Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                <td class="text-center">
                  <a href="{{ route('topup-packages.edit', $package->id) }}" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-pencil-alt"></i>
                  </a>
                  <form action="{{ route('topup-packages.destroy', $package->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this package?');">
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
    $('#table-packages').DataTable({
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          className: 'btn btn-success btn-sm ml-2',
          text: '<i class="fas fa-file-excel"></i> Export Excel',
          exportOptions: {
            columns: [0, 2, 3, 4]
          }
        }
      ]
    });
  });
</script>
@endpush
