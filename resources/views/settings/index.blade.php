@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- General Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-building me-2 text-primary"></i> General Settings</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="{{ $settings['company_name'] ?? $defaults['company_name'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Company Logo</label>
                            <input type="file" name="company_logo" class="form-control" accept="image/*">
                            @if(!empty($settings['company_logo']))
                                <div class="mt-2 text-muted small">Current: <img src="{{ asset('storage/'.$settings['company_logo']) }}" height="30" class="ms-2"></div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? $defaults['email'] }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? $defaults['phone'] }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Address</label>
                            <textarea name="address" class="form-control" rows="3">{{ $settings['address'] ?? $defaults['address'] }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-envelope me-2 text-primary"></i> Email Settings</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Mail From Name</label>
                            <input type="text" name="mail_from_name" class="form-control" value="{{ $settings['mail_from_name'] ?? $defaults['mail_from_name'] }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Mail From Email</label>
                            <input type="email" name="mail_from_email" class="form-control" value="{{ $settings['mail_from_email'] ?? $defaults['mail_from_email'] }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="enable_email_notifications" id="enable_email_notifications" value="1" {{ ($settings['enable_email_notifications'] ?? $defaults['enable_email_notifications']) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-2" for="enable_email_notifications">Enable Email Notifications System</label>
                            </div>
                            <small class="text-muted d-block ms-5">Turn off to temporarily disable sending system emails.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User & Security Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-shield-check me-2 text-primary"></i> User & Security Settings</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Default User Role <span class="text-muted fw-normal">(New Registrations)</span></label>
                            <input type="text" name="default_user_role" class="form-control" value="{{ $settings['default_user_role'] ?? $defaults['default_user_role'] }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">OTP Expiry Time (minutes)</label>
                            <input type="number" name="otp_expiry_time" class="form-control" min="1" max="60" value="{{ $settings['otp_expiry_time'] ?? $defaults['otp_expiry_time'] }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="enable_registration" id="enable_registration" value="1" {{ ($settings['enable_registration'] ?? $defaults['enable_registration']) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold ms-2" for="enable_registration">Enable Public Registration</label>
                            </div>
                            <small class="text-muted d-block ms-5">Toggle off to prevent new users from joining.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-primary px-5 shadow-sm py-2 fw-bold fs-5 rounded-3">
                    <i class="bi bi-save me-1"></i> Save All Settings
                </button>
            </div>
            
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('page-title').innerText = 'System Configuration';
</script>
@endsection
