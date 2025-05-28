<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Freeman&family=Fustat&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Fustat', sans-serif !important;
        }
        h1, h2, h3, h4, h5, h6, .font-freeman, .page-title {
            font-family: 'Freeman', sans-serif !important;
        }
    </style>
    
=======
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="user-info" style="padding: 10px; font-weight: bold; color: black;">
    @auth
        Logged in user, {{ auth()->user()->FirstName ?? auth()->user()->Username ?? 'User' }}!
    @else
        Welcome, Guest!
    @endauth
</div>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fa-solid fa-crown"></i>
                <h2>ADMIN</h2>
                <p>localhost.admin</p>
            </div>
            <nav class="nav-links">
                <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="{{ route('admin.items') }}"><i class="fa-solid fa-box-open"></i> Listed Items</a>
                <a href="{{ route('admin.claims') }}"><i class="fa-solid fa-clipboard-check"></i> Claims</a>
                <a href="{{ route('admin.reports') }}"><i class="fa-solid fa-chart-pie"></i> Reports</a>
            </nav>
            <a href="{{ route('admin.logout') }}" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @if (session('success'))
<script>
    Swal.fire({
        title: 'Success!',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if (session('error'))
<script>
    Swal.fire({
        title: 'Error!',
        text: "{{ session('error') }}",
        icon: 'error',
        confirmButtonText: 'OK'
    });
</script>
@endif
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to undo this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'YES',
                cancelButtonText: 'NO',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
</body>

</html>