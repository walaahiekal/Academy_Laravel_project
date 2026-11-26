<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | EduManage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <aside class="col-md-2 bg-dark text-white min-vh-100 p-3">

                <h4 class="fw-bold mb-5">EduManage</h4>

                <div class="nav flex-column gap-2">

                    <a href="{{ route('home') }}" class="nav-link text-white">
                        Dashboard
                    </a>

                    <a href="{{ route('students.index') }}" class="nav-link text-white">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}" class="nav-link text-white">
                        Courses
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="mt-4">
                        @csrf

                        <button type="submit" class="nav-link text-white border-0 bg-transparent">
                            Logout
                        </button>
                    </form>

                </div>
            </aside>

            <!-- Main Content -->
            @yield('content')

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>

</html>
