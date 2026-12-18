<?php /** @var array $credits [file, creator, licence, url, platform] */ ?>
<div class="wrap narrow">
  <header class="page-head">
    <h1>Image credits</h1>
    <p class="muted">Our banners and adverts use these photographs. Some have had their background removed so the product can sit on a coloured panel; any image under a ShareAlike licence is shared under that same licence. Product photos on product pages carry their own credit under the gallery.</p>
  </header>
  <div class="table-wrap">
    <table class="spec-table">
      <thead><tr><th>Image</th><th>Photographer</th><th>Licence</th></tr></thead>
      <tbody>
        <?php foreach ($credits as [$file, $who, $lic, $url, $platform]): ?>
          <tr>
            <td><img src="/assets/banners/<?= e($file) ?>" alt="" width="64" height="64" loading="lazy" style="width:64px;height:64px;object-fit:contain;background:#f3f4f6;border-radius:8px"></td>
            <td><?php if ($url): ?><a href="<?= e($url) ?>" rel="noopener nofollow" target="_blank"><?= e($who) ?></a><?php else: ?><?= e($who) ?><?php endif; ?><br><small class="muted"><?= e($platform) ?></small></td>
            <td><?= e($lic) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
