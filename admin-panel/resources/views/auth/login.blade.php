<!DOCTYPE html>
<html>
<head><title>Login Admin SDI</title></head>
<body>
    <h2>Login Admin</h2>
    @if ($errors->any())
        <div style="color:red">{{ $errors->first('error') }}</div>
    @endif
    <form method="POST">
        @csrf
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>