@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- Profile Image & Basic Info Info Sidebar -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="mb-3 position-relative d-inline-block mx-auto">
                            @if($user->profile_image)
                                <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile Image" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover; border: 4px solid var(--primary-bg);">
                            @else
                                <div class="rounded-circle shadow-sm d-flex align-items-center justify-content-center bg-primary text-white mx-auto" style="width: 150px; height: 150px; font-size: 60px; font-weight: bold; border: 4px solid var(--primary-bg);">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                        <p class="text-muted small mb-3">{{ $user->email }}</p>
                        
                        <div class="text-start mt-3 pt-3 border-top">
                            <label class="form-label fw-bold small text-muted">Update Avatar (JPG, PNG)</label>
                            <input type="file" name="profile_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                        </div>
                    </div>
                </div>

                <!-- Main Profile Form -->
                <div class="col-md-8 mb-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                            <h5 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2 text-primary"></i> Personal Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="+1234567890">
                                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Residential/Company Address</label>
                                    <textarea name="address" class="form-control" rows="3" placeholder="123 Street Name, Block A...">{{ old('address', $user->address) }}</textarea>
                                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                            <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i> Change Password</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Current Password</label>
                                    <input type="password" name="old_password" class="form-control" placeholder="Enter current password to authorize changes">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">New Password</label>
                                    <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Retype new password">
                                    @error('new_password') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-3 shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Update Profile
                        </button>
                    </div>
                </div>
            </div>
            
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'My Profile';

    // Image Preview Feature
    const fileInput = document.querySelector('input[name="profile_image"]');
    const imagePreview = document.querySelector('.rounded-circle');
    
    if (fileInput && imagePreview) {
        fileInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (imagePreview.tagName === 'IMG') {
                        imagePreview.src = e.target.result;
                    } else {
                        // If it's the div with initials, replace it with an image
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.alt = "Profile Image";
                        newImg.className = "rounded-circle shadow-sm";
                        newImg.style.cssText = "width: 150px; height: 150px; object-fit: cover; border: 4px solid var(--primary-bg);";
                        imagePreview.parentNode.replaceChild(newImg, imagePreview);
                    }
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }
</script>
@endsection
