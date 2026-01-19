<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - DreamsPOS</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="account-page">
<div class="main-wrapper">
<div class="account-content">
<div class="login-wrapper">
<div class="login-content">
<form>
<div class="login-userset">
<div class="login-logo"><img src="{{ asset('assets/img/logo.svg') }}" alt="Logo"></div>
<div class="login-userheading"><h3>Forgot Password?</h3><h4>Enter your email to reset your password</h4></div>
<div class="mb-4"><label class="form-label">Email</label><input type="email" class="form-control" placeholder="Enter your email"></div>
<button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
<div class="text-center mt-4"><a href="{{ route('login') }}">Back to Login</a></div>
</div>
</form>
</div>
<div class="login-img"><img src="{{ asset('assets/img/login.jpg') }}" alt="Forgot"></div>
</div>
</div>
</div>
</body></html>
