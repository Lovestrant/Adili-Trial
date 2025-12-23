<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Verification</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
            text-align: center;
            max-width: 420px;
            width: 100%;
        }
        .success {
            color: #2ecc71;
        }
        .error {
            color: #e74c3c;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>

<div class="card">
    @if (session('verified'))
        <h2 class="success">Email Verified Successfully 🎉</h2>
        <p>Your email has been verified. You can now log in.</p>
    @else
        <h2 class="error">Verification Failed ❌</h2>
        <p>The verification link is invalid or has expired.</p>
    @endif

    <a href="{{ config('app.frontend_url', '/login') }}">Go to Login</a>
</div>

</body>
</html>
