<?php
/**
 * Customer reviews on the product page: approved reviews only, real averages, and a form for signed-in customers.
 * @var array $p @var array $rv summary @var array $reviews @var ?array $me @var ?array $myReview
 */
use App\Repositories\Reviews;
$stars = fn (float $v) => '<span class="stars-bar ' . Reviews::starClass($v) . '" aria-hidden="true"><i>★★★★★</i><span>★★★★★</span></span>';
?>
<section class="pdp-sec" id="reviews" aria-labelledby="rev-h">
  <h2 id="rev-h">Customer reviews</h2>
  <div class="rev-grid">
    <div class="rev-score">
      <strong><?= $rv['count'] ? number_format($rv['avg'], 1) : '—' ?></strong><span class="muted">out of 5</span>
      <?= $stars($rv['avg']) ?>
      <small><?= $rv['count'] ? $rv['count'] . ' rating' . ($rv['count'] === 1 ? '' : 's') : 'No ratings yet' ?></small>
    </div>
    <ul class="rev-dist" aria-label="Rating distribution">
      <?php foreach ($rv['dist'] as $s => $n): ?><li><span><?= $s ?> ★</span><progress class="rev-prog" max="<?= max(1, $rv['count']) ?>" value="<?= $n ?>" aria-label="<?= $n ?> with <?= $s ?> stars"></progress><span><?= $n ?></span></li><?php endforeach; ?>
    </ul>
    <?php if (!$rv['count']): ?>
    <div class="rev-empty">
      <p><strong>This product has no reviews yet.</strong></p>
      <p class="muted small">Bought it? Be the first to rate it.</p>
    </div>
    <?php endif; ?>
  </div>

  <?php if ($reviews): ?>
  <div class="rev-list">
    <?php foreach ($reviews as $r): ?>
    <article class="rev-item">
      <header><span class="stars-txt" aria-label="<?= (int) $r['rating'] ?> out of 5"><?= str_repeat('★', (int) $r['rating']) ?><span class="star-off"><?= str_repeat('★', 5 - (int) $r['rating']) ?></span></span><?php if ($r['title']): ?> <strong><?= e($r['title']) ?></strong><?php endif; ?></header>
      <p><?= nl2br(e($r['body'])) ?></p>
      <footer class="muted small"><?= e(date('j M Y', strtotime($r['created_at']))) ?> by <?= e($r['display_name']) ?><?php if ($r['verified']): ?> · <span class="rev-verified"><?= icon('check', 12) ?> Verified purchase</span><?php endif; ?></footer>
    </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="rev-write" id="write-review">
    <?php if ($me): ?>
      <h3 class="h4"><?= $myReview ? 'Update your review' : 'Write a review' ?></h3>
      <?php if ($myReview): ?><p class="muted small">Your review is <?= $myReview['status'] === 'approved' ? 'published' : ($myReview['status'] === 'rejected' ? 'not published' : 'waiting for approval') ?>. Saving changes sends it for approval again.</p><?php endif; ?>
      <form method="post" action="/product/<?= e($p['slug']) ?>/review" class="rev-form">
        <?= csrf_field() ?>
        <fieldset class="rev-rate"><legend>Your rating *</legend>
          <?php $cur = (int) old('rating', (string) ($myReview['rating'] ?? '')); for ($s = 5; $s >= 1; $s--): ?>
            <input type="radio" id="rr<?= $s ?>" name="rating" value="<?= $s ?>"<?= $cur === $s ? ' checked' : '' ?> required><label for="rr<?= $s ?>" title="<?= $s ?> star<?= $s > 1 ? 's' : '' ?>">★<span class="sr-only"> <?= $s ?> star<?= $s > 1 ? 's' : '' ?></span></label>
          <?php endfor; ?>
        </fieldset>
        <div class="field"><label for="rv-t">Title</label><input id="rv-t" name="title" maxlength="120" value="<?= e(old('title', (string) ($myReview['title'] ?? ''))) ?>"></div>
        <div class="field"><label for="rv-b">Your review *</label><textarea id="rv-b" name="body" rows="4" minlength="<?= Reviews::MIN_BODY ?>" maxlength="2000" required><?= e(old('body', (string) ($myReview['body'] ?? ''))) ?></textarea></div>
        <button class="btn btn-primary" type="submit">Submit review</button>
      </form>
    <?php else: ?>
      <p><a class="btn btn-ghost" href="/account/login?return=<?= e(rawurlencode('/product/' . $p['slug'] . '#write-review')) ?>">Sign in to write a review</a></p>
    <?php endif; ?>
  </div>
</section>
