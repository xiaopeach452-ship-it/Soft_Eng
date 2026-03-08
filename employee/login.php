<?php
require_once '../includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = 1; // Employee
    if (empty($user_id) || empty($password)) {
        $error = "Please enter both User ID and Password.";
    } else {
        if (login($user_id, $password, $role)) {
            // Save time in to attendance for employee only
            global $conn;
            $emp_query = "SELECT id FROM employees WHERE user_id = '$user_id'";
            $emp_result = mysqli_query($conn, $emp_query);
            if ($emp_result && mysqli_num_rows($emp_result) > 0) {
                $emp_row = mysqli_fetch_assoc($emp_result);
                $emp_id = $emp_row['id'];
                $date = date('Y-m-d');
                $time_in = date('H:i:s');
                // Insert attendance for employee
                $insert_attendance = "INSERT INTO attendance (employee_id, date, time_in, status) VALUES ('$emp_id', '$date', '$time_in', 'Present')";
                mysqli_query($conn, $insert_attendance);
            }
            header("Location: login.php?login=success");
            exit;
        } else {
            header("Location: login.php?login=failed");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Login - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            background: #151c44;
            background-size: cover;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 8px 32px rgba(44, 36, 18, 0.13);
            padding: 40px 32px 32px 32px;
            max-width: 410px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .login-card .logo {
            margin-bottom: 18px;
        }
        .login-card .logo img {
            width: 90px;
            display: block;
            margin: 0 auto 8px auto;
        }
        .login-card h2 {
            font-size: 1.7rem;
            color: #2d2a1e;
            margin-bottom: 6px;
            font-family: 'Montserrat', Arial, sans-serif;
            font-weight: 700;
        }
        .login-card .desc {
            color: #6b6657;
            font-size: 1rem;
            margin-bottom: 22px;
            text-align: center;
        }
        .login-card form {
            width: 100%;
        }
        .login-card .form-group label {
            color: #2d2a1e;
            font-weight: 600;
        }
        .login-card .form-group input {
            background: #f8f7f3;
            border: 1px solid #d6d1c4;
            color: #2d2a1e;
        }
        .login-card .btn {
            background: #151c44;
            color: #fff;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 10px;
            margin-bottom: 0;
            box-shadow: 0 2px 8px rgba(122,106,47,0.08);
            transition: background 0.2s, transform 0.2s;
        }
        .login-card .btn:hover {
            background: #bfa43a;
            color: #fff;
            transform: translateY(-2px);
        }
        .login-card .subtext {
            color: #7a6a2f;
            font-size: 0.98rem;
            margin-top: 2px;
            margin-bottom: 18px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <img src="../img/eldo.jpg">
            </div>
            <h2>Employee Log In</h2>
            <div class="desc">Access your paystubs & schedule.</div>
            <?php if ($error): ?>
                <div class="error" style="width:100%;margin-bottom:12px;"> <?php echo htmlspecialchars($error); ?> </div>
            <?php endif; ?>
            <div id="countdownContainer" style="display:none; background: #fff3cd; border: 2px solid #ffc107; padding: 20px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <div style="font-size: 18px; color: #856404; margin-bottom: 10px; font-weight: bold;" id="lockoutMessage"></div>
                <div style="font-size: 32px; color: #e63946; font-weight: bold;" id="countdownTimer">30</div>
                <div style="font-size: 14px; color: #856404; margin-top: 10px;">Please wait before trying again</div>
            </div>
            <form method="POST" autocomplete="off" id="loginForm">
                <div class="form-group">
                    <label for="user_id">Email</label>
                    <input type="text" name="user_id" id="user_id" required autofocus placeholder="Enter your email" value="" autocomplete="off">
                </div>
                <div class="form-group" style="position:relative;">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Enter your password" value="" autocomplete="off">
                    <span id="togglePassword" style="position:absolute; right:12px; top:38px; cursor:pointer;">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </span>
                </div>
                <div class="subtext">Login to view hours and pay</div>
                <button type="submit" class="btn" id="loginBtn">Sign In<br><span style="font-size:0.95rem;font-weight:400;">View my Payroll</span></button>
                <a href="../index.php" class="btn" id="backBtn" style="display:block;margin-top:10px;background:#fff;color:#151c44;border:2px solid #151c44;">← Back</a>
            </form>

            <script>
            // Login attempt tracking system
            const MAX_ATTEMPTS_PER_CYCLE = 3;
            const COOLDOWN_INITIAL = 30; // 30 seconds
            const COOLDOWN_LOCKOUT = 3600; // 1 hour in seconds
            
            class LoginAttemptTracker {
                constructor() {
                    this.storageKey = 'employee_login_attempts';
                    this.loadAttempts();
                }
                
                loadAttempts() {
                    const stored = localStorage.getItem(this.storageKey);
                    if (stored) {
                        const data = JSON.parse(stored);
                        this.attempts = data.attempts;
                        this.lastFailureTime = data.lastFailureTime;
                        this.lockoutUntil = data.lockoutUntil;
                    } else {
                        this.attempts = 0;
                        this.lastFailureTime = 0;
                        this.lockoutUntil = 0;
                    }
                }
                
                saveAttempts() {
                    localStorage.setItem(this.storageKey, JSON.stringify({
                        attempts: this.attempts,
                        lastFailureTime: this.lastFailureTime,
                        lockoutUntil: this.lockoutUntil
                    }));
                }
                
                recordFailure() {
                    this.attempts++;
                    this.lastFailureTime = Math.floor(Date.now() / 1000);
                    
                    if (this.attempts % MAX_ATTEMPTS_PER_CYCLE === 0) {
                        if (this.attempts === 3 || this.attempts === 6) {
                            this.lockoutUntil = this.lastFailureTime + (this.attempts === 6 ? COOLDOWN_LOCKOUT : COOLDOWN_INITIAL);
                        } else if (this.attempts > 6 && this.attempts % 3 === 0) {
                            const lockoutHours = Math.floor((this.attempts - 6) / 3) + 1;
                            this.lockoutUntil = this.lastFailureTime + (lockoutHours * 3600);
                        }
                    }
                    
                    this.saveAttempts();
                }
                
                reset() {
                    this.attempts = 0;
                    this.lastFailureTime = 0;
                    this.lockoutUntil = 0;
                    this.saveAttempts();
                }
                
                isLockedOut() {
                    if (this.lockoutUntil === 0) return false;
                    const now = Math.floor(Date.now() / 1000);
                    return now < this.lockoutUntil;
                }
                
                getRemainingLockoutTime() {
                    if (!this.isLockedOut()) return 0;
                    const now = Math.floor(Date.now() / 1000);
                    return this.lockoutUntil - now;
                }
                
                getAttemptMessage() {
                    const attemptInCycle = ((this.attempts - 1) % MAX_ATTEMPTS_PER_CYCLE) + 1;
                    if (attemptInCycle === 3) {
                        return "PLEASE RELAX AND THINK AGAIN";
                    }
                    return "INVALID ACC";
                }
            }
            
            const tracker = new LoginAttemptTracker();
            const userIdInput = document.getElementById('user_id');
            const passwordInput = document.getElementById('password');
            const loginBtn = document.getElementById('loginBtn');
            const backBtn = document.getElementById('backBtn');
            const loginForm = document.getElementById('loginForm');
            const countdownContainer = document.getElementById('countdownContainer');
            const countdownTimer = document.getElementById('countdownTimer');
            const lockoutMessage = document.getElementById('lockoutMessage');
            const togglePassword = document.getElementById('togglePassword');
            let passwordVisible = false;
            let countdownInterval = null;
            
            function clearInputs() {
                userIdInput.value = '';
                passwordInput.value = '';
            }
            
            function disableInputs(disabled) {
                userIdInput.disabled = disabled;
                passwordInput.disabled = disabled;
                loginBtn.disabled = disabled;
                togglePassword.style.pointerEvents = disabled ? 'none' : 'auto';
                togglePassword.style.opacity = disabled ? '0.5' : '1';
            }
            
            function startCountdown(duration, isLongLockout = false) {
                countdownContainer.style.display = 'block';
                let remaining = duration;
                
                const hours = Math.floor(remaining / 3600);
                const minutes = Math.floor((remaining % 3600) / 60);
                const seconds = remaining % 60;
                
                if (isLongLockout) {
                    lockoutMessage.textContent = `⏳ LOCKED - Your account is temporarily locked`;
                } else {
                    lockoutMessage.textContent = `⚠️ TOO MANY ATTEMPTS - Please wait`;
                }
                
                disableInputs(true);
                
                countdownInterval = setInterval(() => {
                    remaining--;
                    const h = Math.floor(remaining / 3600);
                    const m = Math.floor((remaining % 3600) / 60);
                    const s = remaining % 60;
                    
                    if (isLongLockout) {
                        countdownTimer.textContent = `${h}h ${m}m ${s}s`;
                    } else {
                        countdownTimer.textContent = `${s}s`;
                    }
                    
                    if (remaining <= 0) {
                        clearInterval(countdownInterval);
                        countdownContainer.style.display = 'none';
                        disableInputs(false);
                        clearInputs();
                    }
                }, 1000);
            }
            
            window.addEventListener('DOMContentLoaded', function() {
                clearInputs();
                
                if (tracker.isLockedOut()) {
                    const remainingTime = tracker.getRemainingLockoutTime();
                    const isLongLockout = remainingTime > COOLDOWN_INITIAL;
                    startCountdown(remainingTime, isLongLockout);
                }
            });
            
            loginForm.addEventListener('submit', function(e) {
                if (tracker.isLockedOut()) {
                    e.preventDefault();
                    alert('Your account is still locked. Please wait before trying again.');
                    return false;
                }
                // Form submits normally if no lockout
            });
            
            togglePassword.addEventListener('click', function() {
                if (tracker.isLockedOut()) return;
                passwordVisible = !passwordVisible;
                passwordInput.type = passwordVisible ? 'text' : 'password';
                document.getElementById('eyeIcon').innerHTML = passwordVisible
                  ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.042-3.292m3.1-2.7A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-4.043 5.197M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" />'
                  : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            });
            
            // Check for login result from server
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('login') && urlParams.get('login') === 'failed') {
                tracker.recordFailure();
                const message = tracker.getAttemptMessage();
                alert('❌ ' + message);
                clearInputs();
                
                if (tracker.isLockedOut()) {
                    const remainingTime = tracker.getRemainingLockoutTime();
                    const isLongLockout = remainingTime > COOLDOWN_INITIAL;
                    startCountdown(remainingTime, isLongLockout);
                }
                // Clear the URL parameter
                window.history.replaceState({}, document.title, window.location.pathname);
            } else if (urlParams.has('login') && urlParams.get('login') === 'success') {
                tracker.reset();
                clearInputs();
                // Redirect to dashboard
                setTimeout(() => {
                    window.location.href = 'dashboard.php';
                }, 500);
            }
            
            // Prevent further attempts during lockout
            loginBtn.addEventListener('click', function(e) {
                if (tracker.isLockedOut()) {
                    e.preventDefault();
                    alert('Your account is locked. Please wait before trying again.');
                }
            });
            </script>
        </div>
    </div>
</body>
</html>
