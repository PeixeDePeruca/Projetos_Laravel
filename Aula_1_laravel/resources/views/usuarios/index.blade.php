<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


</head>

<body>
    @if ($idade >= 18)
        <p>{{ $nome }} Já pode ser preso</p>
    @else
        <p>{{ $nome }} Vá jogar Roblox! >:/ </p>

    @endif
</body>


</html>