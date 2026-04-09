@extends('layouts.app')

@section('title', 'Edit User')

@section('breadcrumb')
  <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
  <div class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></div>
  <div class="breadcrumb-item active">Edit User</div>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <h4>Edit User</h4>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="name">Name</label>
          <div class="col-sm-12 col-md-7">
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="email">Email</label>
          <div class="col-sm-12 col-md-7">
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="password">Password</label>
          <div class="col-sm-12 col-md-7">
            <input type="password" class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password">
            <small class="form-text text-muted">Leave blank to keep current password</small>
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3" for="password_confirmation">Password Confirmation</label>
          <div class="col-sm-12 col-md-7">
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
          </div>
        </div>

        <div class="form-group row mb-4">
          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
          <div class="col-sm-12 col-md-7">
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection
