<h1>Login</h1>

@foreach ($errors->all() as $error)
    <p>{{ $error }}</p>
@endforeach

<form method="POST" action="{{ url('/login') }}">
    @csrf
    <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
    <p><label>Password <input type="password" name="password" required></label></p>
    <button type="submit">Login</button>
    <p>{{ session('status') }}</p>
    <a href="{{ route('password.request') }}">Forgot password?</a>
</form>