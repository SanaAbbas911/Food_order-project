<?php
// login.php
session_start();

// If already logged in, go to menu
if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
    header("Location: menu.php");
    exit();
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Please enter a valid name and email.";
    } else {
        $_SESSION['user'] = [
            'name'  => $name,
            'email' => $email,
            'phone' => $phone
        ];
        header("Location: menu.php");
        exit();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Khan's Kitchen — Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow-sm login-card">
    <h3 class="mb-2 text-center" style="color:var(--primary-color)">Welcome to Khan's Kitchen</h3>
    <p class="text-muted text-center mb-3">Sign in to continue ordering</p>

    <?php if($err): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
    <?php endif; ?>

    <form method="POST" class="mx-2">
      <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" class="form-control">
      </div>
      <button class="btn w-100" style="background-color:var(--primary-color); color:white;">Sign In</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
