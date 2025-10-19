<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/User.php';

// Redirect if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Enhanced Validation
    if (empty($username) || empty($email) || empty($password) || empty($first_name) || empty($last_name)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif (strlen($username) < 3) {
        $error_message = 'Username must be at least 3 characters long.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error_message = 'Username can only contain letters, numbers, and underscores.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
        $error_message = 'Password must contain at least one uppercase letter, one lowercase letter, and one number.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif (strlen($first_name) < 2 || strlen($last_name) < 2) {
        $error_message = 'First name and last name must be at least 2 characters long.';
    } elseif (!preg_match('/^[a-zA-Z\s]+$/', $first_name) || !preg_match('/^[a-zA-Z\s]+$/', $last_name)) {
        $error_message = 'Names can only contain letters and spaces.';
    } elseif (!empty($phone) && !preg_match('/^[\+]?[0-9\s\-\(\)]{10,}$/', $phone)) {
        $error_message = 'Please enter a valid phone number.';
    } else {
        $user = new User();
        
        // Check if email already exists
        if ($user->emailExists($email)) {
            $error_message = 'Email address is already registered.';
        } elseif ($user->usernameExists($username)) {
            $error_message = 'Username is already taken.';
        } else {
            // Set user properties
            $user->username = $username;
            $user->email = $email;
            $user->password = $password;
            $user->first_name = $first_name;
            $user->last_name = $last_name;
            $user->phone = $phone;
            $user->address = $address;

            if ($user->create()) {
                $success_message = 'Registration successful! You can now login.';
                // Clear form data
                $_POST = array();
            } else {
                $error_message = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sports Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .register-form {
            padding: 2rem;
        }
        .btn-register {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .input-group-text {
            background: transparent;
            border: 2px solid #e9ecef;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="register-container">
                    <div class="register-header">
                        <h2><i class="fas fa-user-plus me-2"></i>Create Account</h2>
                        <p class="mb-0">Join Sports Store today</p>
                    </div>
                    <div class="register-form">
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success_message): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="registerForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" 
                                               required>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" 
                                               required>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-at"></i>
                                    </span>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                           required>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                           required>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword1" onclick="togglePassword('password', 'togglePassword1')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">Confirm Password *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword2" onclick="togglePassword('confirm_password', 'togglePassword2')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-phone"></i>
                                    </span>
                                    <input type="tel" class="form-control" id="phone" name="phone" 
                                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-4">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </span>
                                    <textarea class="form-control" id="address" name="address" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-register btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">Already have an account? 
                                <a href="login.php" class="text-decoration-none fw-bold">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login here
                                </a>
                            </p>
                            <a href="index.php" class="text-decoration-none">
                                <i class="fas fa-home me-1"></i>Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle functionality
        function togglePassword(fieldId, buttonId) {
            const passwordField = document.getElementById(fieldId);
            const toggleIcon = document.getElementById(buttonId).querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Clear previous errors
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
            
            // First Name validation
            const firstName = document.getElementById('first_name').value.trim();
            if (!firstName) {
                document.getElementById('first_name').classList.add('is-invalid');
                document.getElementById('first_name').nextElementSibling.textContent = 'First name is required.';
                isValid = false;
            } else if (firstName.length < 2) {
                document.getElementById('first_name').classList.add('is-invalid');
                document.getElementById('first_name').nextElementSibling.textContent = 'First name must be at least 2 characters long.';
                isValid = false;
            } else if (!/^[a-zA-Z\s]+$/.test(firstName)) {
                document.getElementById('first_name').classList.add('is-invalid');
                document.getElementById('first_name').nextElementSibling.textContent = 'First name can only contain letters and spaces.';
                isValid = false;
            }
            
            // Last Name validation
            const lastName = document.getElementById('last_name').value.trim();
            if (!lastName) {
                document.getElementById('last_name').classList.add('is-invalid');
                document.getElementById('last_name').nextElementSibling.textContent = 'Last name is required.';
                isValid = false;
            } else if (lastName.length < 2) {
                document.getElementById('last_name').classList.add('is-invalid');
                document.getElementById('last_name').nextElementSibling.textContent = 'Last name must be at least 2 characters long.';
                isValid = false;
            } else if (!/^[a-zA-Z\s]+$/.test(lastName)) {
                document.getElementById('last_name').classList.add('is-invalid');
                document.getElementById('last_name').nextElementSibling.textContent = 'Last name can only contain letters and spaces.';
                isValid = false;
            }
            
            // Username validation
            const username = document.getElementById('username').value.trim();
            if (!username) {
                document.getElementById('username').classList.add('is-invalid');
                document.getElementById('username').nextElementSibling.textContent = 'Username is required.';
                isValid = false;
            } else if (username.length < 3) {
                document.getElementById('username').classList.add('is-invalid');
                document.getElementById('username').nextElementSibling.textContent = 'Username must be at least 3 characters long.';
                isValid = false;
            } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                document.getElementById('username').classList.add('is-invalid');
                document.getElementById('username').nextElementSibling.textContent = 'Username can only contain letters, numbers, and underscores.';
                isValid = false;
            }
            
            // Email validation
            const email = document.getElementById('email').value.trim();
            if (!email) {
                document.getElementById('email').classList.add('is-invalid');
                document.getElementById('email').nextElementSibling.textContent = 'Email is required.';
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                document.getElementById('email').classList.add('is-invalid');
                document.getElementById('email').nextElementSibling.textContent = 'Please enter a valid email address.';
                isValid = false;
            }
            
            // Password validation
            const password = document.getElementById('password').value;
            if (!password) {
                document.getElementById('password').classList.add('is-invalid');
                document.getElementById('password').nextElementSibling.textContent = 'Password is required.';
                isValid = false;
            } else if (password.length < 6) {
                document.getElementById('password').classList.add('is-invalid');
                document.getElementById('password').nextElementSibling.textContent = 'Password must be at least 6 characters long.';
                isValid = false;
            } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(password)) {
                document.getElementById('password').classList.add('is-invalid');
                document.getElementById('password').nextElementSibling.textContent = 'Password must contain at least one uppercase letter, one lowercase letter, and one number.';
                isValid = false;
            }
            
            // Confirm Password validation
            const confirmPassword = document.getElementById('confirm_password').value;
            if (!confirmPassword) {
                document.getElementById('confirm_password').classList.add('is-invalid');
                document.getElementById('confirm_password').nextElementSibling.textContent = 'Please confirm your password.';
                isValid = false;
            } else if (password !== confirmPassword) {
                document.getElementById('confirm_password').classList.add('is-invalid');
                document.getElementById('confirm_password').nextElementSibling.textContent = 'Passwords do not match.';
                isValid = false;
            }
            
            // Phone validation (optional)
            const phone = document.getElementById('phone').value.trim();
            if (phone && !/^[\+]?[0-9\s\-\(\)]{10,}$/.test(phone)) {
                document.getElementById('phone').classList.add('is-invalid');
                document.getElementById('phone').nextElementSibling.textContent = 'Please enter a valid phone number.';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Real-time validation
        document.getElementById('first_name').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && (value.length < 2 || !/^[a-zA-Z\s]+$/.test(value))) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = value.length < 2 ? 'First name must be at least 2 characters long.' : 'First name can only contain letters and spaces.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });

        document.getElementById('last_name').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && (value.length < 2 || !/^[a-zA-Z\s]+$/.test(value))) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = value.length < 2 ? 'Last name must be at least 2 characters long.' : 'Last name can only contain letters and spaces.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });

        document.getElementById('username').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && (value.length < 3 || !/^[a-zA-Z0-9_]+$/.test(value))) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = value.length < 3 ? 'Username must be at least 3 characters long.' : 'Username can only contain letters, numbers, and underscores.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });

        document.getElementById('email').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = 'Please enter a valid email address.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });

        document.getElementById('password').addEventListener('blur', function() {
            const value = this.value;
            if (value && (value.length < 6 || !/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(value))) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = value.length < 6 ? 'Password must be at least 6 characters long.' : 'Password must contain at least one uppercase letter, one lowercase letter, and one number.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });

        document.getElementById('confirm_password').addEventListener('blur', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            if (confirmPassword && password !== confirmPassword) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = 'Passwords do not match.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });

        document.getElementById('phone').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !/^[\+]?[0-9\s\-\(\)]{10,}$/.test(value)) {
                this.classList.add('is-invalid');
                this.nextElementSibling.textContent = 'Please enter a valid phone number.';
            } else {
                this.classList.remove('is-invalid');
                this.nextElementSibling.textContent = '';
            }
        });
    </script>
</body>
</html>
