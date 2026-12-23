<?php /** "What does this condition mean?" — AutoCom's condition grades, opened on demand. @var ?string $grade */ ?>
<details class="gh">
  <summary><?= icon('info', 14) ?> What does this condition mean?</summary>
  <dl class="gh-list">
    <?php foreach (refurb_grades() as $g => $txt): ?>
      <div class="gh-row<?= isset($grade) && $grade === $g ? ' is-on' : '' ?>"><dt><span class="grade grade-<?= e(strtolower($g)) ?>"><?= e($g) ?></span></dt><dd><?= e($txt) ?></dd></div>
    <?php endforeach; ?>
  </dl>
  <p class="gh-note">Grades are assigned by AutoCom staff after checking each item. Ask us for photos of the exact unit before you order.</p>
</details>
