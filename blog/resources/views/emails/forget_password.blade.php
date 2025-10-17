<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reset Your Password</title>
</head>

<body>
    <h1>Reset Your Password</h1>
    <a href="{{ route('reset.password.get', $token) }}">Rest Password</a>
</body>

</html>
