<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="user-info" style="padding: 10px; font-weight: bold; color: black;">
        @auth
            Welcome, {{ auth()->user()->FirstName ?? auth()->user()->Username ?? 'User' }} UserID {{ auth()->user()->UserID ?? auth()->user()->Username ?? 'User' }}
            @else
            Welcome, Guest!
        @endauth
        </div>
        <div>
            <!-- Logo -->
            <div class="logo">
                <h2>wee<span style="font-weight: normal;">GIT</span></h2>
                <p>Lost & Found DB</p>
            </div>

            <!-- Search -->
            <div style="margin: 20px 0;">
                <input type="text" placeholder="Search weeGIT..." style="width: 100%; padding: 10px; border-radius: 20px; border: none;" />
            </div>

            <!-- Navigation -->
            <div class="nav-links">
                <a href="{{ route('user.dashboard') }}"><i class="fas fa-th-large"></i> Browse All</a>
                <a href="{{ route('user.inbox') }}"><i class="fas fa-inbox"></i> Inbox</a>
                <a href="{{ route('user.listItems') }}"><i class="fas fa-list"></i> List an Item</a>
                <a href="{{ route('user.claims') }}"><i class="fas fa-clipboard-check"></i> Claims</a>
                <a href="#"><i class="fas fa-info-circle"></i> About Us</a>
            </div>
        </div>
        <!-- Logout -->
        <a href="{{ route('user.logout') }}" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>

    <div class="main-content">
        @yield('content')
    </div>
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