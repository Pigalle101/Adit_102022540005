<!DOCTYPE html>
<html>
<head>
    <title>Customer Management - Admin</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <h1>Customer Database Management</h1>
    <p>Logged in as: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>
    <hr>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <div class="form-box">
        <h2>Add New Member</h2>
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Name" required><br><br>
            <input type="email" name="email" placeholder="Email" required><br><br>
            <input type="text" name="phone" placeholder="Phone Number" required><br><br>
            <select name="level" required>
                <option value="Basic">Basic</option>
                <option value="Gold">Gold</option>
                <option value="VIP">VIP</option>
            </select><br><br>
            <button type="submit">Add Member</button>
        </form>
    </div>

    <h2>Member List</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Level</th>
                @if(auth()->user()->role === 'admin')
                    <th>Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($memberList as $index => $member)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td>{{ $member->phone }}</td>
                <td><strong>{{ $member->level }}</strong></td>
                @if(auth()->user()->role === 'admin')
                    <td>
                        <form method="POST" action="{{ route('members.destroy', $member) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>