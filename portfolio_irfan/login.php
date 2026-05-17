<?php 
include 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";
$success = "";

/* =========================
   LOGIN
========================= */
if(isset($_POST['login'])){
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $p_hash = md5($p);

    $stmt = $conn->prepare('SELECT * FROM admin WHERE username = :u AND password = :p');
    $stmt->execute([
        ':u' => $u,
        ':p' => $p_hash
    ]);

    $d_admin = $stmt->fetch();

    if ($d_admin) {

        $_SESSION['admin'] = $d_admin['nama'];

        $defaultAdminPhoto = 'irfan.jpg';

        if(isset($d_admin['foto']) && file_exists(__DIR__ . '/img/' . $d_admin['foto'])){
            $_SESSION['foto'] = $d_admin['foto'];
        } elseif(file_exists(__DIR__ . '/img/' . $defaultAdminPhoto)){
            $_SESSION['foto'] = $defaultAdminPhoto;
        } else {
            $_SESSION['foto'] = null;
        }

        $_SESSION['role'] = 'admin';

        header('location:index.php');
        exit();
    }

    $stmt = $conn->prepare('SELECT * FROM users WHERE username = :u AND password = :p');
    $stmt->execute([
        ':u' => $u,
        ':p' => $p_hash
    ]);

    $d_user = $stmt->fetch();

    if ($d_user) {

        $_SESSION['admin'] = $d_user['nama'];

        $defaultUserPhoto = 'user.jpg';

        if(isset($d_user['foto']) && file_exists(__DIR__ . '/img/' . $d_user['foto'])){
            $_SESSION['foto'] = $d_user['foto'];
        } elseif(file_exists(__DIR__ . '/img/' . $defaultUserPhoto)){
            $_SESSION['foto'] = $defaultUserPhoto;
        } else {
            $_SESSION['foto'] = null;
        }

        $_SESSION['role'] = 'user';

        header('location:index.php');
        exit();
    }

    $error = "Username atau password salah!";
}

/* =========================
   REGISTER
========================= */
if(isset($_POST['register'])){

    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $username = trim($_POST['reg_username']);
    $password = md5($_POST['reg_password']);

    $cek = $conn->prepare("SELECT * FROM users WHERE username = :u OR email = :e");
    $cek->execute([
        ':u' => $username,
        ':e' => $email
    ]);

    if($cek->rowCount() > 0){

        $error = "Username atau email sudah digunakan!";

    } else {

        $insert = $conn->prepare("
            INSERT INTO users(nama,email,username,password,foto)
            VALUES(:n,:e,:u,:p,'user.jpg')
        ");

        $insert->execute([
            ':n' => $nama,
            ':e' => $email,
            ':u' => $username,
            ':p' => $password
        ]);

        $success = "Register berhasil! Silakan login.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login & Register | Irfan Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);
            font-family:'Segoe UI',sans-serif;
            padding:20px;
        }

        .auth-card{
            width:420px;
            padding:40px;
            border-radius:25px;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(20px);
            border:1px solid rgba(255,255,255,0.1);
            box-shadow:0 10px 40px rgba(0,0,0,0.3);
            color:white;
        }

        .nav-pills .nav-link{
            border-radius:50px;
            color:white;
        }

        .nav-pills .nav-link.active{
            background:linear-gradient(135deg,#3b82f6,#6366f1);
        }

        .form-control{
            background:rgba(255,255,255,0.1);
            border:none;
            color:white;
            border-radius:10px;
        }

        .form-control:focus{
            background:rgba(255,255,255,0.15);
            box-shadow:none;
            color:white;
            border:1px solid #3b82f6;
        }

        .form-control::placeholder{
            color:#cbd5e1;
        }

        .input-group-text{
            background:rgba(255,255,255,0.1);
            border:none;
            color:white;
        }

        .btn-modern{
            background:linear-gradient(135deg,#3b82f6,#6366f1);
            border:none;
            border-radius:50px;
            transition:.3s;
            padding:12px;
            font-weight:bold;
        }

        .btn-modern:hover{
            transform:scale(1.03);
            box-shadow:0 0 15px rgba(59,130,246,0.5);
        }

        .error-box{
            background:rgba(239,68,68,.8);
            padding:10px;
            border-radius:10px;
            margin-bottom:15px;
            text-align:center;
            font-size:14px;
        }

        .success-box{
            background:rgba(34,197,94,.8);
            padding:10px;
            border-radius:10px;
            margin-bottom:15px;
            text-align:center;
            font-size:14px;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="text-center mb-4">
        <h3 class="fw-bold">Welcome 👋</h3>
        <p class="small text-secondary">
            Login atau Register untuk masuk
        </p>
    </div>

    <?php if($error){ ?>
        <div class="error-box">
            <?= $error ?>
        </div>
    <?php } ?>

    <?php if($success){ ?>
        <div class="success-box">
            <?= $success ?>
        </div>
    <?php } ?>

    <ul class="nav nav-pills mb-4 nav-justified" id="pills-tab">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#loginTab">
                Login
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#registerTab">
                Register
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- LOGIN -->
        <div class="tab-pane fade show active" id="loginTab">

            <form method="post">

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fa fa-user"></i>
                    </span>

                    <input 
                        type="text" 
                        name="username" 
                        class="form-control" 
                        placeholder="Username"
                        required
                    >
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fa fa-lock"></i>
                    </span>

                    <input 
                        type="password" 
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Password"
                        required
                    >

                    <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </span>
                </div>

                <button name="login" type="submit" class="btn btn-modern w-100 text-white" id="btnLogin">
                    Login Now
                </button>

            </form>

        </div>

        <!-- REGISTER -->
        <div class="tab-pane fade" id="registerTab">

            <form method="post">

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fa fa-user"></i>
                    </span>

                    <input 
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Nama Lengkap"
                        required
                    >
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fa fa-envelope"></i>
                    </span>

                    <input 
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Email"
                        required
                    >
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fa fa-user-circle"></i>
                    </span>

                    <input 
                        type="text"
                        name="reg_username"
                        class="form-control"
                        placeholder="Username"
                        required
                    >
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="fa fa-lock"></i>
                    </span>

                    <input 
                        type="password"
                        name="reg_password"
                        class="form-control"
                        placeholder="Password"
                        required
                    >
                </div>

                <button type="submit" name="register" class="btn btn-modern w-100 text-white">
                    Register Now
                </button>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword(){

    var pass = document.getElementById("password");
    var icon = document.getElementById("eyeIcon");

    if(pass.type === "password"){
        pass.type = "text";
        icon.classList.replace("fa-eye","fa-eye-slash");
    }else{
        pass.type = "password";
        icon.classList.replace("fa-eye-slash","fa-eye");
    }
}

document.querySelectorAll('form').forEach(form => {

    form.addEventListener('submit', function(){

        let btn = this.querySelector('button[type="submit"]');

        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';

    });

});
</script>

</body>
</html>