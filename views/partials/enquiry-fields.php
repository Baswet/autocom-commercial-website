<?php
$errors = $_SESSION['_errors'] ?? [];
$err = function (string $f) use ($errors): string {
    return isset($errors[$f]) ? '<p class="field-error" id="err-' . e($f) . '">' . e($errors[$f]) . '</p>' : '';
};
$aria = fn (string $f) => isset($errors[$f]) ? ' aria-invalid="true" aria-describedby="err-' . e($f) . '"' : '';
?>
<input type="hidden" name="_ts" value="<?= (int) $formStarted ?>">
<div class="hp" aria-hidden="true"><label for="website">Leave this field empty</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
<div class="field-row">
  <div class="field">
    <label for="f-name">Your name <span class="req" aria-hidden="true">*</span></label>
    <input id="f-name" name="name" type="text" required maxlength="120" autocomplete="name" value="<?= e(old('name')) ?>"<?= $aria('name') ?>>
    <?= $err('name') ?>
  </div>
  <div class="field">
    <label for="f-phone">Phone number <span class="req" aria-hidden="true">*</span></label>
    <input id="f-phone" name="phone" type="tel" required maxlength="20" autocomplete="tel" inputmode="tel" placeholder="07XX XXX XXX" value="<?= e(old('phone')) ?>"<?= $aria('phone') ?>>
    <?= $err('phone') ?>
  </div>
</div>
<div class="field">
  <label for="f-email">Email <span class="muted">(optional)</span></label>
  <input id="f-email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= e(old('email')) ?>"<?= $aria('email') ?>>
  <?= $err('email') ?>
</div>
