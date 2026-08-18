<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD authentication page">
  <title>Register</title>

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>
  <main class="auth-page">
<section class="auth-card">
   
      <form class="novalidate" action="{{ route('processRegistration') }}" method="post">
         @csrf
        <div class="mb-4">
          <h1 class="h3 mb-1">Register</h1>
        </div>
        <div class="mb-3"><label class="form-label" for="registerName">Full name</label>
            <input class="form-control @error('name') is-invalid @enderror" id="registerName" name="name" value="{{ old('name') }}" type="text">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3"><label class="form-label" for="registerEmail">Email address</label>
            <input class="form-control @error('email') is-invalid @enderror" id="registerEmail" type="email" name="email" value="{{ old('email') }}">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3"><label class="form-label" for="registerPassword">Password</label>
            <input class="form-control @error('password') is-invalid @enderror" id="registerPassword" type="password"  name="password" value="{{ old('password') }}">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

       <div class="mb-3"><label class="form-label" for="registerPassword">Confirm Password</label>
            <input class="form-control @error('confirm_password') is-invalid @enderror" id="registerPassword" type="password"  name="confirm_password" value="{{ old('confirm_password') }}">
           @error('confirm_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>


        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="terms" required><label class="form-check-label" for="terms">I agree to the terms</label><div class="invalid-feedback">You must agree before continuing.</div></div>
        <button type="submit" class="btn btn-primary">
        Register
        </button>
      </form>
      
      <div class="auth-footer">Already have an account? <a href="login.html">Sign in</a></div>
    </section>
</main>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>