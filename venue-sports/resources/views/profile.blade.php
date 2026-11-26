<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Venue Sports</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <h1>Welcome, {{ $data->name }}</h1>
    <hr>

    <div class="form-box" style="background-color:#e9f7ef;">
        <h3>My Member Profile</h3>
        <p><strong>Name:</strong> {{ $data->name }}</p>
        <p><strong>Email:</strong> {{ $data->email }}</p>
        <p><strong>Phone:</strong> {{ $data->phone }}</p>
        <p><strong>Level:</strong> {{ $data->level }}</p>
        <p><strong>Role:</strong> {{ $data->role }}</p>
    </div>

    @if(in_array($data->role, ['admin', 'staff']))
        <a href="{{ route('admin.dashboard') }}"><button type="button">Go to Admin View</button></a>
    @endif

    <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>