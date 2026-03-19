<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoginPage</title>


    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">

    <link rel="stylesheet" href="{{ asset('css/custom-css/login.css') }}">
    <script src="{{ asset('js/custom-js/login.js') }}"></script>


</head>
<body>
    

<div class="login-card">
    <h2>Login</h2>


    <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="d-block mx-auto mb-3" style="width: 120px;">

    <form method="POST" action="{{ route('login') }}">
        @csrf

    <!-- display error message -->
        @if($errors->any())
        <div class="alert alert-danger">
        {{ $errors->first() }}
        </div>
        @endif

        
        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
        </div>

        <!-- Submit button -->
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>


    <H6 class="text-center mt-3">Don't have an account? <a href="#" class="text-decoration-none"><i>Contact the reception of the hospital</i></a></H6>
</div>


</body>
</html>