<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url('/homepage_assets/images/background/forest-background.png');
            /* pastikan ini sesuai path gambar background */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            backdrop-filter: brightness(0.7);
        }

        .login-card {
            background-color: rgba(255, 255, 255, 0.75);
            border-radius: 15px;
        }

        .logo-title {
            font-size: 2.5rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
        }

        .logo-title span {
            color: white;
            background-color: #198754;
            /* Bootstrap success */
            padding: 8px 8px;
            border-radius: 6px;
        }

        .logo-container {
            margin-bottom: 20px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100 text-dark">

    <div class="card shadow p-4 login-card" style="width: 100%; max-width: 400px;">
        <div class="text-center logo-container">
            <h3 class="logo-title u-text u-text-palette-1-base u-font-montserrat u-text-2 m-0"
                style="font-weight: 700; font-size: 2.2rem;">
                My <span style="color: white;">Blog</span>
            </h3>
        </div>

        <h3 class="text-center mb-4">Login</h3>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" id="email"
                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required
                    autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-6">
                    <a href="/" class="btn btn-success w-100">Homepage</a>
                </div>
                <div class="col-6">
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </div>
            </div>
        </form>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
