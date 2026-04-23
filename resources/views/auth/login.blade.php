<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập - EduManage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-logo h1 {
            font-size: 2rem;
            font-weight: bold;
            color: #1E293B;
        }

        .login-logo h1 i {
            color: #2563EB;
            margin-right: 0.5rem;
        }

        .login-logo p {
            color: #64748B;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .login-card {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08), 0 4px 12px rgba(0,0,0,0.04);
        }

        .login-card .form-label {
            font-weight: 500;
            color: #1E293B;
            font-size: 0.875rem;
            margin-bottom: 0.35rem;
        }

        .login-card .form-control {
            padding: 0.65rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: 0.9rem;
        }

        .login-card .form-control:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .login-card .input-group-text {
            background: #F8FAFC;
            border: 1px solid #e2e8f0;
            border-radius: 8px 0 0 8px;
            color: #64748B;
        }

        .login-card .input-group .form-control {
            border-radius: 0 8px 8px 0;
        }

        .btn-login {
            background-color: #2563EB;
            border: none;
            color: #fff;
            padding: 0.65rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #1d4ed8;
            color: #fff;
        }

        .demo-accounts {
            background: #F8FAFC;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            margin-top: 1.5rem;
            font-size: 0.8rem;
        }

        .demo-accounts h6 {
            font-size: 0.8rem;
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 0.5rem;
        }

        .demo-accounts .account-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.2rem 0;
            color: #64748B;
        }

        .demo-accounts .account-row .role-label {
            font-weight: 600;
            color: #1E293B;
            min-width: 80px;
        }

        .demo-accounts .account-row code {
            font-size: 0.75rem;
            background: #e2e8f0;
            padding: 0.1rem 0.35rem;
            border-radius: 4px;
            color: #1E293B;
        }

        .alert {
            font-size: 0.85rem;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-logo">
            <h1><i class="bi bi-mortarboard-fill"></i>EduManage</h1>
            <p>Hệ thống quản lý giáo dục</p>
        </div>

        <div class="login-card">
            <h5 class="mb-3 fw-bold" style="color: #1E293B;">Đăng nhập</h5>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}"
                               placeholder="Nhập email" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password"
                               placeholder="Nhập mật khẩu" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập
                </button>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
