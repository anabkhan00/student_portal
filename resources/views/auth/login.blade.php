<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Sign Up - Portal</title>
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
        }

        .google-btn {
            background: #db4437;
            color: white;
            border: none;
        }

        .facebook-btn {
            background: #1877f2;
            color: white;
            border: none;
        }

        .google-btn:hover {
            background: #c33d2f;
        }

        .facebook-btn:hover {
            background: #145dbf;
        }

        .social-btn i {
            font-size: 18px;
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

        .tab-buttons {
            display: flex;
            justify-content: space-between;
            background: #e9efff;
            border-radius: 30px;
            padding: 5px;
            margin-bottom: 25px;
        }

        .tab-btn {
            flex: 1;
            text-align: center;
            border: none;
            background: transparent;
            font-weight: 600;
            padding: 10px 0;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
            color: #4e73df;
        }

        .tab-btn.active {
            background: #4e73df;
            color: #fff;
            box-shadow: 0 2px 6px rgba(78, 115, 223, 0.4);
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

        .hidden {
            display: none;
        }

        .role-option {
            border: 2px solid #e9efff;
            border-radius: 15px;
            padding: 20px 10px;
            transition: 0.3s;
            cursor: pointer;
        }

        .role-option:hover {
            background: #f4f6ff;
            transform: translateY(-3px);
            border-color: #4e73df;
        }

        .role-option i {
            font-size: 40px;
            margin-bottom: 10px;
            color: #4e73df;
        }

        .role-option h6 {
            font-weight: 600;
            color: #4e73df;
        }
    </style>
</head>

<body>

    <div class="auth-card">
        <div class="auth-header text-center">
            <h2>Welcome</h2>
            <p>Login or Create an Account</p>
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

        <!-- Tabs -->
        <div class="tab-buttons">
            <button class="tab-btn active" id="login-tab">Login</button>
            <button class="tab-btn" id="signup-tab" data-bs-toggle="modal" data-bs-target="#roleModal">Sign Up</button>
        </div>

        <!-- Login Form -->
        <form id="login-form" method="POST" action="{{ route('login.submit') }}">
            @csrf
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            <button type="submit" class="btn-auth">LOGIN</button>
            <div class="text-center mt-2">
                <div class="row">
                    <div class="col-md-12"> <a href="{{ route('google.login') }}" style="border-radius: 20px !important; padding: 10px" class="btn btn-danger w-100 mt-3">
  <i class="bi bi-google me-2"></i> Continue with Google
</a>
</div>
                 
                </div>
            </div>
        </form>

        <!-- Signup Form (Dynamic Role) -->
        <form id="signup-form" class="hidden" method="POST" action="{{ route('register.submit') }}">
            @csrf
            <h5 id="signup-title" class="text-center mb-3 text-primary"></h5>
            <input type="hidden" name="role" id="signup-role">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn-auth" id="signup-btn">Sign Up</button>
            <div class="text-center mt-2">
                <div class="row">
                    <div class="col-md-12"> <button id="google-login-btn" style="border-radius: 20px !important; padding: 10px" class="btn btn-danger w-100 mt-3">
  <i class="bi bi-google me-2"></i> Continue with Google
</button>
</div>
               
                </div>
            </div>
        </form>
    </div>

    <!-- Role Selection Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-4 text-center">
                <h5 class="mb-3 fw-bold text-primary">Select Your Role</h5>
                <p class="mb-4 text-muted">Please choose your role to continue registration</p>
                <div class="row">
                    <div class="col-4">
                        <div class="role-option role-btn" data-role="student">
                            <i class="bi bi-mortarboard"></i>
                            <h6>Student</h6>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="role-option role-btn" data-role="teacher">
                            <i class="bi bi-person-workspace"></i>
                            <h6>Teacher</h6>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="role-option role-btn" data-role="admin">
                            <i class="bi bi-shield-lock"></i>
                            <h6>Admin</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const loginTab = document.getElementById('login-tab');
        const signupTab = document.getElementById('signup-tab');
        const loginForm = document.getElementById('login-form');
        const signupForm = document.getElementById('signup-form');
        const signupTitle = document.getElementById('signup-title');
        const signupRole = document.getElementById('signup-role');
        const signupBtn = document.getElementById('signup-btn');

        // Switch to Login Form
        loginTab.addEventListener('click', () => {
            loginTab.classList.add('active');
            signupTab.classList.remove('active');
            loginForm.classList.remove('hidden');
            signupForm.classList.add('hidden');
        });

        // Handle Role Selection from Modal
        document.querySelectorAll('.role-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const role = this.getAttribute('data-role');
                signupRole.value = role;
                signupTitle.textContent = `${role.charAt(0).toUpperCase() + role.slice(1)} Registration`;
                signupBtn.textContent = `Sign Up as ${role.charAt(0).toUpperCase() + role.slice(1)}`;

                signupForm.classList.remove('hidden');
                loginForm.classList.add('hidden');
                signupTab.classList.add('active');
                loginTab.classList.remove('active');

                const modal = bootstrap.Modal.getInstance(document.getElementById('roleModal'));
                modal.hide();
            });
        });
    </script>
<script>
document.querySelectorAll('.role-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        const role = this.getAttribute('data-role');
        localStorage.setItem('selected_role', role); // save selected role
        var roleModal = bootstrap.Modal.getInstance(document.getElementById('roleModal'));
        roleModal.hide();
    });
});
document.getElementById('google-login-btn').addEventListener('click', () => {
    const role = localStorage.getItem('selected_role'); // get role from localStorage
    if(!role){
        alert('Please select your role first.');
        var roleModal = new bootstrap.Modal(document.getElementById('roleModal'));
        roleModal.show();
        return;
    }
    // Redirect to Google login with role as query param
    window.location.href = `/auth/google?role=${role}`;
});
</script>

</body>

</html>
