<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>

    <link rel="stylesheet" href="{{ asset('bootstrap-3.4.1-dist/css/bootstrap.min.css') }}">

    <style>
        body {
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #0f172a, #2563eb);
            display: flex;
            justify-content: center;
            align-items: center;
             font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 3px;
            border-radius: 15px;
            background: linear-gradient(135deg, #2563eb, #9333ea, #06b6d4);
            box-shadow: 0 15px 35px rgba(0,0,0,0.35);
            animation: fadeIn 0.8s ease-out;

        }


       .login-inner {
        background: white;
        padding: 35px;
        border-radius: 12px;
        animation: fadeIn 1.1s ease-out;

       }

    .login-title {
        text-align: center;
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 4px;
        color: #1e293b;
    }

    .login-subtitle {
        text-align: center;
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 26px;
    }

    label {
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        height: 45px;
        border-radius: 8px;
        border: 1px solid #cbd5f5;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 8px rgba(37,99,235,0.4);
    }

    .btn-login {
        height: 45px;
        border-radius: 8px;
        background: linear-gradient(90deg, #2563eb, #1d4ed8);
        color: white;
        font-weight: bold;
        border: none;
        transition: 0.3s;
    }

    .btn-login:hover {
    background: linear-gradient(90deg, #1d4ed8, #1e40af);
    transform: translateY(-1px);
    color: white;
}

    .auth-divider {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 22px 0 16px;
        color: #94a3b8;
        font-size: 12px;
    }
    .auth-divider::before,
    .auth-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .register-link-row {
        text-align: center;
        font-size: 13.5px;
        color: #64748b;
    }

    .register-link-row a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
    }

    .register-link-row a:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

          .footer-text {
           text-align: center;
           margin-top: 22px;
           font-size: 12px;
           color: #94a3b8;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="login-inner">

        <div class="login-title">
            Reset Password
        </div>
        <div class="login-subtitle">
            Enter your email and choose a new password
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/forgot-password">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
            </div>

            <button type="submit" class="btn btn-login btn-block">
                Reset Password
            </button>
        </form>

        <div class="auth-divider">or</div>

        <div class="register-link-row">
            Remembered it? <a href="/login">Back to login</a>
        </div>

        <div class="footer-text">
            Printing ERP © 2026
        </div>

    </div>

</div>

</body>
</html>