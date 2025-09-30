<?php
require_once 'includes/session.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Task Manager - Login & Signup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }
        
        .input-focus:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 640px) {
            .mobile-padding {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="w-full max-w-md fade-in">
        <div class="text-center mb-6 sm:mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-white rounded-full shadow-lg mb-3 sm:mb-4">
                <i class="fas fa-tasks text-3xl sm:text-4xl text-purple-600"></i>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2">Task Manager</h1>
            <p class="text-purple-100 text-sm sm:text-base">Organize your life, one task at a time</p>
        </div>

        <div id="loginForm" class="glass-effect rounded-2xl shadow-2xl p-6 sm:p-8 mb-4">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 text-center">Welcome Back</h2>
            
            <div id="loginError" class="hidden bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span id="loginErrorText"></span>
                </div>
            </div>
            
            <form id="loginFormSubmit" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-envelope mr-2 text-purple-600"></i>Email Address
                    </label>
                    <input type="email" name="email" required 
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all text-sm sm:text-base"
                           placeholder="Enter your email">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-purple-600"></i>Password
                    </label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all text-sm sm:text-base"
                           placeholder="Enter your password">
                </div>
                
                <button type="submit" 
                        class="w-full btn-primary text-white py-3 sm:py-4 px-6 rounded-xl font-semibold text-sm sm:text-base shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm sm:text-base">
                    Don't have an account? 
                    <button onclick="showSignup()" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Sign Up
                    </button>
                </p>
            </div>
        </div>

        <div id="signupForm" class="glass-effect rounded-2xl shadow-2xl p-6 sm:p-8 mb-4 hidden">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 text-center">Create Account</h2>
            
            <div id="signupError" class="hidden bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span id="signupErrorText"></span>
                </div>
            </div>
            
            <div id="signupSuccess" class="hidden bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span id="signupSuccessText"></span>
                </div>
            </div>
            
            <form id="signupFormSubmit" class="space-y-4">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-user mr-2 text-purple-600"></i>Username
                    </label>
                    <input type="text" name="username" required 
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all text-sm sm:text-base"
                           placeholder="Choose a username">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-envelope mr-2 text-purple-600"></i>Email Address
                    </label>
                    <input type="email" name="email" required 
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all text-sm sm:text-base"
                           placeholder="Enter your email">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">
                        <i class="fas fa-lock mr-2 text-purple-600"></i>Password
                    </label>
                    <input type="password" name="password" required 
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl input-focus transition-all text-sm sm:text-base"
                           placeholder="Create a strong password">
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Min 8 chars, 1 uppercase, 1 lowercase, 1 number
                    </p>
                </div>
                
                <button type="submit" 
                        class="w-full btn-primary text-white py-3 sm:py-4 px-6 rounded-xl font-semibold text-sm sm:text-base shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>Create Account
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm sm:text-base">
                    Already have an account? 
                    <button onclick="showLogin()" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                        Sign In
                    </button>
                </p>
            </div>
        </div>

        <div class="text-center text-white text-xs sm:text-sm opacity-75">
            <p>&copy; 2025 Task Manager. All rights reserved.</p>
        </div>
    </div>

    <script>
        function showSignup() {
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('signupForm').classList.remove('hidden');
            document.getElementById('signupForm').classList.add('fade-in');
        }

        function showLogin() {
            document.getElementById('signupForm').classList.add('hidden');
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('fade-in');
        }

        document.getElementById('loginFormSubmit').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Signing in...';
            
            try {
                const response = await fetch('auth/login.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    const errorDiv = document.getElementById('loginError');
                    document.getElementById('loginErrorText').textContent = data.message;
                    errorDiv.classList.remove('hidden');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i>Sign In';
                }
            } catch (error) {
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i>Sign In';
            }
        });

        document.getElementById('signupFormSubmit').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const submitBtn = e.target.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating account...';
            
            try {
                const response = await fetch('auth/signup.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                
                if (data.success) {
                    const successDiv = document.getElementById('signupSuccess');
                    document.getElementById('signupSuccessText').textContent = data.message;
                    successDiv.classList.remove('hidden');
                    document.getElementById('signupError').classList.add('hidden');
                    
                    setTimeout(() => {
                        showLogin();
                    }, 2000);
                } else {
                    const errorDiv = document.getElementById('signupError');
                    document.getElementById('signupErrorText').textContent = data.message;
                    errorDiv.classList.remove('hidden');
                    document.getElementById('signupSuccess').classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-user-plus mr-2"></i>Create Account';
                }
            } catch (error) {
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-user-plus mr-2"></i>Create Account';
            }
        });
    </script>
</body>
</html>
