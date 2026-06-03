@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card p-5 border-0 shadow-lg" style="width: 450px; border-radius: 20px;">
        <div class="text-center mb-4">
            <h1 class="fw-bold text-primary"><i class="bi bi-box-seam me-2"></i>Inventra</h1>
            <p class="text-muted">Sign in to your account</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com" required value="{{ old('email') }}">
                <label for="email">Email address</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            
            <div class="d-flex justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" style="border-radius: 12px;">
                SIGN IN
            </button>
        </form>

        <!-- Divider -->
        <div class="d-flex align-items-center my-3">
            <hr class="flex-grow-1">
            <span class="px-3 text-muted small">OR</span>
            <hr class="flex-grow-1">
        </div>

        <!-- Google Login Button -->
        <a href="{{ route('auth.google') }}"
           class="btn w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2"
           style="border: 1.5px solid #dadce0; border-radius: 12px; color: #3c4043; background: #fff; transition: all 0.2s ease;"
           onmouseover="this.style.background='#f8f9fa'; this.style.boxShadow='0 1px 6px rgba(32,33,36,.28)';"
           onmouseout="this.style.background='#fff'; this.style.boxShadow='none';">
            <svg width="20" height="20" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                <path fill="none" d="M0 0h48v48H0z"/>
            </svg>
            Continue with Google
        </a>

        <p class="text-center mt-4 mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Create free account</a></p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Traditional page flow, no AJAX needed here anymore
</script>
@endsection
