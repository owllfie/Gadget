<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Occurred</title>
    <link rel="stylesheet" href="{{ asset('css/error.css') }}">
</head>
<body>
    <div class="container">
        <h1>{{ $code ?? 'ERROR' }}</h1>
        <h2>{{ $title ?? 'An Error Occurred' }}</h2>
        
        @if(isset($message))
            <div class="error-details">
                {{ $message }}
            </div>
        @endif

        <p>Please contact support if the problem persists.</p>
        
        <a href="{{ url('/home') }}" class="btn-home">Back to Home</a>
    </div>
</body>
</html>
