<div class="list-toolbar">
  <div><p class="eyebrow">YOUR ATELIER</p><h1><?= e($cfg['title']) ?></h1></div>
  <a class="btn" href="index.php?r=<?= e($key) ?>/create">+ New <?= e($cfg['singular']) ?></a>
</div>
<label class="search-box"><input id="search" type="search" placeholder="Search <?= e(strtolower($cfg['title'])) ?>…" value="<?= e($q) ?>" autocomplete="off"
       data-key="<?= e($key) ?>" data-cols="<?= e(json_encode(array_keys($cfg['columns']))) ?>"
       data-img="<?= e(json_encode($cfg['image_cols'] ?? [])) ?>"></label>
<div class="scroll">
<table id="tbl">
  <thead><tr>
    <?php foreach ($cfg['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
    <th>Actions</th>
  </tr></thead>
  <tbody>
  <?php foreach ($rows as $r): $id = (int)reset($r); ?>
    <tr>
      <?php foreach (array_keys($cfg['columns']) as $c): ?>
        <td>
          <?php if (in_array($c, $cfg['image_cols'] ?? [], true)): ?>
            <?php $photoName = (string)($r[$c] ?? ''); $photoPath = $photoName !== '' ? APP . '/../public/uploads/' . basename($photoName) : ''; ?>
            <?php if ($photoName !== '' && is_file($photoPath)): ?>
              <?php if ($key === 'orders'): ?>
                <img class="garment-thumb" src="uploads/<?= e(rawurlencode($photoName)) ?>" data-fallback="assets/garment-placeholder.svg" alt="Garment photo">
              <?php else:
                $personName = (string)($r['full_name'] ?? $r['username'] ?? '');
                $nameParts = preg_split('/\s+/', trim($personName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                $initials = strtoupper(substr($nameParts[0] ?? '?', 0, 1) . (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : ''));
              ?>
                <img class="thumb avatar" src="uploads/<?= e(rawurlencode($photoName)) ?>" data-fallback-initials="<?= e($initials) ?>" alt="Profile photo">
              <?php endif; ?>
            <?php elseif ($key === 'orders'): ?>
              <img class="garment-thumb" src="assets/garment-placeholder.svg" alt="No garment photo">
            <?php else:
              $personName = (string)($r['full_name'] ?? $r['username'] ?? '');
              $nameParts = preg_split('/\s+/', trim($personName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
              $initials = strtoupper(substr($nameParts[0] ?? '?', 0, 1) . (count($nameParts) > 1 ? substr(end($nameParts), 0, 1) : ''));
            ?>
              <span class="avatar-fallback" aria-label="No photo for <?= e($personName) ?>"><?= e($initials) ?></span>
            <?php endif; ?>
          <?php elseif ($c === 'status'): ?>
            <span class="badge status-<?= e(str_replace('_', '', (string)$r[$c])) ?>"><?= e(ucwords(str_replace('_', ' ', (string)$r[$c]))) ?></span>
          <?php else: ?>
            <?= e((string)$r[$c]) ?>
          <?php endif; ?>
        </td>
      <?php endforeach; ?>
      <td class="act">
        <a href="index.php?r=<?= e($key) ?>/edit&amp;id=<?= $id ?>">Edit</a>
        <?php if (is_admin()): ?>
        <form method="post" action="index.php?r=<?= e($key) ?>/delete&amp;id=<?= $id ?>" class="inline" data-confirm="Delete this record?">
          <?= csrf_field() ?><button class="link danger">Delete</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td class="empty-state" colspan="<?= count($cfg['columns']) + 1 ?>">No records found. Add your first <?= e(strtolower($cfg['singular'])) ?> to get started.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
