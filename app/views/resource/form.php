<section class="card narrow">
  <h1><?= e($title) ?></h1>
  <?php foreach ($errors as $er): ?><div class="alert err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" enctype="multipart/form-data" novalidate data-validate
        action="index.php?r=<?= e($key) ?>/<?= $id ? 'update&amp;id=' . (int)$id : 'store' ?>">
    <?= csrf_field() ?>
    <?php foreach ($cfg['fields'] as $f): $n = $f['name']; $v = (string)($values[$n] ?? ''); $req = !empty($f['required']) ? 'required' : ''; ?>
      <label><?= e($f['label']) ?>
      <?php if ($f['type'] === 'textarea'): ?>
        <textarea name="<?= e($n) ?>" rows="4" maxlength="<?= (int)($f['max'] ?? 1000) ?>"><?= e($v) ?></textarea>
      <?php elseif ($f['type'] === 'image'): ?>
        <?php if ($v !== '' && is_file(APP . '/../public/uploads/' . basename($v))): ?><img class="thumb big <?= in_array($key, ['customers','tailors','users'], true) ? 'avatar' : '' ?>" src="uploads/<?= e(rawurlencode($v)) ?>" alt="Current photo"><br><?php endif; ?>
        <input type="file" name="<?= e($n) ?>" accept="image/jpeg,image/png,image/webp">
        <span class="form-hint">Optional. JPG, PNG, or WebP · Up to 2 MB. Leave empty to keep the current photo.</span>
      <?php elseif ($f['type'] === 'select'): ?>
        <select name="<?= e($n) ?>" <?= $req ?>>
          <option value="">-- choose --</option>
          <?php foreach ($opts[$n] as $o): ?>
            <option value="<?= (int)$o['v'] ?>" <?= (string)$o['v'] === $v ? 'selected' : '' ?>><?= e($o['l']) ?></option>
          <?php endforeach; ?>
        </select>
      <?php elseif ($f['type'] === 'enum'): ?>
        <select name="<?= e($n) ?>" <?= $req ?>>
          <?php foreach ($f['enum'] as $o): ?><option value="<?= e($o) ?>" <?= $o === $v ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?>
        </select>
      <?php else:
        $type = ['number'=>'number','date'=>'date','email'=>'email','password'=>'password','phone'=>'tel'][$f['type']] ?? 'text'; ?>
        <input type="<?= $type ?>" name="<?= e($n) ?>" value="<?= $f['type'] === 'password' ? '' : e($v) ?>" <?= $req ?>
               <?= $f['type'] === 'number' ? 'step="0.01" min="0"' : '' ?>
               <?= $f['type'] === 'phone' ? 'pattern="\+?[0-9]{9,15}"' : '' ?>
               <?= isset($f['max']) ? 'maxlength="' . (int)$f['max'] . '"' : '' ?>>
      <?php endif; ?>
      </label>
    <?php endforeach; ?>
    <div class="form-actions">
      <button class="btn">Save <?= e(strtolower($cfg['singular'])) ?></button>
      <a class="btn ghost" href="index.php?r=<?= e($key) ?>/index">Cancel</a>
    </div>
  </form>
</section>
