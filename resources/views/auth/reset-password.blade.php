<h1>Set a new password</h1>
@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach

<form method="POST" action="{{ url('/reset-password') }}">
    @csrf
    <input type="hidden" name="token" value="{{ request()->route('token') }}">
    <input type="email" name="email" value="{{ request('email') }}" required>
    <input type="password" name="password" placeholder="New password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm password" required>
    <button>Change password</button>
</form>