<?php
require("function.php");
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
$error = ""; $success = "";
if (isset($_POST['tombol_register'])) {
    $res = register($_POST);
    if ($res === true) {
        $success = "Register berhasil! Silakan login.";
    } else {
        $error = $res;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container vh-100 d-flex align-items-center justify-content-center">
  <div class="card p-4" style="width:380px">
    <h4 class="mb-3 text-center">Register SIMBS</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php endif; ?>
    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
        <div class="form-text">Minimal 8 karakter</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input name="confirm_password" type="password" class="form-control" required>
      </div>
      <button name="tombol_register" class="btn btn-primary w-100">Register</button>
      <p class="mt-2 text-center">Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
  </div>
</div>
</body>
</html>
