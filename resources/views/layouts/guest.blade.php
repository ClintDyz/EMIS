<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EMIS') - Equipment Monitoring Information System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 50%, #0a58ca 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .auth-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            width: 100%;
            max-width: 440px;
            overflow: hidden;
        }
        .auth-header {
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }
        .auth-logo {
            width: 56px;
            height: 56px;
            background: #0d6efd;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto .75rem;
            font-size: 1.5rem;
            color: #fff;
        }
        .auth-body { padding: 0 2rem 2rem; }
        .auth-footer {
            background: #f8f9fa;
            padding: 1rem 2rem;
            text-align: center;
            font-size: .8125rem;
            color: #6c757d;
        }
        .auth-card .form-control {
            border-radius: 8px;
            padding: .625rem .875rem;
            font-size: .875rem;
        }
        .auth-card .btn-primary {
            padding: .625rem;
            font-weight: 600;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo"><i class="fas fa-microchip"></i></div>
            <h4 class="fw-bold mb-1">EMIS</h4>
            <p class="text-muted small mb-0">Equipment Monitoring Information System</p>
        </div>
        <div class="auth-body">
            @yield('content')
        </div>
        <div class="auth-footer">
            &copy; {{ date('Y') }} EMIS. All rights reserved.
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
