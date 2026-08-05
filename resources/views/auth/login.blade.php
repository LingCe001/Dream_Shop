<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Dream Shop</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="bg-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header text-center">
                    <h3 class="my-2"><i class="fas fa-store me-2"></i>Dream Shop</h3>
                    <p class="text-muted small mb-2">Sign in to your account</p>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-floating mb-3">
                            <input class="form-control @error('username') is-invalid @enderror"
                                   id="username" name="username" type="text"
                                   value="{{ old('username') }}" placeholder="Username" required autofocus />
                            <label for="username">Username</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" id="password" name="password" type="password"
                                   placeholder="Password" required />
                            <label for="password">Password</label>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="form-check mb-0">
                                <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1" />
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <a class="small" href="{{ route('password.request') }}">Forgot password?</a>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg" type="submit">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small mb-2">
                        Customer only?
                        <a href="{{ route('register') }}">Register a new customer account</a>
                    </div>
                    <div class="small text-muted">
                        Staff / admin accounts are created by an administrator.
                    </div>
                </div>
            </div>
            <div class="text-center text-white-50 small mt-3 mb-4">
                Demo: admin/admin123 · manager/manager123 · sales/sales123 · customer/customer123
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
