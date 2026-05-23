<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Login | Abshar Beauty Saloon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Fonts & Icons -->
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
            background: var(--dark);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            background: linear-gradient(rgba(44, 26, 50, 0.85), rgba(44, 26, 50, 0.85)), 
                        url('https://images.unsplash.com/photo-1560066984-138dadb4c035?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .brand-logo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            box-shadow: 0 10px 20px rgba(142, 68, 173, 0.3);
            margin-bottom: 20px;
        }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
            font-weight: 700;
            font-size: 28px;
            color: var(--dark);
            margin-bottom: 5px;
        }
        .form-label { font-weight: 600; color: #555; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #E0E0E0;
            background: #F9F9F9;
            transition: all 0.3s;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(142, 68, 173, 0.15);
            border-color: var(--primary);
            background: #fff;
        }
        .btn-login {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            color: white;
            transition: transform 0.3s, box-shadow 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(232, 67, 147, 0.4);
            color: white;
        }
        .footer-link { color: var(--primary); font-weight: 700; text-decoration: none; }
        .footer-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card text-center">
            <img src="{{ asset('assets/images/logo.jpeg') }}" class="brand-logo" alt="Logo">
            <h1 class="brand-name">Abshar Beauty Saloon</h1>
            <p class="text-muted mb-4">Welcome back! Please login to your account.</p>

            <form method="POST" action="{{ route('login') }}" class="text-start">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-regular fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="name@example.com" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label class="form-label">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fa-solid fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">LOG IN TO SYSTEM</button>
            </form>

            
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Access Denied',
                html: '{!! implode("<br>", $errors->all()) !!}',
                confirmButtonColor: '#8E44AD',
            });
        @endif
    </script>
</body>
</html>