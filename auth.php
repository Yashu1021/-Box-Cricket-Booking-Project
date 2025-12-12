<form id="loginForm" action="login.php" method="post">
  <h2 class="form-title">Welcome Back</h2>
  <p class="form-subtitle">Sign in to your account</p>

  <div class="form-group">
    <label for="loginEmail">Email Address</label>
    <input type="email" id="loginEmail" name="email" placeholder="Enter your email" required>
  </div>

  <div class="form-group">
    <label for="loginPassword">Password</label>
    <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
  </div>

  <button type="submit" class="btn">Sign In</button>
</form>