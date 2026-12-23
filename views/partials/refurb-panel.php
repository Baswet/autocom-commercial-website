<?php
/** Refurbished details on the product page: only what staff have verified and entered. @var array $p */
if (!is_refurb($p)) {
    return;
}
$rows = array_filter([
    'Inspection & testing' => $p['inspection_status'] ?? null,
    'Battery health' => isset($p['battery_health']) && $p['battery_health'] !== null && $p['battery_health'] !== '' ? (int) $p['battery_health'] . '% (measured)' : null,
    'Warranty' => (int) ($p['warranty_months'] ?? 0) > 0 ? (int) $p['warranty_months'] . ' months' : null,
    'Included accessories' => $p['included_accessories'] ?? null,
    'Cosmetic condition' => $p['cosmetic_notes'] ?? null,
], fn ($v) => $v !== null && trim((string) $v) !== '');
$grade = $p['refurb_grade'] ?? null;
?>
<section class="rp" aria-labelledby="rp-h">
  <header class="rp-head">
    <span class="tag tag-refurb"><?= icon('recycle', 12) ?> Refurbished</span>
    <h2 id="rp-h" class="rp-title"><?= $grade ? 'Condition: <span class="grade grade-' . e(strtolower($grade)) . '">' . e($grade) . '</span>' : 'Refurbished item' ?></h2>
  </header>
  <?php if ($grade): ?><p class="rp-grade-txt"><?= e(refurb_grades()[$grade] ?? '') ?></p><?php else: ?><p class="rp-grade-txt">The condition grade for this unit has not been published yet — ask us for photos of the exact item before ordering.</p><?php endif; ?>
  <?php if ($rows): ?>
    <dl class="rp-list"><?php foreach ($rows as $k => $v): ?><div><dt><?= e($k) ?></dt><dd><?= nl2br(e((string) $v)) ?></dd></div><?php endforeach; ?></dl>
  <?php endif; ?>
  <?php if (!empty($p['refurb_description'])): ?><p class="rp-desc"><?= nl2br(e($p['refurb_description'])) ?></p><?php endif; ?>
  <?= \App\Core\View::partial('partials/grade-help', ['grade' => $grade]) ?>
  <p class="rp-more"><a href="/refurbished"><?= icon('recycle', 14) ?> Explore the Refurbished Universe</a></p>
</section>
