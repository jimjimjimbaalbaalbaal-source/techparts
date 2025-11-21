<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'TechPartsHub')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('product.view') }}">TechPartsHub</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    {{-- 🏠 Home: Fixed to point to 'product.view' --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('product.view') }}">Home</a>
                    </li>

                    {{-- 📦 Products: Points to Admin List 'product.list' --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('product.list') }}">Products</a>
                    </li>

                    {{-- ➕ Add Product --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('product.create') }}">Add Product</a>
                    </li>
                    
                    {{-- Optional: Transaction & Account (As per Lab Manual) --}}
                    <li class="nav-item"><a class="nav-link" href="#">Transaction</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Account</a></li>

                </ul>
            </div>

        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <p class="mb-0">&copy; {{ date('Y') }} TechPartsHub | All Rights Reserved</p>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>