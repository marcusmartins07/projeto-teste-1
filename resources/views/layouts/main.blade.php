<!DOCTYPE html>
<html>
<head>
    <title>Projeto Teste 01</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body class="d-flex flex-column min-vh-100">

@include('layouts.header')

<div class="container mt-4 flex-fill">
    @yield('conteudo')
</div>

@include('layouts.footer')

</body>
</html>