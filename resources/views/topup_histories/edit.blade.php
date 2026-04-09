@extends('layouts.app')

@section('title', 'Edit Topup History')

@section('breadcrumb')
  <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
  <div class="breadcrumb-item"><a href="{{ route('topup-histories.index') }}">History</a></div>
  <div class="breadcrumb-item active">Edit History</div>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h4>Edit Topup History Record</h4>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('topup-histories.update', $topup->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="topup_package_id">Topup Package</label>
          <div class="col-sm-12 col-md-7">
            <select class="form-control selectric @error('topup_package_id') is-invalid @enderror" name="topup_package_id" id="topup_package_id">
              <option value="" disabled>Select Package</option>
              @foreach($packages as $package)
                <option value="{{ $package->id }}"
                        data-price="{{ $package->price }}"
                        {{ old('topup_package_id', $topup->topup_package_id) == $package->id ? 'selected' : '' }}>
                  {{ $package->name }} ({{ number_format($package->chip_amount, 0, ',', '.') }} Chips) - Rp {{ number_format($package->price, 0, ',', '.') }}
                </option>
              @endforeach
            </select>
            @error('topup_package_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="player_id">Player ID</label>
          <div class="col-sm-12 col-md-7">
            <input type="text" class="form-control @error('player_id') is-invalid @enderror"
                   id="player_id" name="player_id" value="{{ old('player_id', $topup->player_id) }}" required>
            @error('player_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="wa_number">WA Number</label>
          <div class="col-sm-12 col-md-7">
            <input type="text" class="form-control @error('wa_number') is-invalid @enderror"
                   id="wa_number" name="wa_number" value="{{ old('wa_number', $topup->wa_number) }}" required>
            @error('wa_number')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="status">Status</label>
          <div class="col-sm-12 col-md-7">
            <select class="form-control @error('status') is-invalid @enderror" name="status" id="status">
              <option value="pending" {{ old('status', $topup->status) == 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="success" {{ old('status', $topup->status) == 'success' ? 'selected' : '' }}>Success</option>
              <option value="failed" {{ old('status', $topup->status) == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>
            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
          <div class="col-sm-12 col-md-7">
            <button type="submit" class="btn btn-primary">Update Topup</button>
            <a href="{{ route('topup-histories.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection
