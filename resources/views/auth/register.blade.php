<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration Hotel Roomigo App</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
  <style>
    body.register-page {
        background-image: url("{{ asset('images/tipekamar/bg2.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        font-family: 'Source Sans Pro', sans-serif;
    }

    .register-box .card {
        background: rgba(0, 0, 0, 0.6);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        border: none;
        color: #fff;
    }

    .register-box .card-header {
        background: rgba(0, 123, 255, 0.1);
        border-bottom: none;
        border-radius: 15px 15px 0 0;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        text-align: center;
    }

.register-box .register-card-body {
    background: rgba(0, 0, 0, 0.4); /* شفاف لكن داكن قليلاً */
    border-radius: 0 0 15px 15px; /* بنفس نصف قطر الكارد السفلي */
    padding: 2rem;
    color: #fff;
}


    .register-box .form-control {
        border-radius: 10px;
        padding: 10px 15px;
        background-color: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
    }

    .register-box .form-control::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .register-box .btn-primary {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .register-box .btn-primary:hover {
        background-color: #0056b3;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }

    .register-box a {
        color: #00d1ff;
        transition: color 0.3s;
    }

    .register-box a:hover {
        color: #00a3cc;
        text-decoration: none;
    }

    .login-box-msg {
        color: #fff;
        font-weight: 500;
    }

    .invalid-feedback {
        color: #ffcccc;
    }

    /* أيقونات Inputs */
    .input-group-text {
        background-color: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        border-radius: 0 10px 10px 0;
    }

    /* Checkbox terms */
    .icheck-primary input[type="checkbox"]:checked + label::before {
        background-color: #007bff;
        border-color: #007bff;
    }

    .icheck-primary input[type="checkbox"] + label {
        color: #fff;
    }
</style>

</head>
<body class="hold-transition register-page">
<div class="register-box">

    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <div class="register-logo">
              <a class="h1">Hotel<span style="color: blue"> Roomigo</span></a>
            </div>
        </div>

    <div class="card-body register-card-body">
      <p class="login-box-msg">Register a new membership</p>

      <form action="{{ route('register') }}" method="post">
        @csrf
        <div class="input-group mb-3">
          <input type="text" placeholder="Name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>


          <div class="input-group-append">
              <div class="input-group-text">
                  <span class="fas fa-user"></span>
                </div>
            </div>
            @error('name')
              <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
              </span>
            @enderror
        </div>

        <div class="input-group mb-3">
          <input type="email" placeholder="Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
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
            <input type="text" placeholder="Phone Number" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required autocomplete="phone" autofocus>


            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-phone"></span>
                </div>
            </div>
            @error('phone')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

          @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
          @enderror

          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Retype password" name="password_confirmation" required autocomplete="new-password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <p>Already have an account?<a href="{{ route('login') }}" class="text-center"><b> Login</b></a></p>

        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="agreeTerms" name="terms" required value="agree">
              <label for="agreeTerms">
               I agree to the <a href="#">terms</a>
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Register</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->
<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('adminlte') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="{{ asset('adminlte') }}/dist/js/adminlte.min.js"></script>
</body>
</html>
