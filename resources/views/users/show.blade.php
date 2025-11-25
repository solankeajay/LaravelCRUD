@extends('layouts.app')

@section('title','User Details')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex align-items-center mb-3">
      @if($user->profile_image)
        <img src="{{ asset('storage/'.$user->profile_image) }}" alt="profile" style="width:120px;height:120px;object-fit:cover;border-radius:8px;margin-right:20px;">
      @endif
      <div>
        <h4>{{ $user->first_name }} {{ $user->last_name }}</h4>
        <p class="mb-0"><strong>Email:</strong> {{ $user->email }}</p>
        <p class="mb-0"><strong>Phone:</strong> {{ $user->phone }}</p>
        <p class="mb-0"><strong>Designation:</strong> {{ $user->designation }}</p>
      </div>
    </div>

    <hr>
    <p><strong>Address:</strong> {{ $user->address }}</p>
    <p><strong>Gender:</strong> {{ ucfirst($user->gender) }}</p>
    <p><strong>Pincode:</strong> {{ $user->pincode }}</p>

    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
  </div>
</div>
@endsection
