<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - HOBI</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --hobi-blue: #1E40AF;
            --hobi-red: #DC2626;
            --hobi-gold: #D97706;
        }
        
        body {
            background: linear-gradient(135deg, #1E40AF 0%, #1e3a8a 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        
        .login-header {
            background: var(--hobi-blue);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .login-header h3 {
            margin: 0;
            font-weight: 700;
        }
        
        .login-header p {
            margin: 5px 0 0;
            opacity: 0.9;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--hobi-blue);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .btn-login {
            background: var(--hobi-blue);
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
        }
        
        .logo-icon {
            font-size: 48px;
            color: var(--hobi-gold);
            margin-bottom: 15px;
        }

        .robot-box {
            background: #f9fafb;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .robot-box:hover {
            border-color: #9ca3af;
        }

        .robot-box.verified {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .robot-check-btn {
            width: 26px;
            height: 26px;
            border: 2px solid #9ca3af;
            border-radius: 4px;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            transition: all 0.2s;
        }

        .robot-box.verified .robot-check-btn {
            border-color: #16a34a;
            background: #16a34a;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-icon">
                    <i class="fas fa-drum"></i>
                </div>
                <h3>HOBI Admin</h3>
                <p>Himpunan Orkes Barisan Indonesia</p>
            </div>
            
            <div class="login-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-envelope text-muted"></i>
                            </span>
                            <input type="email" 
                                   class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus
                                   placeholder="admin@hobi.or.id">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-lock text-muted"></i>
                            </span>
                            <input type="password" 
                                   class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required
                                   placeholder="••••••••">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    <div class="mb-4">
                        <input type="hidden" name="captcha_token" value="{{ $captchaToken ?? session('login_captcha_token') }}">
                        <input type="checkbox" class="d-none" id="not_robot" name="not_robot" value="1">
                        <div class="robot-box @error('not_robot') border-danger @enderror" id="robotBox" role="checkbox" aria-checked="false" tabindex="0">
                            <div class="d-flex align-items-center">
                                <span class="robot-check-btn" id="robotCheckBtn">
                                    <i class="fas fa-check d-none" id="robotCheckIcon"></i>
                                    <span class="spinner-border spinner-border-sm text-primary d-none" id="robotSpinner" role="status"></span>
                                </span>
                                <span class="fw-medium text-dark" id="robotLabel">I'm not a robot</span>
                            </div>
                            <div class="text-end lh-1">
                                <i class="fas fa-shield-alt text-primary fs-5"></i>
                                <div class="text-muted" style="font-size: 10px;">reCAPTCHA</div>
                            </div>
                        </div>
                        <div class="invalid-feedback d-block d-none" id="robotClientError">
                            Silakan centang verifikasi "I'm not a robot" terlebih dahulu.
                        </div>
                        @error('not_robot')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-login mb-3">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Gunakan kredensial admin yang diberikan
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
        
        // Auto-focus email field
        document.getElementById('email').focus();

        // "I'm not a robot" checkbox interaction
        const robotBox = document.getElementById('robotBox');
        const notRobotInput = document.getElementById('not_robot');
        const robotCheckIcon = document.getElementById('robotCheckIcon');
        const robotSpinner = document.getElementById('robotSpinner');
        const robotClientError = document.getElementById('robotClientError');
        const loginForm = robotBox.closest('form');

        function verifyRobotBox() {
            if (notRobotInput.checked || !robotSpinner.classList.contains('d-none')) {
                return;
            }
            robotClientError.classList.add('d-none');
            robotBox.classList.remove('border-danger');
            robotSpinner.classList.remove('d-none');

            setTimeout(function () {
                robotSpinner.classList.add('d-none');
                robotCheckIcon.classList.remove('d-none');
                robotBox.classList.add('verified');
                robotBox.setAttribute('aria-checked', 'true');
                notRobotInput.checked = true;
            }, 350);
        }

        robotBox.addEventListener('click', verifyRobotBox);
        robotBox.addEventListener('keydown', function (e) {
            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                verifyRobotBox();
            }
        });

        loginForm.addEventListener('submit', function (e) {
            if (!notRobotInput.checked) {
                e.preventDefault();
                robotBox.classList.add('border-danger');
                robotClientError.classList.remove('d-none');
            }
        });
    </script>
</body>
</html>