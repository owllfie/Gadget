<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <!-- Simple styling for now, can be improved -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <h3 class="text-center mb-4">Forgot Password</h3>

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

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Reset Method</label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="method" id="methodEmail" value="email" checked onclick="toggleInput('email')">
                        <label class="form-check-label" for="methodEmail">Email</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="method" id="methodWhatsapp" value="whatsapp" onclick="toggleInput('whatsapp')">
                        <label class="form-check-label" for="methodWhatsapp">WhatsApp</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="contact" id="contactLabel" class="form-label">Email Address</label>
                <input type="text" class="form-control" id="contact" name="contact" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Send Reset Link</button>
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none">Back to Login</a>
            </div>
        </form>
    </div>

    <script>
        function toggleInput(method) {
            const label = document.getElementById('contactLabel');
            const input = document.getElementById('contact');
            if (method === 'email') {
                label.innerText = 'Email Address';
                input.type = 'email';
                input.placeholder = 'name@example.com';
            } else {
                label.innerText = 'WhatsApp Number';
                input.type = 'text';
                input.placeholder = 'e.g., 08123456789';
            }
        }
    </script>
</body>
</html>
