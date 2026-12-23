<?php
require_once __DIR__ . '/../includes/db.php';
if (session_status() == PHP_SESSION_NONE) session_start();

$user_id = $_SESSION['user_id'] ?? 0;
if (!$user_id) {
    $loginUrl = 'login.php';
    if (!headers_sent()) {
        header("Location: " . $loginUrl);
        exit;
    } else {
        echo '<script>window.location.href = "' . $loginUrl . '";</script>';
        exit;
    }
}

// Kullanıcı bilgilerini çek
$stmt = $pdo->prepare("SELECT username, email, image FROM users WHERE id=? LIMIT 1");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $old_image = $user['image'] ?? '';
    $target_dir = "uploads/users/";
    $image = $old_image;

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $saved = save_uploaded_file($_FILES["image"], $target_dir, $allowed, 5*1024*1024);
        if ($saved) {
            if (!empty($old_image) && $old_image !== $saved && is_file($old_image)) { @unlink($old_image); }
            $image = $saved; 
        }
    }

    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, password=?, image=?, updated_at=NOW() WHERE id=?");
        $result = $stmt->execute([$username, $email, $hashed_password, $image, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, email=?, image=?, updated_at=NOW() WHERE id=?");
        $result = $stmt->execute([$username, $email, $image, $user_id]);
    }

    if ($result) {
        session_destroy();
        $redir = './login.php';
        if (!headers_sent()) {
            header("Location: " . $redir);
            exit;
        } else {
            echo '<script>window.location.href = "' . $redir . '";</script>';
            exit;
        }
    } else {
        $message = "<div class='alert alert-danger'>" . __('Error updating profile.') . "</div>";
    }
}
?>
<div class="row"><div class="col-lg-7">
    <?php if ($message) echo $message; ?>
    <form method="POST" enctype="multipart/form-data" class="card">
        <div class="card-body">
            <?php if (!empty($user['image']) && is_file(__DIR__ . '/../' . $user['image'])): ?>
                <img src="<?php echo htmlspecialchars($user['image']); ?>" class="avatar mb-3" style="width:72px;height:72px" alt="<?= __('Your current picture') ?>">
            <?php endif; ?>
            <div class="mb-3">
                <label for="username" class="form-label"><?= __('Username') ?></label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" autocomplete="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label"><?= __('E-mail') ?></label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label"><?= __('New password') ?></label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" aria-describedby="passwordHint">
                <div class="form-text" id="passwordHint"><?= __('Leave empty to keep the current one.') ?></div>
            </div>
            <div class="mb-4">
                <label for="image" class="form-label"><?= __('Picture') ?></label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary"><?= __('Save and sign in again') ?></button>
        </div>
    </form>
</div></div>
