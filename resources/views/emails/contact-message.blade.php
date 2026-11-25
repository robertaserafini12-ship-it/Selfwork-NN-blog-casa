<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Nuovo messaggio — Casa &amp; Stile</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.5; color: #222;">
    <h2>Nuovo messaggio dal form Contattaci — Casa &amp; Stile</h2>
    <p><strong>Nome:</strong> {{ $data['name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Oggetto:</strong> {{ $data['subject'] }}</p>
    <p><strong>Messaggio:</strong></p>
    <p>{{ $data['message'] }}</p>
</body>
</html>