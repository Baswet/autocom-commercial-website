<div class="container narrow">
  <?= \App\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => [['Home', '/'], ['Privacy notice', null]]]) ?>
  <h1>Privacy notice</h1>
  <?php if (!is_prod()): ?><p><span class="tag-unverified">Draft for owner and legal review (Kenya Data Protection Act, 2019)</span></p><?php endif; ?>
  <div class="prose">
    <p><?= e(biz('legal_name') ?: brand_name()) ?> (“we”) collects the information you choose to send through this website’s enquiry and quotation forms: your name, phone number, optional email address, the products you ask about and your message.</p>
    <h2>Why we use it</h2>
    <p>We use it only to respond to your enquiry or quotation request and to keep a record of our conversation with you. We do not sell your information or use it for unrelated marketing.</p>
    <h2>How long we keep it</h2>
    <p>Enquiries are kept for as long as needed to serve you and for our business records, after which they are deleted.</p>
    <h2>Who can see it</h2>
    <p>Only authorised <?= e(brand_name()) ?> staff can view enquiries, through a password-protected administration area.</p>
    <h2>Cookies</h2>
    <p>This website uses a single essential session cookie so forms and your quotation list work. It does not use advertising or tracking cookies.</p>
    <h2>Your rights</h2>
    <p>You can ask us to show, correct or delete the information you sent us<?= biz('email') ? ' by emailing <a href="mailto:' . e(biz('email')) . '">' . e(biz('email')) . '</a>' : ' through our <a href="/contact">contact page</a>' ?>.</p>
  </div>
</div>
