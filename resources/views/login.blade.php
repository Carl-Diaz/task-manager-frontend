<!DOCTYPE html>
<html>
<head>
    <title>Login - Task Manager</title>
    <style>
        body { font-family: sans-serif; margin: 50px; }
        form { max-width: 300px; margin: 0 auto; }
        input, button { width: 100%; padding: 10px; margin: 5px 0; }
    </style>
</head>
<body>
    <h2>Login</h2>
    @if($errors->any())
        <div style="color: red">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <div style="text-align: center; margin-top: 20px;">
    ¿No tienes cuenta? <a href="{{ route('register.show') }}">Regístrate aquí</a>
</div>
    </form>
</body>
</html>