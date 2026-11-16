
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Gera Gear CRM')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand" href="{{ route('dashboard') }}">
            Gera Gear CRM
        </a>

        @auth
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">

                <div class="navbar-nav me-auto">
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('contacts.index') }}">Contacts</a>
                    <a class="nav-link" href="{{ route('pipeline') }}">Sales Pipeline</a>
                </div>

                <div class="navbar-nav ms-auto align-items-lg-center">

                    @if(auth()->user()->is_admin)
                        <a class="btn btn-outline-light btn-sm me-lg-3"
                           href="{{ route('employees.create') }}">
                            Create Employee Login
                        </a>
                    @endif

                    <span class="navbar-text me-lg-3">
                        Hello, {{ auth()->user()->username }}
                    </span>

                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>

                </div>
            </div>
        @endauth

    </div>
</nav>

<main class="container py-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
