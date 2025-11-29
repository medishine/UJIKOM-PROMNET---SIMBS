<?php
require("function.php");
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if (isset($_POST['tombol_login'])) {
    $res = login($_POST);
    if ($res === true) {
        header("Location: index.php");
        exit;
    } else {
        $error = $res;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container vh-100 d-flex align-items-center justify-content-center">
  <div class="card p-4" style="width:360px">
    <h4 class="mb-3 text-center">Login SIMBS</h4>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button name="tombol_login" class="btn btn-primary w-100">Login</button>
      <p class="mt-2 text-center">Belum punya akun? <a href="register.php">Register</a></p>
    </form>
  </div>
</div>
</body>
</html>
