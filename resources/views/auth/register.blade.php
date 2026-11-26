
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | EduManage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="row bg-white shadow rounded-4 overflow-hidden w-100" style="max-width:950px">

        <div class="col-md-5 bg-primary text-white p-5 d-flex flex-column justify-content-center">
            <h2 class="fw-bold">EduManage</h2>
            <h3 class="mt-4">Create Your Account</h3>
            <p class="mt-3">Start managing your students and courses today.</p>
        </div>

        <div class="col-md-7 p-5">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                    @endforeach
                    </ul>
                </div>
            @endif
            <h2 class="fw-bold mb-2">Register</h2>
            <p class="text-secondary mb-4">Create a new account.</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input name="name" type="text" class="form-control" placeholder="Enter full name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input name="email" type="email" class="form-control" placeholder="Enter email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" placeholder="Create password">
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password">
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    Create Account
                </button>
            </form>

            <p class="text-center mt-4">
                Already have an account?
                <a href="{{ route('login') }}" class="text-decoration-none">Login</a>
            </p>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
