<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Blade Direcrive</title>
</head>
<body>
    {{-- This is the comment in side the blade file --}}

    <h1></h1>
    <h1>This is 3rd  Blade Template</h1>
    <h2>My name is : {{ $name }}</h2>
    <h2>Email is : {{ $email }}</h2>
    
    @for($i=0; $i<=10;$i++)
    <p>{{ $i }}</p>
    @if($i==5)
    <h1>The lucky number is :{{ $i }}</h1>
    @endif
 
    @endfor

</body>
</html>    
