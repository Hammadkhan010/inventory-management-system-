<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f5f6fa; }
        .card { border: none; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .btn-primary { background-color: #e14eca; border: none; }
        .btn-primary:hover { background-color: #c93bb3; }
        .btn-link { color: #e14eca; text-decoration: none; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold"><i class="bi bi-shield-lock text-primary"></i> OTP Verification</h3>
                    <p class="text-muted">Enter the 6-digit code sent to your email.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible shadow-sm fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible shadow-sm fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card p-4">
                    <form action="{{ route('otp.verify') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="otp" class="form-label fw-bold">Verification Code</label>
                            <input type="text" name="otp" id="otp" class="form-control form-control-lg text-center" placeholder="123456" maxlength="6" required autofocus autocomplete="off" style="letter-spacing: 5px; font-size: 24px;">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Verify & Login</button>
                    </form>

                    <form action="{{ route('otp.resend') }}" method="POST" class="mt-3 text-center">
                        @csrf
                        <p class="mb-0 text-muted">Didn't receive the code? 
                            <button type="submit" class="btn btn-link p-0 fw-bold border-0 bg-transparent">Resend OTP</button>
                        </p>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
