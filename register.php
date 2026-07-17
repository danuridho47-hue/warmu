<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | VOBIA</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    min-height:100vh;
    background:radial-gradient(circle at top,#0f172a,#020617 70%);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
}


.register-container{
    width:420px;
    background:#111;
    padding:40px;
    border-radius:14px;
    box-shadow:0 20px 40px rgba(0,0,0,.5);
}

.register-container h2{
    text-align:center;
    margin-bottom:8px;
}

.register-container p{
    text-align:center;
    color:#aaa;
    margin-bottom:25px;
    font-size:14px;
}


.input-box{
    position:relative;
    margin-bottom:18px;
}

.input-box i{
    position:absolute;
    top:50%;
    left:15px;
    transform:translateY(-50%);
    color:#aaa;
}

.input-box input,
.input-box textarea{
    width:100%;
    padding:12px 15px 12px 42px;
    background:#000;
    border:1px solid #333;
    color:#fff;
    border-radius:6px;
    outline:none;
    font-size:14px;
}

.input-box textarea{
    resize:none;
    height:70px;
}

.btn-register{
    width:100%;
    padding:12px;
    background:#fff;
    color:#000;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    transition:.3s;
}

.btn-register:hover{
    background:#e5e7eb;
}


.options{
    text-align:center;
    margin-top:18px;
}

.options a{
    color:#aaa;
    font-size:13px;
    text-decoration:none;
}

.options a:hover{
    color:#fff;
}
</style>
</head>

<body>

<div class="register-container">
    <h2>Create Account</h2>
    <p>Daftar untuk mulai berbelanja</p>

    <form action="cekregister.php" method="POST">

        <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-box">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-box">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="input-box">
            <i class="fa fa-map-marker-alt"></i>
            <textarea name="alamat" placeholder="Alamat Lengkap"></textarea>
        </div>

        <div class="input-box">
            <i class="fa fa-phone"></i>
            <input type="text" name="no_hp" placeholder="No. HP">
        </div>

        <div class="input-box">
            <i class="fa fa-city"></i>
            <input type="text" name="kota" placeholder="Kota">
        </div>

        <button type="submit" class="btn-register">REGISTER</button>

        <div class="options">
            <a href="index.php">Sudah punya akun? Login</a>
        </div>
    </form>
</div>

</body>
</html>
