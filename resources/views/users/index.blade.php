@extends('layouts.app')

@section('title','Users')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h2>Users</h2>
  <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
</div>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Profile</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Designation</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($users as $user)
      <tr>
        <td>{{ $user->id }}</td>
        <td>
          @if($user->profile_image)
            <img src="{{ asset('storage/'.$user->profile_image) }}" alt="profile" style="width:60px;height:60px;object-fit:cover;border-radius:6px;">
          @else
            <span class="text-muted">No image</span>
          @endif
        </td>
        <td>{{ $user->first_name }} {{ $user->last_name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->phone }}</td>
        <td>{{ $user->designation }}</td>
        <td>
          <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-info">View</a>
          <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete user?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center">No users found.</td></tr>
    @endforelse
  </tbody>
</table>

<div class="d-flex justify-content-center">
  {{ $users->links() }}
</div>
@endsection
