<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Futsal Chautari</title>
</head>
<body>
    <h1>Create an account</h1>
    <p>{{ session('status') }}</p>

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
        <p><label>Password <input type="password" name="password" minlength="8" required></label></p>
        <p><label>Confirm password <input type="password" name="password_confirmation" required></label></p>
        <button type="submit">Register</button>
    </form>

    <p><a href="{{ route('login') }}">Already have an account? Log in</a></p>

<script>
const form = document.querySelector('form');
const button = form.querySelector('button');
const email = form.elements['email'];
const phone = form.elements['phone'];
const password = form.elements['password'];
const confirmation = form.elements['password_confirmation'];

function messageFor(input) {
    const p = document.createElement('p');
    input.closest('p').after(p);
    return p;
}
const emailMessage = messageFor(email);
const phoneMessage = messageFor(phone);
const passwordMessage = messageFor(confirmation);

let emailOk = false;
let lastEmail = '';
let timer;

function update() {
    const phoneOk = /^[0-9]{10}$/.test(phone.value);
    phoneMessage.textContent = phone.value && !phoneOk ? '❌ Phone number must be exactly 10 digits' : '';

    const longEnough = password.value.length >= 8;
    const match = password.value === confirmation.value;

    if (password.value && !longEnough) passwordMessage.textContent = '❌ Password needs at least 8 characters';
    else if (confirmation.value && !match) passwordMessage.textContent = '❌ Passwords do not match';
    else passwordMessage.textContent = '';

    button.disabled = !(emailOk && phoneOk && longEnough && match);
}

async function checkEmail() {
    const value = email.value;
    if (!value) return;

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        emailMessage.textContent = '❌ Enter a valid email address';
        return;
    }

    try {
        const response = await fetch('{{ url('/check-email') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email: value })
        });

        if (response.redirected || response.status === 419) { window.location.reload(); return; }
        if (!response.ok) throw new Error(response.status);

        const data = await response.json();
        if (value !== email.value) return;

        emailOk = !data.exists;
        emailMessage.textContent = data.exists ? '❌ Email is already registered' : '';
    } catch (error) {
        console.error('Email check failed:', error);
        emailMessage.textContent = 'Check failed: ' + error.message;
        emailOk = true; // the server checks again on submit
    }
    update();
}

// also notices values filled in by the browser's autofill
function watch() {
    if (email.value !== lastEmail) {
        lastEmail = email.value;
        emailOk = false;
        emailMessage.textContent = '';
        clearTimeout(timer);
        timer = setTimeout(checkEmail, 700);
    }
    update();
}

[email, phone, password, confirmation].forEach(input => input.addEventListener('input', watch));
setInterval(watch, 500);
watch();

window.addEventListener('pageshow', event => {
    if (event.persisted) window.location.reload();
});
</script>
</body>
</html>