<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - AI Quote Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #FFD1DC;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .auth-card {
            background-color: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        h2 { margin-bottom: 1.5rem; color: #000; }
        input { width: 100%; padding: 0.7rem; margin-bottom: 1rem; border-radius: 5px; border: 1px solid #ccc; }
        button { width: 100%; padding: 0.7rem; border: none; border-radius: 5px; background-color: #ADD8E6; font-weight: 600; cursor: pointer; }
        button:hover { background-color: #87CEFA; }
        .error { color: red; margin-bottom: 1rem; }
        a { display: inline-block; margin-top: 1rem; color: #000; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Register</h2>

        @if ($errors->any())
            <div class="error">
                <ul style="padding-left: 0; list-style:none;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>

        <a href="{{ route('auth.google') }}">
            <button style="margin-top:10px; background:#4285F4; color:#fff;">Register with Google</button>
        </a>

        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
</body>
</html>
