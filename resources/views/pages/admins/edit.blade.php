@extends('layouts.app')

@section('title', 'Edit Admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Admin</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admins.update', $admin->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $admin->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="{{ old('email', $admin->email) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password (Optional)</label>
            <input type="password" class="form-control" name="password">
            <small class="form-text text-muted">Leave blank to keep the current password.</small>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
