<div class="hero"><h2>Custom fashion, made for her</h2></div>
<section class="card narrow">
  <h1>Login</h1>
  <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" action="index.php?r=auth/login" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Username or email<input name="login" value="<?= e($old) ?>" required autofocus></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="btn">Login</button>
  </form>
  <p>No account? <a href="index.php?r=auth/register">Register</a></p>
</section>
