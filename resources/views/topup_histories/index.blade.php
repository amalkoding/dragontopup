@extends('layouts.app')

@section('title', 'Topup Management')

@section('breadcrumb')
  <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
  <div class="breadcrumb-item active">Topup</div>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h4>All Topup Requests</h4>
      <div class="card-header-action">
        <a href="{{ route('topup-histories.create') }}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Add New History
        </a>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped" id="table-histories">
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th>Player ID</th>
              <th>Package</th>
              <th>WA Number</th>
              <th>Status</th>
              <th>Date</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($topups as $topup)
              <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $topup->player_id }}</td>
                <td>
                  @if($topup->package)
                    {{ $topup->package->name }} ({{ number_format($topup->package->chip_amount, 0, ',', '.') }} Chips) - <strong>Rp {{ number_format($topup->package->price, 0, ',', '.') }}</strong>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>{{ $topup->wa_number }}</td>
                <td>
                  @if($topup->status == 'pending')
                    <div class="badge badge-warning">Pending</div>
                  @elseif($topup->status == 'success')
                    <div class="badge badge-success">Success</div>
                  @else
                    <div class="badge badge-danger">Failed</div>
                  @endif
                </td>
                <td>{{ $topup->created_at->format('d M Y H:i') }}</td>
                <td class="text-center">
                  <a href="{{ route('topup-histories.edit', $topup->id) }}" class="btn btn-sm btn-warning" title="Edit">
                    <i class="fas fa-pencil-alt"></i>
                  </a>
                  <form action="{{ route('topup-histories.destroy', $topup->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this record?');">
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
    $('#table-histories').DataTable({
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          className: 'btn btn-success btn-sm ml-2',
          text: '<i class="fas fa-file-excel"></i> Export Excel',
          exportOptions: {
            columns: [0, 1, 2, 3, 4, 5]
          }
        }
      ]
    });
  });
</script>
@endpush
