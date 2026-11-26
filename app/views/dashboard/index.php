<?php
$statusLabels = ['pending'=>'Pending','in_progress'=>'In progress','ready'=>'Ready','delivered'=>'Delivered','cancelled'=>'Cancelled'];
$statuses = array_fill_keys(array_keys($statusLabels), 0);
foreach ($byStatus as $status) {
  if (isset($statuses[$status['status']])) { $statuses[$status['status']] = (int)$status['n']; }
}
$totalOrders = array_sum($statuses);
?>
<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow">CUSTOM CRAFT · KIGALI</p>
    <h1>Made to fit.<br><em>Made to feel like you.</em></h1>
    <p>Thoughtful tailoring, beautiful fabrics, and one-of-a-kind pieces made just for her.</p>
    <a class="btn" href="index.php?r=orders/create">Create an order</a>
    <a class="btn ghost" href="index.php?r=customers/index">Meet our customers</a>
  </div>
  <span class="hero-note">Designed with care · Made in Kigali</span>
</section>

<section class="stats-grid" aria-label="Studio overview">
  <a class="stat" href="index.php?r=orders/index">
    <span class="stat-icon" aria-hidden="true">✂</span><span><b><?= $counts['orders'] ?></b><small>Orders</small></span>
  </a>
  <a class="stat" href="index.php?r=customers/index">
    <span class="stat-icon" aria-hidden="true">♡</span><span><b><?= $counts['customers'] ?></b><small>Customers</small></span>
  </a>
  <a class="stat" href="index.php?r=tailors/index">
    <span class="stat-icon" aria-hidden="true">✳</span><span><b><?= $counts['tailors'] ?></b><small>Tailors</small></span>
  </a>
  <?php if (is_admin()): ?>
  <a class="stat" href="index.php?r=users/index">
    <span class="stat-icon" aria-hidden="true">♧</span><span><b><?= $counts['users'] ?></b><small>Studio team</small></span>
  </a>
  <?php endif; ?>
  <div class="stat">
    <span class="stat-icon" aria-hidden="true">R</span><span><b><?= number_format($revenue, 0) ?></b><small>Revenue · RWF</small></span>
  </div>
</section>

<section class="lookbook">
  <div class="section-heading">
    <div><p class="eyebrow">A LITTLE INSPIRATION</p><h2>From the atelier</h2></div>
    <p>Ideas for your next made-to-measure piece</p>
  </div>
  <div class="lookbook-grid">
    <figure class="look-card">
      <img src="assets/look-gown.jpg" alt="Elegant evening gown inspiration" loading="lazy">
      <figcaption><span><strong>The occasion gown</strong><small>Soft lines, unforgettable moments</small></span><span class="look-number">01</span></figcaption>
    </figure>
    <figure class="look-card">
      <img src="assets/look-evening.jpg" alt="Contemporary custom-fashion inspiration" loading="lazy">
      <figcaption><span><strong>Everyday statement</strong><small>Made to move with you</small></span><span class="look-number">02</span></figcaption>
    </figure>
    <figure class="look-card">
      <img src="assets/look-tailored.jpg" alt="Classic denim shirt dress inspiration" loading="lazy">
      <figcaption><span><strong>The modern classic</strong><small>A considered fit for every day</small></span><span class="look-number">03</span></figcaption>
    </figure>
  </div>
</section>

<section class="dashboard-bottom">
  <div class="panel">
    <div class="section-heading"><div><p class="eyebrow">WORK IN PROGRESS</p><h2>Orders by status</h2></div></div>
    <ul class="status-list">
      <?php foreach ($statusLabels as $key => $label): ?>
        <?php $count = $statuses[$key]; $percent = $totalOrders ? (int)round($count / $totalOrders * 100) : 0; ?>
        <li class="status-item">
          <span><?= e($label) ?></span>
          <span class="status-track"><span class="status-fill <?= e($key === 'in_progress' ? 'inprogress' : $key) ?>" style="display:block;width:<?= $percent ?>%"></span></span>
          <span class="status-count"><?= $count ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="panel">
    <p class="eyebrow">MADE FOR YOU</p>
    <h2>Every detail matters.</h2>
    <p>From the first fitting to the final stitch, our team brings your ideas to life with care.</p>
    <a class="btn ghost" href="index.php?r=tailors/index">Meet the tailors</a>
  </div>
</section>

<section class="service-rating" aria-labelledby="service-rating-heading">
  <div class="service-rating-copy">
    <p class="eyebrow">YOUR FEEDBACK</p>
    <h2 id="service-rating-heading">Rate our service</h2>
    <p>How was your experience with our atelier?</p>
  </div>
  <fieldset class="rating-stars" data-rating-widget>
    <legend class="sr-only">Choose a rating from one to five stars</legend>
    <?php for ($rating = 1; $rating <= 5; $rating++): ?>
      <input id="service-rating-<?= $rating ?>" name="service_rating" type="radio" value="<?= $rating ?>">
      <label for="service-rating-<?= $rating ?>"><span aria-hidden="true">★</span><span class="sr-only"><?= $rating ?> stars</span></label>
    <?php endfor; ?>
  </fieldset>
  <p class="rating-feedback" data-rating-feedback aria-live="polite">Select a rating from one to five stars. Your selection won't be saved.</p>
</section>
