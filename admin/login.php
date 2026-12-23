<?php
require_once 'includes/db.php'; // sets the session cookie options, so it comes before session_start()
if (session_status() == PHP_SESSION_NONE) session_start();
require_once 'includes/functions.php';
require_once 'includes/i18n.php';
panel_lang_switch('login.php');

// If user is already logged in, redirect to the admin index page
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = __('Username and password are required.');
    } else {
        // Login by username only
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verify password using password_verify
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user['id'];
            $_SESSION["username"] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = __('Invalid login credentials.');
        }
    }
}
?>
<?php
$logo = $pdo->query("SELECT logo_bent_tech FROM company_info_common LIMIT 1")->fetchColumn();
if (!$logo || !is_file(__DIR__ . '/' . $logo)) $logo = '';
?>
<!DOCTYPE html>
<html lang="<?= panel_lang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title><?= __('Sign in') ?> | Gerçek Ýigit Admin</title>
    <?php if ($logo): ?><link rel="icon" href="<?php echo htmlspecialchars($logo); ?>"><?php endif; ?>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/admin.css?v=20261223c" rel="stylesheet">
</head>
<body>
<div class="login">
    <main class="login-panel">
        <nav class="login-lang" aria-label="<?= __('Panel language') ?>"><?php panel_lang_links('login.php'); ?></nav>
        <?php if ($logo): ?><img src="<?php echo htmlspecialchars($logo); ?>" alt=""><?php endif; ?>
        <h1>Gerçek Ýigit</h1>
        <p class="text-muted mb-4"><?= __('Sign in to manage the website.') ?></p>
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <form action="login.php" method="post">
            <div class="mb-3">
                <label class="form-label" for="username"><?= __('Username') ?></label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" autocomplete="username" autocapitalize="none" required <?php echo $error ? '' : 'autofocus'; ?>>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password"><?= __('Password') ?></label>
                <div class="password-field">
                    <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required <?php echo $error ? 'autofocus' : ''; ?>>
                    <button type="button" id="showPassword" aria-controls="password" hidden><?= __('Show') ?></button>
                </div>
            </div>
            <button class="btn btn-primary" type="submit"><?= __('Sign in') ?></button>
        </form>
    </main>
    <div class="login-photo" aria-hidden="true"></div>
</div>
<script>
const field = document.getElementById('password'), toggle = document.getElementById('showPassword');
toggle.hidden = false;
toggle.addEventListener('click', () => {
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    toggle.textContent = show ? '<?= __('Hide') ?>' : '<?= __('Show') ?>';
});
</script>
</body>
</html>
