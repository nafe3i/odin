<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>

<body>
    <h2>Inscription</h2>
    <form action="/registre" method="POST">
        @csrf
        <label for="name"><input type="text" id="name" name="name" required>Nom Complete</label><br><br>
        <label for="email"><input type="email" id="email" name="email" required>Email</label>
        <label for="password"><input type="password" id="password" name="password" required>password</label>
        <button type="submit">S'inscrire</button>
    </form>
</body>

</html>