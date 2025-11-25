@php $editing = isset($user) @endphp

<form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" enctype="multipart/form-data">
  @csrf
  @if($editing) @method('PUT') @endif

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">First name</label>
      <input type="text" name="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" class="form-control @error('first_name') is-invalid @enderror">
      @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Last name</label>
      <input type="text" name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" class="form-control @error('last_name') is-invalid @enderror">
      @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror">
      @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
      @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Designation</label>
      <input type="text" name="designation" value="{{ old('designation', $user->designation ?? '') }}" class="form-control @error('designation') is-invalid @enderror">
      @error('designation') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Pincode</label>
      <input type="text" name="pincode" value="{{ old('pincode', $user->pincode ?? '') }}" class="form-control @error('pincode') is-invalid @enderror">
      @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address ?? '') }}</textarea>
      @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Gender</label>
      <select name="gender" class="form-select @error('gender') is-invalid @enderror">
        <option value="">Select</option>
        <option value="male" {{ old('gender', $user->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
        <option value="female" {{ old('gender', $user->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
        <option value="other" {{ old('gender', $user->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
      </select>
      @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Profile Image</label>
      <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror">
      @error('profile_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

      @if($editing && $user->profile_image)
        <div class="mt-2">
          <img src="{{ asset('storage/'.$user->profile_image) }}" alt="profile" style="width:100px;height:100px;object-fit:cover;border-radius:6px;">
        </div>
      @endif
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Password {{ $editing ? '(leave blank to keep unchanged)' : '' }}</label>
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
      @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
      <small class="form-text text-muted">Minimum 6 characters. Confirm using the next field.</small>
    </div>

    <div class="col-md-4 mb-3">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="password_confirmation" class="form-control">
    </div>
  </div>

  <div class="mt-3">
    <button class="btn btn-primary">{{ $editing ? 'Update' : 'Create' }}</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
  </div>
</form>
