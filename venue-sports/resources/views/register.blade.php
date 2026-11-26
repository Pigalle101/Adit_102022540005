<!DOCTYPE html>
<html>
<head>
    <title>Register - Venue Sports</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="form-box">
        <h2>Register</h2>

        @if($errors->any())
            <p style="color:red">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required><br><br>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required><br><br>
            <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}" required><br><br>
            <input type="password" name="password" placeholder="Password (min 6)" required style="width:100%;padding:8px;box-sizing:border-box;"><br><br>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required style="width:100%;padding:8px;box-sizing:border-box;"><br><br>
            <button type="submit">Register</button>
        </form>

        <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
</body>
</html>