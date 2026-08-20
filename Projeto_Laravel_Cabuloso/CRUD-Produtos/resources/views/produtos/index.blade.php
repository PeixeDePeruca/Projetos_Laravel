<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>produtos</title>
</head>
<body>
{{--só precisa usar foreach/forendeach, para adicionar mais coisas na pesquisa é só adicionar com chaves--}}
{{--exemplo: Posição: {{$produto-id}}, o texto q vem antes do : é o "print" e oq vem dps é de onde vai puxar a informação--}}
    @foreach ( $produtos as $produto )
        <p>id: {{$produto->id}} - nome: {{ $produto->nome }} bosta</p>
        <hr>

    @endforeach





</body>
</html>