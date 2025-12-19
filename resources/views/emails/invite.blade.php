<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>[Convite] - Ponto de Coleta</h1>

    <p>Usuário, {{$invite->user->name}} enviou um convite para ser membro da plataforma.</p>

    <p>Clique no link abaixo e realize seu cadastro.</p>
    {!! $invite->inviteLink() !!}
</body>

</html>