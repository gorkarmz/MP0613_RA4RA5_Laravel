<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Movies List')</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body class="bg-light">

    @section('header')
    <header class="bg-white border-bottom py-3 mb-4">
        <div class="container text-center">
            <h2 class="h4">CABECERA DE LA WEB (MASTER)</h2>
            <img src="{{ asset('img/header.jpg') }}" alt="Cabecera de la web" class="img-fluid rounded" style="max-height: 150px;">
        </div>
    </header>
    @show

    <main class="container my-4">
        @yield('content')
    </main>

    @section('footer')
    <footer class="bg-white border-top py-3 mt-5">
        <div class="container text-center">
            <h2 class="h5">PIE DE PAGINA (MASTER)</h2>
            <img src="{{ asset('img/footer.jpg') }}" alt="Pie de pagina" class="img-fluid rounded" style="max-height: 130px;">
        </div>
    </footer>
    @show

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>
