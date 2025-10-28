<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
<style>
    body {
        background-image: url("{{ asset('images/tipekamar/bg2.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        font-family: 'Source Sans Pro', sans-serif;
    }

    .login-box .card {
        background: rgba(0, 0, 0, 0.6);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5); /* ظل أسود */
        border: none;
        color: #fff; /* جميع النصوص باللون الأبيض */
    }

    .login-box .card-header {
        background: rgba(0, 123, 255, 0.1);
        border-bottom: none;
        border-radius: 15px 15px 0 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff; /* عنوان الكارد باللون الأبيض */
    }

    .login-box .card-body {
        padding: 2rem;
        color: #fff; /* نصوص الجسم باللون الأبيض */
    }

    .login-box .form-control {
        border-radius: 10px;
        padding: 10px 15px;
        background-color: rgba(255,255,255,0.1); /* خلفية فاتحة قليلاً للحقل */
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff; /* النص داخل الحقول أبيض */
    }

    .login-box .form-control::placeholder {
        color: rgba(255,255,255,0.7); /* Placeholder أبيض خفيف */
    }

    .login-box .btn-primary {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .login-box .btn-primary:hover {
        background-color: #0056b3;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5); 
    }

    .login-box a {
        color: #00d1ff;
        transition: color 0.3s;
    }

    .login-box a:hover {
        color: #00a3cc;
        text-decoration: none;
    }

    .login-box-msg {
        color: #fff;
        font-weight: 500;
    }

    .invalid-feedback {
        color: #ffcccc; /* رسائل الخطأ باللون الأحمر الفاتح */
    }
</style>




</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a class="h1">Hotel<span style="color: blue">Roomigo</span></a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in to start your session</p>

      <form action="{{ route('login') }}" method="post">
        @csrf
        <div class="input-group mb-3">
          <input type="email" placeholder="Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>


          <div class="input-group-append">
              <div class="input-group-text">
                  <span class="fas fa-envelope"></span>
                </div>
            </div>
            @error('email')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
            @enderror
        </div>

        <div class="input-group mb-3">
          <input type="password"  placeholder="Password" class="form-control" @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">


          <div class="input-group-append">
              <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                </div>
            </div>
            @error('password')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
            @enderror
        </div>

        <p class="mb-0">
            Dont have an account?<a href="{{ route('register') }}" class="text-center"><b> Register</b></a>
        </p>

        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                <label class="form-check-label" for="remember">
                    {{ __('Remember Me') }}
                </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
</body>
</html>
