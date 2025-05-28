<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Freeman&family=Fustat&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="font-fustat">
    <div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div>

<body class="bg-gray-100">
    <div class="dashboard-container flex">

        <!-- Sidebar -->
        <div class="sidebar bg-[#159895] text-white w-64 min-h-screen flex flex-col justify-between px-4 py-6">

            <!-- Logo -->
            <div>
                <div class="logo mb-8 flex items-center space-x-2 px-2">
                    <img src="{{ asset('images/weegit.png') }}" alt="weeGIT Logo" class="h-8">
                </div>

                <!-- User Info -->
                <div class="user-info font-semibold mb-6 px-2">
                   @auth
            Welcome, {{ auth()->user()->FirstName ?? auth()->user()->Username ?? 'User' }} UserID {{ auth()->user()->UserID ?? auth()->user()->Username ?? 'User' }}
            @else
            Welcome, Guest!
        @endauth
                </div>

                <!-- Navigation Links -->
                <nav class="nav-links flex flex-col space-y-2">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                        <i class="fas fa-th-large"></i> Browse All
                    </a>
                    <a href="{{ route('user.inbox') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                        <i class="fas fa-inbox"></i> Inbox
                    </a>
                    <a href="{{ route('user.listItems') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                        <i class="fas fa-list"></i> List an Items
                    </a>
                    <a href="{{ route('user.claims') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                        <i class="fas fa-clipboard-check"></i> Claims
                    </a>
                    <a href="{{ route('user.aboutus') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                        <i class="fas fa-info-circle"></i> About Us
                    </a>
                </nav>
            </div>

            <!-- Logout -->
            <div class="logout mt-8">
                <a href="{{ route('user.logout') }}" class="flex items-center gap-3 px-4 py-2 hover:bg-[#13807e] rounded-full">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-1 p-6">
            @yield('content')
        </div>

    </div>
</div>

</body>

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
</html>
