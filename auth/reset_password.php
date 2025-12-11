<?php
session_start();
require "../config/config.php";

$success = "";
$error = "";

// Jika submit tahap 1 (cek user)
if (isset($_POST['check_user'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $fullname = mysqli_real_escape_string($koneksi, $_POST['fullname']);

    $query = mysqli_query($koneksi, 
        "SELECT * FROM tbl_user WHERE username = '$username' AND fullname = '$fullname'"
    );

    if (mysqli_num_rows($query) === 1) {
        $_SESSION['reset_user'] = $username;
    } else {
        $error = "Data user tidak ditemukan!";
    }
}

// Jika submit tahap 2 (reset password)
if (isset($_POST['reset_password'])) {
    if (!isset($_SESSION['reset_user'])) {
        header("Location: reset_password.php");
        exit();
    }

    $username = $_SESSION['reset_user'];
    $newPass = mysqli_real_escape_string($koneksi, $_POST['password']);

    if (strlen($newPass) < 4) {
        $error = "Password minimal 4 karakter!";
    } else {
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        mysqli_query($koneksi, 
            "UPDATE tbl_user SET password = '$hash' WHERE username = '$username'"
        );

        unset($_SESSION['reset_user']);
        $success = "Password berhasil diperbarui. Silahkan login kembali.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - CAngelline POS</title>
    <link rel="stylesheet" href="<?= $main_url ?>asset/AdminLTE-3.2.0/dist/css/adminlte.min.css">
</head>

<body class="hold-transition login-page">
<div class="login-box" style="margin-top:-60px;">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h3 class="text-primary">Reset Password</h3>
        </div>

        <div class="card-body">

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <?php if (!$success) { ?>

                <?php if (!isset($_SESSION['reset_user'])) { ?>
                    <!-- Form tahap 1: cek user -->
                    <form action="" method="POST">
                        <div class="input-group mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" name="fullname" class="form-control" placeholder="Nama Lengkap" required>
                        </div>

                        <button type="submit" name="check_user" class="btn btn-primary btn-block">Cek User</button>
                    </form>

                <?php } else { ?>
                    <!-- Form tahap 2: reset password -->
                    <form action="" method="POST">
                        <p class="text-center">User ditemukan: <strong><?= $_SESSION['reset_user'] ?></strong></p>

                        <div class="input-group mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password Baru" required>
                        </div>

                        <button type="submit" name="reset_password" class="btn btn-success btn-block">
                            Reset Password
                        </button>
                    </form>
                <?php } ?>

            <?php } ?>

            <div class="mt-3 text-center">
                <a href="login.php">Kembali ke Login</a>
            </div>

        </div>
    </div>
</div>
</body>
</html>
