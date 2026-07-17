<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sign in | VOBIA</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
  box-sizing: border-box;
  font-family: Arial, Helvetica, sans-serif;
}

body{
  margin:0;
  background:#fff;
  color:#111;
}

/* ===== HEADER ===== */
header{
  padding:20px 60px;
  border-bottom:1px solid #eee;
  display:flex;
  align-items:center;
  justify-content:space-between;
}

.nav-left a{
  margin-right:20px;
  text-decoration:none;
  color:#000;
  font-size:14px;
}

.logo{
  font-weight:bold;
  font-size:28px;
  letter-spacing:2px;
}

.nav-right i{
  margin-left:15px;
  font-size:18px;
  cursor:pointer;
}

/* ===== LOGIN BOX ===== */
.login-wrapper{
  max-width:420px;
  margin:80px auto;
  padding:0 20px;
}

.login-wrapper h2{
  font-size:22px;
  margin-bottom:30px;
}

.form-group{
  margin-bottom:20px;
}

.form-group label{
  display:block;
  font-size:13px;
  margin-bottom:8px;
}

.form-group input{
  width:100%;
  padding:14px;
  border-radius:30px;
  border:1px solid #ddd;
  outline:none;
  font-size:14px;
}

.form-group input:focus{
  border-color:#000;
}

.password-box{
  position:relative;
}

.password-box span{
  position:absolute;
  right:15px;
  top:50%;
  transform:translateY(-50%);
  cursor:pointer;
  font-size:14px;
  color:#777;
}

.forgot{
  font-size:13px;
  margin-bottom:20px;
}

.forgot a{
  color:#000;
  text-decoration:none;
}

.remember{
  display:flex;
  align-items:center;
  gap:8px;
  font-size:13px;
  margin-bottom:25px;
}

button{
  width:100%;
  padding:14px;
  border:none;
  background:#eee7df;
  font-size:14px;
  cursor:pointer;
}

.signup{
  text-align:center;
  font-size:13px;
  margin-top:20px;
}

.signup a{
  color:#000;
  font-weight:bold;
  text-decoration:none;
}
</style>
</head>

<body>

<header>
  <div class="nav-left">
    <a href="#">Knitwear</a>
    <a href="#">Shirt</a>
    <a href="#">Jacket</a>
    <a href="#">T-Shirt</a>
    <a href="#">Pants</a>
  </div>

  <div class="logo">VOBIA</div>

  <div class="nav-right">
    🔍 👤 👜
  </div>
</header>

<div class="login-wrapper">
  <h2>Sign up</h2>

  <form method="post" action="login_proses.php">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" placeholder="Enter your email" required>
    </div>

    <div class="form-group password-box">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter your password" required>
      <span>👁</span>
    </div>

    <div class="forgot">
      <a href="#">Forgot password?</a>
    </div>

    <div class="remember">
      <input type="checkbox">
      <label>Remember me</label>
    </div>

    <button type="submit">Sign in</button>
  </form>

  <div class="signup">
    Don't have an account? <a href="register.php">Sign up here</a>
  </div>
</div>

</body>
</html>
