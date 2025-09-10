@extends('layouts.app')

@section('title', 'Login & Register - EventSphere')

@section('content')
<!-- Login/Register Section -->
<section class="auth-section py-5 mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="auth-container">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs nav-fill mb-4" id="authTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="authTabsContent">
                        <!-- Login Tab -->
                        <div class="tab-pane fade show active" id="login" role="tabpanel">
                            <div class="card auth-card">
                                <div class="card-body p-5">
                                    <div class="text-center mb-4">
                                        <h2 class="fw-bold">Welcome Back!</h2>
                                        <p class="text-muted">Sign in to your EventSphere account</p>
                                    </div>

                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="mb-4">
                                            <label for="email" class="form-label">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="password" class="form-label">Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                                <label class="form-check-label" for="remember">
                                                    Remember me
                                                </label>
                                            </div>
                                        </div>

                                        <div class="d-grid mb-4">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                            </button>
                                        </div>

                                        <div class="text-center">
                                            @if (Route::has('password.request'))
                                                <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot your password?</a>
                                            @endif
                                        </div>
                                    </form>

                                    <!-- Demo Accounts -->
                                    <div class="demo-accounts mt-4 p-3 bg-light rounded">
                                        <h6 class="mb-3">Demo Accounts:</h6>
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <button class="btn btn-outline-primary btn-sm w-100" onclick="fillDemoLogin('student@demo.com', 'password')">
                                                    <i class="fas fa-user me-1"></i>Student
                                                </button>
                                            </div>
                                            <div class="col-md-4">
                                                <button class="btn btn-outline-success btn-sm w-100" onclick="fillDemoLogin('organizer@demo.com', 'password')">
                                                    <i class="fas fa-user-tie me-1"></i>Organizer
                                                </button>
                                            </div>
                                            <div class="col-md-4">
                                                <button class="btn btn-outline-danger btn-sm w-100" onclick="fillDemoLogin('admin@demo.com', 'password')">
                                                    <i class="fas fa-user-shield me-1"></i>Admin
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Register Tab -->
                        <div class="tab-pane fade" id="register" role="tabpanel">
                            <div class="card auth-card">
                                <div class="card-body p-5">
                                    <div class="text-center mb-4">
                                        <h2 class="fw-bold">Join EventSphere!</h2>
                                        <p class="text-muted">Create your account to start participating in events</p>
                                    </div>

                                    <form method="POST" action="{{ route('register') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <label for="first_name" class="form-label">First Name *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                                                    @error('first_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <label for="last_name" class="form-label">Last Name *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                                                    @error('last_name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="register_email" class="form-label">Email Address *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="register_email" name="email" value="{{ old('email') }}" required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="department" class="form-label">Department *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-building"></i></span>
                                                <select class="form-select @error('department') is-invalid @enderror" id="department" name="department" required>
                                                    <option value="">Select Department</option>
                                                    <option value="Computer Science" {{ old('department') == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                                    <option value="Information Technology" {{ old('department') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                                    <option value="Electronics & Communication" {{ old('department') == 'Electronics & Communication' ? 'selected' : '' }}>Electronics & Communication</option>
                                                    <option value="Mechanical Engineering" {{ old('department') == 'Mechanical Engineering' ? 'selected' : '' }}>Mechanical Engineering</option>
                                                    <option value="Civil Engineering" {{ old('department') == 'Civil Engineering' ? 'selected' : '' }}>Civil Engineering</option>
                                                    <option value="Business Administration" {{ old('department') == 'Business Administration' ? 'selected' : '' }}>Business Administration</option>
                                                    <option value="Other" {{ old('department') == 'Other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                                @error('department')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="enrollment_no" class="form-label">Enrollment/Employee Number *</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                <input type="text" class="form-control @error('enrollment_no') is-invalid @enderror" id="enrollment_no" name="enrollment_no" value="{{ old('enrollment_no') }}" required>
                                                @error('enrollment_no')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <label for="register_password" class="form-label">Password *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="register_password" name="password" required>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('register_password')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-text">Password must be at least 8 characters long.</div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <label for="password_confirmation" class="form-label">Confirm Password *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                                                <label class="form-check-label" for="agree_terms">
                                                    I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="d-grid mb-4">
                                            <button type="submit" class="btn btn-success btn-lg">
                                                <i class="fas fa-user-plus me-2"></i>Create Account
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const button = input.nextElementSibling;
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    function fillDemoLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
        
        // Switch to login tab
        const loginTab = document.getElementById('login-tab');
        const loginTabPane = document.getElementById('login');
        const registerTab = document.getElementById('register-tab');
        const registerTabPane = document.getElementById('register');
        
        loginTab.classList.add('active');
        loginTabPane.classList.add('show', 'active');
        registerTab.classList.remove('active');
        registerTabPane.classList.remove('show', 'active');
    }
</script>
@endpush
