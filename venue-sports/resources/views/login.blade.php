<!DOCTYPE html>
<html>
<head>
    <title>Login - Venue Sports</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="form-box">
        <h2>Login</h2>

        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="password" name="password" placeholder="Password" required style="width:100%;padding:8px;box-sizing:border-box;"><br><br>
            <button type="submit">Login</button>
        </form>
        
        <p>Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
    </div>
</body>
</html>