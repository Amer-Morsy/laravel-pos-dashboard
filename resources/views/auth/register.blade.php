<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - DreamsPOS</title>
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
<div class="login-userheading"><h3>Create Account</h3><h4>Create your account to get started</h4></div>
<div class="mb-3"><label class="form-label">Full Name</label><input type="text" class="form-control" placeholder="Enter name"></div>
<div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" placeholder="Enter email"></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" placeholder="Enter password"></div>
<div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" class="form-control" placeholder="Confirm password"></div>
<div class="form-check mb-4"><input class="form-check-input" type="checkbox"><label class="form-check-label">I agree to Terms & Privacy</label></div>
<button type="submit" class="btn btn-primary w-100">Sign Up</button>
<div class="text-center mt-4">Already have an account? <a href="{{ route('login') }}">Sign In</a></div>
</div>
</form>
</div>
<div class="login-img"><img src="{{ asset('assets/img/login.jpg') }}" alt="Register"></div>
</div>
</div>
</div>
</body></html>
