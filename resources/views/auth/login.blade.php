@extends('layouts.app')

@section('content')
<style>
    body { background: #f4f7fa; }
    .login-container { min-height: 100vh; display: flex; align-items: stretch; }
    .login-left {
        flex: 1;
        background: linear-gradient(rgba(20, 108, 67, 0.8), rgba(10, 61, 37, 0.9)), url('https://images.unsplash.com/photo-1500382017468-9049fee74a62?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
        background-size: cover; background-position: center;
        display: flex; flex-direction: column; justify-content: center; padding: 60px; color: white;
    }
    .login-right { width: 450px; background: white; display: flex; flex-direction: column; justify-content: center; padding: 60px; box-shadow: -10px 0 30px rgba(0,0,0,0.05); }
    
    /* Role Selector */
    .role-selector { display: flex; gap: 15px; margin-bottom: 30px; }
    .role-card {
        flex: 1;
        border: 2px solid #eee;
        border-radius: 15px;
        padding: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f9f9f9;
        position: relative;
        overflow: hidden;
    }
    .role-card i { font-size: 1.5rem; margin-bottom: 8px; display: block; color: #666; transition: color 0.3s; }
    .role-card span { font-weight: 600; font-size: 0.9rem; color: #555; }
    
    .role-card.active {
        border-color: #198754;
        background: #e1f5ea;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.15);
    }
    .role-card.active i { color: #198754; }
    .role-card.active span { color: #146c43; }
    
    .role-card.active::after {
        content: '\f058';
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        top: 8px;
        right: 8px;
        color: #198754;
        font-size: 0.8rem;
    }

    .form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #eee; background: #fdfdfd; }
    .form-control:focus { box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1); border-color: #198754; }
    .btn-login {
        background: linear-gradient(45deg, #198754, #146c43);
        border: none; padding: 14px; border-radius: 12px; font-weight: 700;
        letter-spacing: 0.5px; transition: all 0.3s;
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(25, 135, 84, 0.3); }
    
    .input-group-text { border-radius: 12px 0 0 12px; background: #f9f9f9; border-color: #eee; }
    .form-control { border-radius: 0 12px 12px 0; }

    @media (max-width: 992px) { .login-left { display: none; } .login-right { width: 100%; padding: 40px; } }
</style>

<div class="login-container">
    <div class="login-left" data-aos="fade-right">
        <h1 class="display-4 fw-bold mb-4">FarmTech <span class="text-success">MIS</span></h1>
        <h2 class="mb-4">Role-Based Secure Access</h2>
        <p class="lead opacity-75">Computerization of Farmer Data and Beneficiary Scheme Tracking. High-security access for specialized agricultural management.</p>
        <div class="mt-5">
            <div class="d-flex align-items-center mb-3"><i class="fas fa-shield-alt me-3 fs-4 text-success"></i><span>Encrypted Authentication</span></div>
            <div class="d-flex align-items-center mb-3"><i class="fas fa-user-tag me-3 fs-4 text-success"></i><span>Role-First Navigation</span></div>
            <div class="d-flex align-items-center"><i class="fas fa-check-double me-3 fs-4 text-success"></i><span>Validated Access Control</span></div>
        </div>
    </div>
    
    <div class="login-right" data-aos="fade-left">
        <div class="mb-5 text-center d-lg-none"><h2 class="fw-bold text-success">FarmTech MIS</h2></div>
        
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1">System Login</h3>
            <p class="text-muted small">Please select your role and enter credentials</p>
        </div>

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            <!-- Role Selection -->
            <label class="form-label small fw-bold text-muted mb-2">Login As:</label>
            <div class="role-selector">
                <div class="role-card active" onclick="selectRole('admin', this)">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin</span>
                </div>
                <div class="role-card" onclick="selectRole('staff', this)">
                    <i class="fas fa-user-tie"></i>
                    <span>Staff</span>
                </div>
            </div>
            <input type="hidden" name="role" id="selectedRole" value="admin">

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="far fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="name@farmtech.com" value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordField" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    <span class="input-group-text border-start-0 bg-transparent cursor-pointer" onclick="togglePassword()">
                        <i class="far fa-eye text-muted" id="toggleIcon"></i>
                    </span>
                </div>
                @error('password')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                </div>
                <a href="#" class="small text-success text-decoration-none fw-bold">Reset Password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 text-white mb-4 shadow-sm" id="submitBtn">
                <span id="btnText">SIGN IN TO DASHBOARD</span>
                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
            </button>
            
            <div class="text-center mt-auto pt-4">
                <p class="small text-muted mb-0">&copy; 2026 FarmTech MIS. Protected System.</p>
            </div>
        </form>
    </div>
</div>

<script>
    function selectRole(role, element) {
        document.getElementById('selectedRole').value = role;
        document.querySelectorAll('.role-card').forEach(card => card.classList.remove('active'));
        element.classList.add('active');
    }

    function togglePassword() {
        const field = document.getElementById('passwordField');
        const icon = document.getElementById('toggleIcon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function() {
        document.getElementById('btnText').classList.add('d-none');
        document.getElementById('btnSpinner').classList.remove('d-none');
        document.getElementById('submitBtn').disabled = true;
    });
</script>
@endsection
