<?php
$errors = $_SESSION['_errors'] ?? [];
$v = fn (string $k) => old($k, (string) ($p[$k] ?? ''));
$action = $p['id'] ? '/admin/products/' . (int) $p['id'] . '/edit' : '/admin/products/new';
$inv = fn (string $k) => isset($errors[$k]) ? ' aria-invalid="true"' : '';
?>
<header class="admin-head">
  <h1><?= $p['id'] ? 'Edit product' : 'New product' ?></h1>
  <div class="admin-actions">
    <?php if ($p['id'] && $p['status'] === 'published'): ?><a class="btn btn-ghost" href="/product/<?= e($p['slug']) ?>" target="_blank" rel="noopener"><?= icon('eye', 16) ?> View on site</a><?php endif; ?>
    <a class="btn btn-ghost" href="/admin/products">Back to products</a>
  </div>
</header>

<?php if (!empty($p['is_demo'])): ?>
  <div class="alert alert-warn" role="note"><strong>Demo product.</strong> This fictional record exists only to preview the design and never appears on the live site.</div>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" class="product-form">
  <?= csrf_field() ?>
  <div class="form-grid">
    <div class="form-main">
      <section class="card">
        <h2 class="h3">Basic details</h2>
        <div class="field"><label for="name">Product name *</label><input id="name" name="name" required maxlength="200" value="<?= e($v('name')) ?>"<?= $inv('name') ?>></div>
        <div class="field-row">
          <div class="field"><label for="brand">Brand</label><input id="brand" name="brand" maxlength="100" value="<?= e($v('brand')) ?>" list="brand-list"></div>
          <div class="field"><label for="model">Model</label><input id="model" name="model" maxlength="120" value="<?= e($v('model')) ?>"></div>
          <div class="field"><label for="sku">SKU / code</label><input id="sku" name="sku" maxlength="80" value="<?= e($v('sku')) ?>"></div>
        </div>
        <div class="field"><label for="short_description">Short description <span class="muted">(shown near the price)</span></label><textarea id="short_description" name="short_description" rows="2" maxlength="400"><?= e($v('short_description')) ?></textarea></div>
        <div class="field"><label for="specs">Key specifications <span class="muted">(one per line, “Label: value”)</span></label><textarea id="specs" name="specs" rows="7" maxlength="10000" placeholder="Processor: Intel Core i5 (8th gen)&#10;Memory: 8GB&#10;Storage: 256GB SSD"><?= e($v('specs')) ?></textarea></div>
        <div class="field"><label for="description">Full description</label><textarea id="description" name="description" rows="6" maxlength="20000"><?= e($v('description')) ?></textarea></div>
        <div class="field"><label for="warranty">Warranty <span class="muted">(only if confirmed)</span></label><textarea id="warranty" name="warranty" rows="2" maxlength="2000"><?= e($v('warranty')) ?></textarea></div>
      </section>

      <section class="card" id="images">
        <h2 class="h3">Photos</h2>
        <p class="tiny muted">JPG, PNG or WebP, up to 5 MB each, at least 200px. Photos are resized and converted automatically. Use photos of the actual product — never a different model.</p>
        <div class="field"><label for="images-input">Add photos</label><input id="images-input" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
      </section>
    </div>

    <aside class="form-side">
      <section class="card">
        <h2 class="h3">Publishing</h2>
        <div class="field"><label for="status">Status</label>
          <select id="status" name="status"><?php foreach (['draft' => 'Draft (hidden)', 'published' => 'Published (visible)', 'archived' => 'Archived (hidden)'] as $k => $l): ?><option value="<?= $k ?>"<?= $v('status') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="category_id">Category</label>
          <select id="category_id" name="category_id"><option value="">— None —</option><?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>"<?= (string) $v('category_id') === (string) $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?><?= $c['is_published'] ? '' : ' (unpublished)' ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="listing_type">Listing type</label>
          <select id="listing_type" name="listing_type"><?php foreach (['stock' => 'In our shop (confirmed stock)', 'catalogue' => 'Catalogue (order on request)'] as $k => $l): ?><option value="<?= $k ?>"<?= ($v('listing_type') ?: 'stock') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
          <p class="tiny muted">Catalogue listings show “confirmed when you order” for price and stock.</p></div>
        <div class="field"><label for="item_condition">Condition</label>
          <select id="item_condition" name="item_condition"><?php foreach (['New', 'Refurbished', 'Ex-UK / Used'] as $k): ?><option<?= ($v('item_condition') ?: 'New') === $k ? ' selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></div>
        <label class="check"><input type="checkbox" name="is_featured" value="1"<?= $v('is_featured') ? ' checked' : '' ?>> Featured on homepage</label>
        <label class="check"><input type="checkbox" name="is_new" value="1"<?= $v('is_new') ? ' checked' : '' ?>> Show in New arrivals</label>
        <?php if (!empty($p['is_demo'])): ?><label class="check"><input type="checkbox" name="clear_demo" value="1"> This is now a real, verified product</label><?php endif; ?>
      </section>
      <section class="card">
        <h2 class="h3">Price &amp; stock</h2>
        <div class="field"><label for="price">Price (KES) <span class="muted">— leave empty for “Price on request”</span></label><input id="price" name="price" inputmode="decimal" value="<?= e($v('price')) ?>"<?= $inv('price') ?>></div>
        <fieldset class="field"><legend>Indicative market price <span class="muted">— shown only while the AutoCom price above is empty, labelled “Indicative market price”</span></legend>
          <div class="field"><label for="market_price">Researched price (KES)</label><input id="market_price" name="market_price" inputmode="decimal" value="<?= e($v('market_price')) ?>"<?= $inv('market_price') ?>></div>
          <div class="field"><label for="market_price_source">Source (retailer)</label><input id="market_price_source" name="market_price_source" maxlength="190" value="<?= e($v('market_price_source')) ?>"></div>
          <div class="field"><label for="market_price_url">Source link</label><input id="market_price_url" name="market_price_url" maxlength="500" value="<?= e($v('market_price_url')) ?>"></div>
          <div class="field"><label for="market_price_date">Research date (YYYY-MM-DD)</label><input id="market_price_date" name="market_price_date" maxlength="10" value="<?= e($v('market_price_date')) ?>"></div>
        </fieldset>
        <div class="field"><label for="availability">Availability</label>
          <select id="availability" name="availability"><?php foreach (availability_options() as $k => $l): ?><option value="<?= $k ?>"<?= $v('availability') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="stock_qty">Units in stock <span class="muted">(optional)</span></label><input id="stock_qty" name="stock_qty" inputmode="numeric" maxlength="6" value="<?= e($v('stock_qty')) ?>">
          <small class="muted">Leave empty if you don’t count stock. When filled, the site shows “N items in stock”, limits the cart to it, marks the item out of stock at 0 and takes units off when an order is placed.</small></div>
      </section>
      <section class="card" id="refurb-details">
        <h2 class="h3">Refurbished details</h2>
        <p class="tiny muted">Used only when Condition is “Refurbished”. Such products appear automatically in the Refurbished Universe. Fill in only what has been checked — empty fields are not shown to customers.</p>
        <div class="field"><label for="refurb_grade">Condition grade</label>
          <select id="refurb_grade" name="refurb_grade"><option value="">— Not graded yet —</option><?php foreach (refurb_grades() as $g => $txt): ?><option value="<?= e($g) ?>"<?= $v('refurb_grade') === $g ? ' selected' : '' ?>><?= e($g) ?> — <?= e($txt) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="refurb_dept">Refurbished collection</label>
          <select id="refurb_dept" name="refurb_dept"><option value="">Automatic (from the category)</option><?php foreach (refurb_collections() as $k => $c): ?><option value="<?= e($k) ?>"<?= $v('refurb_dept') === $k ? ' selected' : '' ?>><?= e($c['label']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="inspection_status">Inspection / testing status</label><input id="inspection_status" name="inspection_status" maxlength="190" value="<?= e($v('inspection_status')) ?>" placeholder="e.g. Tested by AutoCom: screen, keyboard, ports, Wi-Fi"></div>
        <div class="field"><label for="battery_health">Battery health (%)</label><input id="battery_health" name="battery_health" inputmode="numeric" maxlength="3" value="<?= e($v('battery_health')) ?>" placeholder="measured value only"></div>
        <div class="field"><label for="warranty_months">Warranty (months)</label><input id="warranty_months" name="warranty_months" inputmode="numeric" maxlength="3" value="<?= e($v('warranty_months')) ?>" placeholder="only if provided"></div>
        <div class="field"><label for="included_accessories">Included accessories</label><textarea id="included_accessories" name="included_accessories" rows="2" maxlength="1000" placeholder="e.g. Original 65W charger (original); USB-C cable (compatible)"><?= e($v('included_accessories')) ?></textarea></div>
        <div class="field"><label for="cosmetic_notes">Cosmetic condition notes</label><textarea id="cosmetic_notes" name="cosmetic_notes" rows="2" maxlength="1000"><?= e($v('cosmetic_notes')) ?></textarea></div>
        <div class="field"><label for="refurb_description">Refurbishment description</label><textarea id="refurb_description" name="refurb_description" rows="3" maxlength="2000"><?= e($v('refurb_description')) ?></textarea></div>
      </section>
      <section class="card">
        <h2 class="h3">Search &amp; SEO</h2>
        <div class="field"><label for="keywords">Search keywords</label><input id="keywords" name="keywords" maxlength="400" value="<?= e($v('keywords')) ?>" placeholder="e.g. elitebook, ultrabook, refurbished"></div>
        <div class="field"><label for="slug">URL slug</label><input id="slug" name="slug" maxlength="220" value="<?= e($v('slug')) ?>" placeholder="generated from name"></div>
        <div class="field"><label for="seo_title">Page title</label><input id="seo_title" name="seo_title" maxlength="160" value="<?= e($v('seo_title')) ?>"></div>
        <div class="field"><label for="seo_description">Meta description</label><textarea id="seo_description" name="seo_description" rows="2" maxlength="300"><?= e($v('seo_description')) ?></textarea></div>
      </section>
      <section class="card">
        <h2 class="h3">Source notes <span class="muted">(internal)</span></h2>
        <div class="field"><label for="source_notes" class="sr-only">Source notes</label><textarea id="source_notes" name="source_notes" rows="3" maxlength="2000" placeholder="Where these details came from, who confirmed them"><?= e($v('source_notes')) ?></textarea></div>
      </section>
      <button class="btn btn-primary btn-lg btn-block" type="submit">Save product</button>
    </aside>
  </div>
</form>

<?php if ($images): ?>
<section class="card">
  <h2 class="h3">Current photos</h2>
  <form method="post" action="/admin/products/<?= (int) $p['id'] ?>/images">
    <?= csrf_field() ?>
    <ul class="image-admin">
      <?php foreach ($images as $img): ?>
        <li>
          <img src="/<?= e($img['path_small']) ?>" alt="" width="140" height="140">
          <label class="tiny" for="alt-<?= (int) $img['id'] ?>">Alt text</label>
          <input id="alt-<?= (int) $img['id'] ?>" name="alt[<?= (int) $img['id'] ?>]" value="<?= e($img['alt_text']) ?>" maxlength="250">
          <label class="tiny" for="ord-<?= (int) $img['id'] ?>">Order</label>
          <input id="ord-<?= (int) $img['id'] ?>" name="order[<?= (int) $img['id'] ?>]" type="number" value="<?= (int) $img['sort_order'] ?>" min="0" max="99">
          <button class="btn btn-ghost btn-sm" type="submit" name="delete" value="<?= (int) $img['id'] ?>" data-confirm="Delete this photo?"><?= icon('trash', 14) ?> Delete</button>
        </li>
      <?php endforeach; ?>
    </ul>
    <button class="btn btn-ghost" type="submit">Save photo details</button>
  </form>
</section>
<?php endif; ?>
