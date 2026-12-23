<?php
require_once __DIR__ . '/../inc/functions.php';
require_once __DIR__ . '/../inc/contact-mailer.php';
require_once __DIR__ . '/../inc/visitor-stats.php';
$lang = get_lang();
$office_address = '1/2, 2127 (G. Kuliyev) St., Nurly Gadam Building, Ashgabat, Turkmenistan';
$office_maps_url = 'https://maps.app.goo.gl/FZgbxQoPjz5ViL2X7';
$office_map_embed = 'https://maps.google.com/maps?q=37.946762%2C58.441262&z=18&t=k&output=embed';

// Ensure session and CSRF token for form protection
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        $_SESSION['csrf_token'] = sha1(uniqid('', true));
    }
}

if (!isset($pdo)) {
    @include_once __DIR__ . '/../admin/includes/db.php';
}

// Keep the existing admin map setting available; the supplied office pin is the default.
if (isset($pdo)) {
    try {
        $configured_map = $pdo->query('SELECT map_embed_src FROM contact_settings ORDER BY id ASC LIMIT 1')->fetchColumn();
        if (is_string($configured_map) && filter_var($configured_map, FILTER_VALIDATE_URL)) {
            $map_parts = parse_url($configured_map);
            if (($map_parts['scheme'] ?? '') === 'https'
                && preg_match('/(^|\\.)google\\.com$/i', $map_parts['host'] ?? '')
                && str_starts_with($map_parts['path'] ?? '', '/maps')) {
                $office_map_embed = $configured_map;
            }
        }
    } catch (Exception $e) { /* Use the supplied office pin. */ }
}

$contact_status = null; // ['type'=>'success'|'danger','msg'=>string]
$contact_success = false;
$redirect_after_seconds = 10;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $contact_status = ['type' => 'danger', 'msg' => t('invalid_csrf')];
    } else {
        // sanitize inputs
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $project = trim($_POST['project'] ?? '');
        $subject = 'Gerçek Ýigit — '.t('contact_us');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $contact_status = ['type' => 'danger', 'msg' => t('fill_required_fields')];
        } else {
            try {
                contact_send_message(contact_mail_settings($pdo ?? null), [
                    'name'=>$name, 'email'=>$email, 'phone'=>$phone,
                    'project'=>$project, 'subject'=>$subject, 'message'=>$message,
                ], ['name'=>t('name'), 'email'=>t('email'), 'phone'=>t('phone'), 'project'=>t('project')]);
                $contact_status = ['type' => 'success', 'msg' => t('email_sent_success')];
                $contact_success = true;
                stats_record($pdo ?? null, 'contact', 'contact');
            } catch (Throwable $e) {
                error_log('Contact form delivery failed: ' . $e->getMessage());
                $contact_status = ['type' => 'danger', 'msg' => t('email_send_failed')];
            }
        }
    }
}

// include header after processing so we can show messages in page
require_once __DIR__ . '/../header.php';
?><div class="contact-page"><div class="p-contact-intro"><?php page_intro(t('contact_us'),t('contact'),ui('contact_desc')); ?></div>
<section class="h-shell p-contact"><div class="p-contact-info">
 <div class="p-office-location-card">
  <div class="contact-office-address">
   <h2><?= e(t('head_office')) ?></h2>
   <address><?= e($office_address) ?></address>
   <a class="contact-directions" href="<?= e($office_maps_url) ?>" target="_blank" rel="noopener noreferrer"><?= e(t('find_a_location')) ?><?= huge_icon('arrow-up-right') ?></a>
  </div>
  <iframe src="<?= e($office_map_embed) ?>" title="<?= e(t('head_office') . ' — Google Maps') ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
  <a class="contact-office-email" href="mailto:<?= e($common_email) ?>"><?= huge_icon('mail') ?><span><?= e($common_email) ?></span><?= huge_icon('arrow-up-right') ?></a>
 </div>
 <?php if($secondary_email && $secondary_email!==$common_email): ?><a class="p-contact-secondary" href="mailto:<?= e($secondary_email) ?>"><?= e($secondary_email) ?></a><?php endif; ?>
 <?php if($common_phone): ?><a class="p-contact-secondary" href="tel:<?= e(preg_replace('/[^+0-9]/','',$common_phone)) ?>"><?= e($common_phone) ?></a><?php endif; ?>
</div><div class="p-contact-form"><h2><?= e(ui('write_us')) ?></h2><p class="p-form-note"><?= e(ui('form_note')) ?></p>
 <?php if($contact_status): ?><div class="p-notice<?= $contact_success?'':' p-notice-error' ?>" role="<?= $contact_success?'status':'alert' ?>"><?= e($contact_status['msg']) ?></div><?php endif; ?>
 <?php if(!$contact_success): ?><form method="post" action="index.php?page=contact#contact-form" id="contact-form"><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>"><div class="p-form-grid">
 <?php foreach(['name'=>'text','email'=>'email','phone'=>'tel'] as $field=>$type): ?><div class="p-field"><label for="contact-<?= $field ?>"><?= e(t($field)) ?><?= in_array($field,['name','email'])?' *':'' ?></label><input id="contact-<?= $field ?>" name="<?= $field ?>" type="<?= $type ?>" value="<?= e($_POST[$field] ?? '') ?>" autocomplete="<?= $field==='phone'?'tel':$field ?>"<?= in_array($field,['name','email'])?' required':'' ?>></div><?php endforeach; ?>
 <div class="p-field"><label for="contact-project"><?= e(t('project')) ?></label><input name="project" id="contact-project" list="contact-sectors" value="<?= e($_POST['project'] ?? '') ?>"><datalist id="contact-sectors"><?php foreach([2,3,1] as $sector_id):$sector=sector_data($sector_id); ?><option value="<?= e($sector['title']) ?>"><?php endforeach; ?></datalist></div>
 <div class="p-field p-field-wide"><label for="contact-message"><?= e(t('message')) ?> *</label><textarea id="contact-message" name="message" rows="3" required><?= e($_POST['message'] ?? '') ?></textarea></div></div><button class="h-button p-form-submit" type="submit"><?= e(t('send_message')) ?><span class="h-button-arrow"><?= huge_icon('arrow-up-right') ?></span></button></form><?php endif; ?>
</div></section></div>
