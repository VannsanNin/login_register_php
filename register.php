<?php
session_start([
        'cookie_httponly' => true,
        'cookie_secure' => true,
        'cookie_samesite' => 'Strict'
]);
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        // Email already exists
        $_SESSION['message'] = "This email is already registered!";
        header('location: register.php');
        exit;
    }
    $check->close();

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if($stmt->execute()){
        $_SESSION['message'] = "Registered successfully!";
        header('location: login.php');
        exit;
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
        header('location: register.php');
        exit;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #1f2937;
            font-weight: 600;
            font-size: 1.875rem;
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .alert-error {
            color: #ef4444;
            background-color: #fee2e2;
            border: 1px solid #fecaca;
        }

        .alert-success {
            color: #10b981;
            background-color: #d1fae5;
            border: 1px solid #a7f3d0;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .input-group {
            position: relative;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        button[type="submit"]:hover {
            transform: translateY(-1px);
        }

        button[type="submit"]:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .login-link {
            text-align: center;
            margin-top: 1rem;
            color: #6b7280;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="register-container">
    <h2>Register</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-error">
            <?php
            echo htmlspecialchars($_SESSION['message']);
            unset($_SESSION['message']);
            ?>
        </div>
    <?php endif; ?>

    <form method="post" id="registerForm">
        <div class="input-group">
            <input type="text" name="name" id="name" placeholder="Name" required>
            <div class="error-message" id="nameError">Name must be at least 2 characters long.</div>
        </div>
        <div class="input-group">
            <input type="email" name="email" id="email" placeholder="Email" required>
            <div class="error-message" id="emailError">Please enter a valid email address.</div>
        </div>
        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <div class="error-message" id="passwordError">Password must be at least 8 characters long.</div>
        </div>
        <button type="submit" id="submitBtn">Register</button>
    </form>
    <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
</div>

<script>
    const form = document.getElementById('registerForm');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('submitBtn');

    function showError(inputId, errorId, message) {
        const errorEl = document.getElementById(errorId);
        errorEl.textContent = message;
        errorEl.classList.add('show');
        document.getElementById(inputId).style.borderColor = '#ef4444';
    }

    function hideError(inputId, errorId) {
        const errorEl = document.getElementById(errorId);
        errorEl.classList.remove('show');
        document.getElementById(inputId).style.borderColor = '';
    }

    function validateName() {
        const value = nameInput.value.trim();
        if (value.length < 2) {
            showError('name', 'nameError', 'Name must be at least 2 characters long.');
            return false;
        }
        hideError('name', 'nameError');
        return true;
    }

    function validateEmail() {
        const value = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showError('email', 'emailError', 'Please enter a valid email address.');
            return false;
        }
        hideError('email', 'emailError');
        return true;
    }

    function validatePassword() {
        const value = passwordInput.value;
        if (value.length < 8) {
            showError('password', 'passwordError', 'Password must be at least 8 characters long.');
            return false;
        }
        hideError('password', 'passwordError');
        return true;
    }

    // Real-time validation on input
    nameInput.addEventListener('input', validateName);
    emailInput.addEventListener('input', validateEmail);
    passwordInput.addEventListener('input', validatePassword);

    // Form submit validation
    form.addEventListener('submit', function(e) {
        const isNameValid = validateName();
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();

        if (!isNameValid || !isEmailValid || !isPasswordValid) {
            e.preventDefault();
            submitBtn.disabled = true;
            setTimeout(() => { submitBtn.disabled = false; }, 1000);
        }
    });

    // Initial validation on load
    validateName();
    validateEmail();
    validatePassword();
</script>
</body>
</html>