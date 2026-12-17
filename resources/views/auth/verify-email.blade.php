<h1>Check your email</h1>
<p>Click the link we sent to verify your account.</p>
<p>{{ session('status') }}</p>
<form method="POST" action="{{ url('/email/resend') }}">
    @csrf <button>Resend link</button>
</form>
<form method="POST" action="{{ url('/logout') }}">
    @csrf <button>Logout</button>
</form>