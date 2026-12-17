<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Futsal Chautari</title>
</head>
<body>
    <h1>Create an account</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <p><label>Name <input type="text" name="name" value="{{ old('name') }}" required></label></p>
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
        <p><label>Phone number <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="10" required></label></p>
        <p><label>Password <input type="password" name="password" required></label></p>
        <p><label>Confirm password <input type="password" name="password_confirmation" required></label></p>
        <button type="submit">Register</button>
    </form>
</body>
</html>