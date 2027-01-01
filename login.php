<?php include 'includes/header.php'; $reg = isset($_GET['register']); ?>
<div class="panel auth my-4">
  <h2 class="gradient"><?= $reg ? 'Create your account' : 'Welcome back' ?></h2>
  <p><?= $reg ? 'Join as a student or a boarding owner.' : 'Log in to your account.' ?></p>
  <form id="auth" class="text-start">
    <?php if ($reg): ?>
    <label class="form-label w-100">Full name<input class="form-control" name="name" minlength="2" maxlength="80" required></label>
    <label class="form-label w-100">I am<select class="form-select" name="role"><option value="student">A student</option><option value="owner">A boarding owner</option></select></label>
    <?php endif ?>
    <label class="form-label w-100">Email<input class="form-control" name="email" type="email" required></label>
    <label class="form-label w-100">Password (8+ characters)<input class="form-control" name="password" type="password" minlength="8" required></label>
    <label class="mb-3"><input type="checkbox" onchange="auth.elements.password.type = this.checked ? 'text' : 'password'"> Show password</label>
    <button class="btn btn-primary w-100"><?= $reg ? 'Create account' : 'Log in' ?></button>
  </form>
  <p class="mt-3 mb-0"><?= $reg ? '<a href="login.php">I already have an account</a>' : '<a href="login.php?register">Create a new account</a>' ?></p>
</div>
<script>
auth.onsubmit = async e => {
  e.preventDefault();
  await api('auth.php?action=<?= $reg ? 'register' : 'login' ?>', 'POST', formData(auth));
  location = 'index.php';
};
</script>
<?php include 'includes/footer.php'; ?>
