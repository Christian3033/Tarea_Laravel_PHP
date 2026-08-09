<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>@yield('title', 'Gestión de empleados')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f4f6f9;
        }

        .page-header {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }

        .card {
            border: 0;
            box-shadow: 0 0.25rem 1rem rgba(0, 0, 0, 0.08);
        }

        .required::after {
            content: " *";
            color: #dc3545;
        }

        .table th {
            white-space: nowrap;
        }
    </style>
</head>

<body>

<header class="page-header py-4 mb-4">
    <div class="container">

        <div
            class="d-flex flex-column flex-md-row
                   justify-content-between align-items-md-center gap-3"
        >

            <div>
                <h1 class="h3 mb-1">
                    Gestión de empleados
                </h1>

                <!-- <p class="text-secondary mb-0">
                    Sistema CRUD desarrollado con Laravel.
                </p> -->
            </div>

            <a
                href="{{ route('empleados.index') }}"
                class="btn btn-outline-secondary"
            >
                Inicio
            </a>

        </div>

    </div>
</header>

<main class="container pb-5">

    @if(session('success'))
        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>
        </div>
    @endif

    @if(session('error'))
        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >
            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>
        </div>
    @endif

    @yield('content')

</main>

<footer class="border-top bg-white py-3">
    <div class="container text-center text-secondary small">
        Sistema de gestión de empleados
    </div>
</footer>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

@stack('scripts')

</body>
</html>