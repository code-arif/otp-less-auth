<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify Your Email</title>
</head>
<body>
    <h2>Hello, {{ $user->name }}</h2>
    <p>Click the button below to verify your email:</p>
    <a href="{{ $url }}" style="padding: 10px 20px; background: green; color: white; text-decoration: none;">
        Verify Email
    </a>
    <p>This link will expire in 60 minutes.</p>
</body>
</html>
