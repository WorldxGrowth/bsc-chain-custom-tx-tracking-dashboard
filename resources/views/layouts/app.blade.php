<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>@yield('title', 'VD Track Dashboard')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-bg: #0b0e11;
            --sidebar-bg: #181a20;
            --accent-blue: #2f8af5;
            --card-bg: #1e2329;
            --text-gray: #848e9c;
        }

        body {
            background-color: var(--primary-bg);
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding-bottom: 70px; /* Space for Mobile Bottom Nav */
        }

        @media (min-width: 992px) {
            body { padding-bottom: 0; padding-left: 260px; }
            .mobile-nav { display: none !important; }
        }

        .main-content { padding: 20px; }
    </style>
</head>
<body>

    @include('partials.sidebar')
    
    <div class="main-wrapper">
        @include('partials.header')

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @include('partials.mobile_nav')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>