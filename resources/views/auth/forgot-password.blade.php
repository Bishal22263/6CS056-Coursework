<h1>Forgot password</h1>
<p>{{ session('status') }}</p>
@foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach

<form method="POST" action="{{ url('/forgot-password') }}">
    @csrf
    <input type="email" name="email" id="email" placeholder="Email" required>
    <button id="send" disabled>Send reset link</button>
    <p id="result"></p>
</form>

<script>
const email = document.getElementById('email');
const send = document.getElementById('send');
const result = document.getElementById('result');
let timer;

email.addEventListener('input', () => {
    clearTimeout(timer);
    send.disabled = true;
    result.textContent = '';

    // wait until the user stops typing
    timer = setTimeout(async () => {
        const value = email.value;
        if (!value || !email.checkValidity()) return;

        const response = await fetch('{{ url('/check-email') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: value })
        });

        if (value !== email.value) return; // they typed something else

        if (!response.ok) {
            result.textContent = 'Could not check. Wait a minute and try again.';
            return;
        }

        const data = await response.json();
        result.textContent = data.exists ? '' : '❌ Email is not registered';
        send.disabled = !data.exists;
    }, 700);
});
</script>