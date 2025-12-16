<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - AI Quote Generator</title>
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
        a.button {
            display: inline-block;
            width: 100%;
            padding: 0.7rem;
            margin-top: 10px;
            border-radius: 5px;
            background-color: #4285F4;
            color: #fff;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
        }
        a.button:hover { background-color: #357ae8; }
        p { margin-top: 1rem; }
        p a { color: #000; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>Login</h2>

        @if($errors->has('login_error'))
            <div class="error">{{ $errors->first('login_error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <!-- Google Login Button -->
       <!-- Google Login Button -->
<a href="{{ route('auth.google') }}" class="button">Login with Google</a>


        <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </div>
</body>
</html>
