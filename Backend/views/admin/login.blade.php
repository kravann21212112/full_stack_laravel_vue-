<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>ShopZone Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand .icon {
            font-size: 2.5rem;
            color: #f59e0b;
        }

        .brand h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin: 8px 0 4px;
        }

        .brand p {
            color: #64748b;
            font-size: 0.88rem;
            margin: 0;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
        }

        .form-control {
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-login {
            background: linear-gradient(135deg, #0f172a, #1e3a5f);
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .alert {
            border-radius: 8px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="brand">
                <div class="icon"><i class="bi bi-bag-heart-fill"></i></div>
                <h1>ShopZone Admin</h1>
                <p>Sign in to manage your store</p>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ $errors->first() }}
                </div>
            @endif
            <form action="/admin/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                        autofocus placeholder="admin@shop.com">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-login">Sign In</button>
            </form>
        </div>
    </div>
</body>

</html>
