<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>lpgin</h1>
    <form action="/login" method="POST">
        @csrf
        <input type="email" name="email" id="email" required>
        <input type="password" name="password" id="password">
        <button type="submit">Login</button>
    </form>
</body>
</html>