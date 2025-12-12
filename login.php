<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNPlay - Login/Signup</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <!-- Brand Section -->
        <div class="auth-brand">
            <img src="images/logoo.png" alt="BookNPlay Logo" class="logo">
            <h2 class="brand-text">Welcome to BookNPlay</h2>
            <p class="brand-desc">Book sports grounds for cricket, volleyball, and pickleball with ease. Instant confirmation, real-time availability, and hassle-free experience.</p>
        </div>
        
        <!-- Form Section -->
        <div class="auth-form">
            <!-- Login Form (visible by default) -->
            <form action="login_process.php" method="post" id="loginForm" class="active">
                <h2 class="form-title">Welcome Back</h2>
                <p class="form-subtitle">Sign in to your account</p>
                
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="pwd" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn">Sign In</button>
                
                <div class="auth-toggle">
                    Don't have an account? <a href="#" id="toggleToSignup">Sign Up</a>
                </div>
                
            </form>
            
            <!-- Signup Form (hidden by default) -->
            <form action="signup_process.php" method="post" id="signupForm" style="display: none;">
                <h2 class="form-title">Create Account</h2>
                <p class="form-subtitle">Join the BookNPlay community</p>
                
                <div class="form-group">
                    <label for="signupName">Full Name</label>
                    <input type="text" id="signupName" name="fnm" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="signupEmail">Email Address</label>
                    <input type="email" id="signupEmail" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="signupPassword">Password</label>
                    <input type="password" id="signupPassword" name="pwd" placeholder="Create a password" required>
                </div>
                
                <button type="submit" class="btn">Create Account</button>
                
                <div class="auth-toggle">
                    Already have an account? <a href="#" id="toggleToLogin">Sign In</a>
                </div>
            </form>
        </div>
    </div>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
        }

        .auth-form {
            flex: 1;
            padding: 40px;
            color: #333;
        }

        .auth-brand {
            flex: 1;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .logo {
            width: 180px;
            margin-bottom: 30px;
        }

        .brand-text {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #e63946;
        }

        .brand-desc {
            font-size: 16px;
            opacity: 0.9;
            line-height: 1.6;
            color: #666;
        }

        .form-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #e63946;
        }

        .form-subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 30px;
            color: #666;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        input {
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background: #fff;
            color: #333;
            font-size: 16px;
            transition: all 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #e63946;
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            border: none;
            background: #e63946;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn:hover {
            background: #c22a35;
            transform: translateY(-2px);
        }

        .auth-toggle {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
        }

        .auth-toggle a {
            color: #e63946;
            text-decoration: none;
            font-weight: 500;
        }

        .social-login {
            margin-top: 30px;
        }

        .social-title {
            text-align: center;
            margin-bottom: 15px;
            position: relative;
        }

        .social-title span {
            background: white;
            padding: 0 10px;
            position: relative;
            z-index: 1;
        }

        .social-title:after {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            border-top: 1px solid #eee;
            z-index: 0;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #666;
            transition: all 0.3s;
            border: 1px solid #ddd;
        }

        .social-icon:hover {
            background: #e63946;
            color: white;
            border-color: #e63946;
            transform: translateY(-3px);
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-brand {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .auth-form {
                padding: 30px 20px;
            }
            
            .form-title {
                font-size: 24px;
            }
        }
    </style>
    <script>
        // Toggle between login and signup forms
        document.getElementById('toggleToSignup').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('signupForm').style.display = 'block';
        });
        
        document.getElementById('toggleToLogin').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('signupForm').style.display = 'none';
            document.getElementById('loginForm').style.display = 'block';
        });
    </script>
</body>
</html>