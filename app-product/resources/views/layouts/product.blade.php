<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Portfolio - Web Developer')</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/product.css">
</head>

<body>

    <!-- Navigation -->

    <nav class="navbar">
        <div class="brand">MyPortfolio</div>
        <ul>
        <li><a href="{{ route('index') }}">Home</a></li>
        <li><a href="{{ route('abouts') }}">About</a></li>
        <li><a href="{{ route('testimonials') }}">Testimonials</a></li>
       

        </ul>
        </nav>
    <!-- Main Content -->

    @yield('content')

    <!-- Footer -->

    <footer>

        <div class="container">

            <p>© {{ date('Y') }} Portfolio. Built with Laravel {{ app()->version() }}</p>

        </div>

    </footer>

</body>

</html>