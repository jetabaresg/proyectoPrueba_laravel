<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{route('sales.store')}}" method="post">
        @csrf 
        <input type="text" name="test" id="">
        <button type="submit">Guardar</button>
    </form>
</body>
</html>