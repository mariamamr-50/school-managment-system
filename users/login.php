<?php
require_once __DIR__ . '/../includes/init.php';
if (is_logged_in()) {
    redirect('');
}
csrf_verify();

$error = '';
$userName = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userName = trim($_POST['user_name'] ?? '');
    $user = db()->login($userName, (string) ($_POST['password'] ?? ''));
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['userName'] = $user['user_name'];
        $_SESSION['id'] = (int) $user['id'];
        redirect('');
    }
    $error = 'Wrong admin name or password, please try again.';
}

$pageTitle = 'Log in';
include __DIR__ . '/../header.php';
?>
<div class="auth-wrap"><div class="auth-card">
  <div class="auth-logo"><?= icon('school', 28) ?></div>
  <h1>Welcome back</h1>
  <p class="muted">Sign in to manage students, teachers and staff.</p>
  <?= flash_render() ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label" for="user_name">Admin name</label>
      <input class="form-control" id="user_name" name="user_name" value="<?= e($userName) ?>" autofocus required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password">Password</label>
      <input class="form-control" id="password" type="password" name="password" required>
    </div>
    <button class="btn btn-primary" type="submit">Log in</button>
  </form>
  <p class="text-center muted mt-4 mb-0">New here? <a href="<?= url('users/add.php') ?>">Create an account</a></p>
</div></div>
<?php include __DIR__ . '/../footer.php';
