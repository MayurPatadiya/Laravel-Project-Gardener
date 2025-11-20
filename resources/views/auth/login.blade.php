<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GardenerPro</title>
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            /* Greenish tint for GardenPro */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }


        .login-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .logo-area {
            margin-bottom: 1.5rem;
        }

        .logo-area img {
            height: 60px;
            /* Adjust based on your actual logo */
        }

        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #555;
            text-align: left;
            display: block;
            margin-bottom: 0.4rem;
        }

        .form-control {
            padding: 0.7rem 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 0.9rem;
            background-color: #fff;
        }

        .form-control:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        .btn-primary {
            background-color: #2e7d32;
            /* Brand Green */
            border: none;
            padding: 0.7rem;
            font-weight: 600;
            width: 100%;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background-color: #1b5e20;
        }

        .forgot-link {
            font-size: 0.85rem;
            color: #2e7d32;
            text-decoration: none;
            display: block;
            text-align: left;
            margin-top: 0.5rem;
        }

        .welcome-text {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 0.2rem;
        }

        .sub-text {
            font-size: 0.85rem;
            color: #777;
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>

    <div class="login-card">
        {{-- LOGO AREA --}}
        <div class="logo-area bg-light rounded shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-center gap-3">
                <!-- Icon with green gradient -->
                <div class="p-3 rounded-circle"
                    style="background: linear-gradient(135deg, #4caf50, #81c784); color: white;">
                    <i class="fas fa-door-open fs-2"></i>
                </div>

                <!-- Text branding -->
                <div class="text-start lh-1">
                    <div class="fw-bold text-success h4 m-0">GARDENER</div>
                    <small class="fw-bold text-success" style="font-size: 0.7rem; letter-spacing: 1px;">
                        Pro LTD
                    </small>
                </div>
            </div>

        </div>


        <h4 class="welcome-text">Welcome Back</h4>
        <p class="sub-text">Please log in to your account.</p>

        <form action="{{ route('login.store') }}" method="POST" id="loginForm">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email"
                    required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    placeholder="Enter your password" required>
                <a href="#" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-primary mt-2">Login</button>
        </form>

        <div class="mt-4 pt-3 border-top">
            <small class="text-muted">Don't have an account?</small>
            <a href="{{ route('register') }}" class="text-decoration-none fw-bold ms-1" style="color: #2e7d32;">Sign
                Up</a>
        </div>
    </div>

    {{-- SweetAlert2 Script for Errors --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Simulate Login Logic for Demo
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            // Remove this block in real Laravel app (let Laravel handle submission)
            // e.preventDefault(); 

            const email = document.getElementById('email').value;
            if (email.includes('admin')) {
                // Logic handled by backend usually, but for visual feedback:
                Swal.fire({
                    icon: 'success',
                    title: 'Welcome Admin!',
                    text: 'Redirecting to Admin Dashboard...',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });

        // If Laravel returns errors, show SweetAlert
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: '{{ $errors->first() }}',
                confirmButtonColor: '#005ca9'
            });
        @endif
    </script>

    {{-- FontAwesome for Logo Placeholder --}}
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>

</html>
