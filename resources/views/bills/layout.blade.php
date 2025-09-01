{{-- <!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Billing System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #e5e7eb; padding:8px; }
        .btn { padding:6px 10px; border:1px solid #111827; border-radius:6px; text-decoration:none; }
        .btn-primary { background:#111827; color:#fff; }
        .btn-danger { background:#ef4444; color:#fff; border-color:#ef4444; }
        .btn-outline { background:#fff; color:#111827; }
        .container { max-width: 1000px; margin: 20px auto; }
        @media print {
            .no-print { display: none !important; }
            table, th, td { border:1px solid #000; }
        }
    </style>
</head>
<body class="antialiased">
<div class="container">
    <div class="no-print" style="margin-bottom: 16px;">
        <a class="btn btn-outline" href="{{ route('bills.index') }}">Bills</a>
        <a class="btn btn-primary" href="{{ route('bills.create') }}">New Bill</a>
    </div>

    @if(session('success'))
        <div style="padding:10px; background:#dcfce7; border:1px solid #16a34a; border-radius:6px; margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</div>
@yield('scripts')
</body>
</html> --}}

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Billing System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite('resources/css/app.css')

    <style>
        @media print {
            .no-print { display: none !important; }
            table, th, td { border:1px solid #000 !important; }
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('bills.index') }}">Billing System</a>
            <div>
                <a class="btn btn-outline-light me-2" href="{{ route('bills.index') }}">
                    <i class="bi bi-file-earmark-text"></i> Bills
                </a>
                <a class="btn btn-success" href="{{ route('bills.create') }}">
                    <i class="bi bi-plus-circle"></i> New Bill
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        {{-- Flash success message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Page Content --}}
        <div class="card shadow-sm">
            <div class="card-body">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>
