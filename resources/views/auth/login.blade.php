<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - DreamsPOS</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.css') }}">
</head>
<body class="account-page">
<div class="main-wrapper">
<div class="account-content">
<div class="login-wrapper">
<div class="login-content">
<form>
<div class="login-userset">
<div class="login-logo"><img src="{{ asset('assets/img/logo.svg') }}" alt="Logo"></div>
<div class="login-userheading"><h3>Sign In</h3><h4>Access your dashboard</h4></div>
<div class="mb-3"><label class="form-label">Email</label><div class="input-group"><span class="input-group-text"><i class="ti ti-mail"></i></span><input type="email" class="form-control" placeholder="Enter email"></div></div>
<div class="mb-3"><label class="form-label">Password</label><div class="input-group"><span class="input-group-text"><i class="ti ti-lock"></i></span><input type="password" class="form-control" placeholder="Enter password"></div></div>
<div class="d-flex justify-content-between mb-4">
<div class="form-check"><input class="form-check-input" type="checkbox" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
<a href="{{ route('password.request') }}">Forgot Password?</a>
</div>
<button type="submit" class="btn btn-primary w-100">Sign In</button>
<div class="text-center mt-4">Don't have an account? <a href="{{ route('register') }}">Register</a></div>
</div>
</form>
</div>
<div class="login-img"><img src="{{ asset('assets/img/login.jpg') }}" alt="Login"></div>
</div>
</div>
</div>
</body></html>
