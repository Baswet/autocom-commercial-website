<?php $meta = ['title' => ($title ?? 'Error') . ' | ' . brand_name(), 'noindex' => true]; ?>
<div class="container">
  <div class="empty-state error-state">
    <p class="error-code"><?= (int) ($code ?? 500) ?></p>
    <h1><?= e($title ?? 'Something went wrong') ?></h1>
    <p class="muted"><?= e($message ?? '') ?></p>
    <div class="empty-actions">
      <a class="btn btn-primary" href="/">Go to homepage</a>
      <a class="btn btn-ghost" href="/shop">Browse products</a>
    </div>
    <form class="header-search error-search" action="/shop" method="get" role="search">
      <label class="sr-only" for="err-search">Search products</label><?= icon('search', 18) ?>
      <input id="err-search" type="search" name="q" placeholder="Search products" maxlength="80">
    </form>
  </div>
</div>
