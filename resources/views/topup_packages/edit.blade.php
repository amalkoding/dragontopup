@extends('layouts.app')

@section('title', 'Edit Topup Package')

@section('breadcrumb')
  <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
  <div class="breadcrumb-item"><a href="{{ route('topup-packages.index') }}">Packages</a></div>
  <div class="breadcrumb-item active">Edit Package</div>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h4>Edit Topup Package</h4>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('topup-packages.update', $package->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="name">Package Name</label>
          <div class="col-sm-12 col-md-7">
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ old('name', $package->name) }}" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="image">Image</label>
          <div class="col-sm-12 col-md-7">
            @if($package->image)
              <div class="mb-2">
                <img src="{{ asset('storage/' . $package->image) }}" alt="Current Image" width="100" class="img-thumbnail">
              </div>
            @endif
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
            <small class="form-text text-muted">Leave empty to keep current image</small>
            @error('image')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="chip_amount">Chip Amount</label>
          <div class="col-sm-12 col-md-7">
            <input type="number" class="form-control @error('chip_amount') is-invalid @enderror"
                   id="chip_amount" name="chip_amount" value="{{ old('chip_amount', $package->chip_amount) }}" required>
            @error('chip_amount')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="price">Price</label>
          <div class="col-sm-12 col-md-7">
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">Rp</div>
              </div>
              <input type="number" class="form-control @error('price') is-invalid @enderror"
                     id="price" name="price" value="{{ old('price', floatval($package->price)) }}" required>
            </div>
            @error('price')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
          <div class="col-sm-12 col-md-7">
            <button type="submit" class="btn btn-primary">Update Package</button>
            <a href="{{ route('topup-packages.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection
