<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Register | Abshar Beauty Saloon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Cormorant+Garamond:ital,wght@1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary: #8E44AD;
            --accent: #E84393;
            --dark: #2C1A32;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(rgba(44, 26, 50, 0.85), rgba(44, 26, 50, 0.85)), 
                        url('https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?q=80&w=2070&auto=format&fit=crop');
            background-size: cover; background-position: center; height: 100vh;
            display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .auth-container { width: 100%; max-width: 550px; padding: 20px; }
        .auth-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            padding: 45px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.6);
        }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; font-weight: 700; font-size: 32px; color: var(--dark);
        }
        .form-label { font-weight: 600; color: #666; font-size: 12px; text-transform: uppercase; letter-spacing: 1.2px; }
        .form-control {
            border-radius: 12px; padding: 12px; border: 1px solid #E0E0E0; background: #FBFBFB;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(142, 68, 173, 0.1); }
        .btn-reg {
            background: linear-gradient(45deg, var(--dark), var(--primary));
            border: none; border-radius: 12px; padding: 15px; font-weight: 800; color: white;
            transition: all 0.3s; margin-top: 15px; letter-spacing: 1px;
        }
        .btn-reg:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(142, 68, 173, 0.4); color: white; }
        .footer-link { color: var(--accent); font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h1 class="brand-name">Join Abshar Saloon</h1>
                <p class="text-muted">Create a professional staff account</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="email@abshar.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-reg w-100">CREATE MY ACCOUNT</button>
            </form>

            <div class="text-center mt-4 pt-2">
                <p class="text-muted small">Already registered? <a href="{{ route('login') }}" class="footer-link">Sign In Here</a></p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Registration Error',
                html: '{!! implode("<br>", $errors->all()) !!}',
                confirmButtonColor: '#E84393',
            });
        @endif
    </script>
</body>
</html>