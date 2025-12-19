<!-- resources/views/errors/419.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessão Desconectada</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <h1>Sessão Desconectada</h1>
        <p>Sorry, your session has expired. Please refresh the page and try again.</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary">Go Back</a>
        <a href="https://www.pontodecoleta.com.br/login" class="btn btn-primary">Go Back</a>
    </div>
</body>
</html>