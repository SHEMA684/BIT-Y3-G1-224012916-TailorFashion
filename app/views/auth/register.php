<section class="card narrow">
  <h1>Create account</h1>
  <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" action="index.php?r=auth/register" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Username<input name="username" value="<?= e($old['username']) ?>" required pattern="[A-Za-z0-9_]{3,50}"></label>
    <label>Email<input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
    <label>Password (min 8)<input type="password" name="password" required minlength="8"></label>
    <label>Confirm password<input type="password" name="password2" required minlength="8"></label>
    <button class="btn">Register</button>
  </form>
  <p>Already registered? <a href="index.php?r=auth/login">Login</a></p>
</section>
