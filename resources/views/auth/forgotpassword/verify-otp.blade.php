<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <h3 class="text-center mb-4">Verify OTP</h3>
        <p class="text-center text-muted">We have sent a code to your WhatsApp number.</p>

        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                   @foreach ($errors->all() as $error)
                       <li>{{ $error }}</li>
                   @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.verify.otp.post') }}">
            @csrf

            <div class="mb-3">
                <label for="otp" class="form-label">Enter OTP Code</label>
                <input type="text" class="form-control text-center" id="otp" name="otp" required maxlength="6" style="letter-spacing: 5px; font-size: 1.5rem;">
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Verify Code</button>
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}" class="text-decoration-none">Resend / Change Number</a>
            </div>
        </form>
    </div>

</body>
</html>
