<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi-Role</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        form { max-width: 420px; display: flex; flex-direction: column; gap: 0.75rem; }
        label { display: flex; flex-direction: column; font-weight: 600; gap: 0.35rem; }
        input[type="email"], input[type="password"], select { padding: 0.5rem; font-size: 1rem; }
        .errors { color: #b91c1c; background: #fee2e2; padding: 0.75rem; border-radius: 6px; }
    </style>
</head>
<body>
    <h1>Login</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>
            Peran
            <select name="role" required>
                <option value="buyer" {{ old('role') === 'buyer' ? 'selected' : '' }}>Pembeli</option>
                <option value="seller" {{ old('role') === 'seller' ? 'selected' : '' }}>Penjual</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </label>
        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <label style="flex-direction: row; align-items: center; gap: 0.5rem; font-weight: 400;">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            Remember me
        </label>
        <button type="submit">Login</button>
    </form>
</body>
</html>
