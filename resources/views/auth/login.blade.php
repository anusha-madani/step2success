<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Step2Success</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #2563eb;
            --slate-dark: #0f172a;
            --bg-light: #f8fafc;
            --text-slate: #475569;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            /* Subtly matches your home layout backgrounds */
            background-image: radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.03) 0%, transparent 90%);
        }

        .login-card {
            background: #ffffff;
            padding: 45px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.04);
            width: 100%;
            max-width: 420px;
            /* Syncs with the clean Top-Border indicator logic of Step2Success */
            border-top: 5px solid var(--primary-blue);
            transition: transform 0.3s ease;
        }

        .brand-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--slate-dark);
            text-align: center;
            margin-bottom: 5px;
        }

        .brand-title span {
            color: var(--primary-blue);
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--slate-dark);
        }

        .form-control {
            border: 1px solid #e2e8f0;
            padding: 13px 16px;
            border-radius: 10px;
            background-color: #f8fafc;
            font-size: 0.9rem;
            color: var(--slate-dark);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        /* Redesigned Login Button matching the high-end dashboard styles */
        .btn-login {
            background-color: var(--primary-blue);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            padding: 13px;
            border: none;
            border-radius: 10px;
            width: 100%;
            margin-top: 25px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #1d4ed8;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
            transform: translateY(-2px);
            color: #ffffff;
        }

        .form-check-label {
            color: var(--text-slate);
            font-weight: 500;
        }

        .form-check-input:checked {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .error-msg {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        
        .error-msg::before {
            content: '\f06a';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            margin-right: 5px;
        }

        .register-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .register-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-title">STEP2 <span>SUCCESS</span></div>
    <p class="text-center text-muted small mb-4">Access your career advancement workspace</p>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf 

        <div class="mb-3">
            <label for="email" class="form-label mb-2">Email Address</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="developer@example.com" value="{{ old('email') }}" required autofocus>
            @error('email') <span class="error-msg">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label mb-2">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            @error('password') <span class="error-msg">{{ $message }}</span> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label small" for="remember_me">
                    Remember me
                </label>
            </div>
            {{-- <a href="{{ route('password.request') }}" class="small text-muted text-decoration-none hover:underline">Forgot Password?</a> --}}
        </div>

        <button type="submit" class="btn-login">SIGN IN</button>

        <div class="text-center mt-4 pt-1">
            <p class="small text-muted mb-0">Don't have an account? 
                <a href="{{ route('register') }}" class="register-link">Register Now</a>
            </p>
        </div>
    </form>
</div>

</body>
</html>