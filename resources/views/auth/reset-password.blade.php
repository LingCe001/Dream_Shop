<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>New Password - Dream Shop</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="bg-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header text-center">
                    <h3 class="my-2"><i class="fas fa-lock me-2"></i>New Password</h3>
                    <p class="text-muted small mb-2">Enter and confirm your new password</p>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}" />
                        <input type="hidden" name="email" value="{{ old('email', $email) }}" />

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email"
                                   value="{{ old('email', $email) }}" readonly disabled />
                            <div class="form-text">Email checked and confirmed from the database.</div>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" type="password"
                                   placeholder="New password" required minlength="4" autofocus />
                            <label for="password">New password</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control"
                                   id="password_confirmation" name="password_confirmation" type="password"
                                   placeholder="Confirm password" required minlength="4" />
                            <label for="password_confirmation">Confirm password</label>
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg" type="submit">
                                <i class="fas fa-save me-1"></i> Save new password
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small">
                        <a href="{{ route('password.request') }}">Use a different email</a>
                        &middot;
                        <a href="{{ route('login') }}">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
