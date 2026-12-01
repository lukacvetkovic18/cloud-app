<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | CloudApp</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
</head>

<body>

    <div class="app-wrapper">

        @include('partials.sidebar')
        
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <div class="main-wrapper">

            @include('partials.topbar')

            <main class="main-content">

                @include('partials.alerts')

                @yield('content')

            </main>

        </div>

    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <script>
        const sidebar = document.getElementById('appSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (sidebar && sidebarToggle && sidebarOverlay) {

            function setSidebarOpen(isOpen) {
                sidebar.classList.toggle('sidebar-open', isOpen);
                sidebarOverlay.classList.toggle('active', isOpen);
                document.body.classList.toggle('sidebar-visible', isOpen);

                sidebarToggle.setAttribute(
                    'aria-expanded',
                    String(isOpen)
                );
            }

            sidebarToggle.addEventListener('click', function () {
                setSidebarOpen(
                    !sidebar.classList.contains('sidebar-open')
                );
            });

            sidebarOverlay.addEventListener('click', function () {
                setSidebarOpen(false);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    setSidebarOpen(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) {
                    setSidebarOpen(false);
                }
            });
        }
    </script>

</body>
</html>