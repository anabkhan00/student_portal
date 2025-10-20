<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .auth-card {
      max-width: 420px;
      width: 100%;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
      padding: 35px 30px;
    }

    .auth-header h2 {
      font-weight: 700;
      color: #4e73df;
    }

    .form-control {
      border-radius: 12px;
      border: 1px solid #d1d3e2;
      padding: 12px;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .form-control:focus {
      border-color: #4e73df;
      box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

    .btn-auth {
      width: 100%;
      background: #4e73df;
      color: #fff;
      font-weight: bold;
      padding: 12px;
      border-radius: 25px;
      border: none;
      transition: 0.3s;
    }

    .btn-auth:hover {
      background: #2e59d9;
    }

    .social-btn {
      width: 100%;
      border-radius: 25px;
      padding: 10px;
      font-weight: 600;
      margin-top: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: 0.3s;
      background: #db4437;
      color: white;
      border: none;
    }

    .social-btn:hover {
      background: #c33d2f;
    }

    .social-btn i {
      font-size: 18px;
    }

    .forgot {
      text-align: right;
      font-size: 14px;
    }

    .forgot a {
      color: #4e73df;
      text-decoration: none;
      transition: 0.3s;
    }

    .forgot a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="auth-card">
    <div class="auth-header text-center">
      <h2>Welcome Back</h2>
      <p>Login to your account</p>
    </div>

    @if (session('error'))
      <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif
    @if (session('success'))
      <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

 <form method="POST" action="{{ route('superadmin.login.submit') }}">

      @csrf
      <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required>

      <div class="forgot mb-3">
        <a href="#">Forgot password?</a>
      </div>

      <button type="submit" class="btn-auth">LOGIN</button>

 
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
