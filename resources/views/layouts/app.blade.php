<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Libros - Editorial Plus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #004d99;
            --secondary: #f2f6fa;
            --light: #ffffff;
            --dark-text: #212529;
        }
        body {
            background-color: var(--secondary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-text);
        }
        .navbar-custom {
            background-color: var(--primary);
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: var(--light) !important;
            font-weight: 600;
        }
        .navbar-custom .nav-link:hover {
            color: #cce0ff !important;
        }
        hr {
            border-top: 2px solid var(--primary);
            opacity: .2;
        }
        main {
            padding: 2rem 0;
        }
        footer {
            margin-top: 3rem;
            padding: 1rem 0;
            background-color: var(--primary);
            color: var(--light);
            text-align: center;
            font-size: .9rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">📚 Editorial Plus</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('autores.index') }}">Autores</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('libros.index') }}">Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('editoriales.index') }}">Editoriales</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} CREADO POR STEPHANIE PIGUAVE
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
