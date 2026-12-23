<?php
if (!function_exists('check_auth')) {
    function check_auth() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION["user_id"])) {
            header("Location: login.php");
            exit;
        }
    }
}

if (!function_exists('get_languages')) {
    function get_languages($pdo) {
        $stmt = $pdo->query("SELECT id, name, code FROM languages");
        return $stmt->fetchAll();
    }
}

if (!function_exists('get_current_lang_id')) {
    function get_current_lang_id($pdo) {
        // Default to 'en' if not set
        $lang_code = $_SESSION['lang_code'] ?? 'en';
        $stmt = $pdo->prepare("SELECT id FROM languages WHERE code = ?");
        $stmt->execute([$lang_code]);
        $lang = $stmt->fetch();
        return $lang['id'] ?? 1; // Default to ID 1 (English)
    }
}

if (!function_exists('set_language')) {
    function set_language($code) {
        $_SESSION['lang_code'] = $code;
    }
}

// Upload helpers
if (!function_exists('sanitize_basename')) {
    function sanitize_basename($name) {
        $base = basename($name);
        // allow letters, numbers, dot, dash, underscore
        $base = preg_replace('/[^A-Za-z0-9._-]/', '_', $base);
        return $base;
    }
}

if (!function_exists('save_uploaded_file')) {
    /**
     * Save an uploaded file with basic validation
     * @param array $file $_FILES[...] entry
     * @param string $targetDir Directory relative to admin root, e.g., "uploads/partners/"
     * @param array $allowedExts e.g., ['jpg','jpeg','png','gif','webp']
     * @param int $maxBytes Maximum file size in bytes
     * @return string|false Relative saved path or false on failure
     */
    function save_uploaded_file(array $file, $targetDir, array $allowedExts, $maxBytes = 5242880) {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) return false;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) return false;
        if (!is_dir($targetDir)) {
            // create with safer permissions than 0777
            mkdir($targetDir, 0755, true);
        }
        if (!isset($file['size']) || $file['size'] > $maxBytes) return false;
        $safeName = sanitize_basename($file['name']);
        $filename = uniqid('', true) . '_' . $safeName;
        $targetFile = rtrim($targetDir, '/\\') . '/' . $filename;
        // Optional: verify mime
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            $imageMimes = ['image/jpeg','image/png','image/gif','image/webp'];
            $pdfMimes = ['application/pdf'];
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                if (!in_array($mime, $imageMimes, true)) return false;
            } elseif ($ext === 'pdf') {
                if (!in_array($mime, $pdfMimes, true)) return false;
            }
        }
        return move_uploaded_file($file['tmp_name'], $targetFile) ? $targetFile : false;
    }
}

if (!function_exists('image_to_webp')) {
    // Makes a WebP copy (at most 1600 px) and a small "-thumb.webp" next to the picture, using the
    // server's ImageMagick. Returns the new path, or the original path when the conversion fails.
    function image_to_webp($path) {
        $base = preg_replace('/\.\w+$/', '', $path);
        $from = escapeshellarg($path . '[0]');
        foreach (['-thumb.webp' => '640x640>', '.webp' => '1600x1600>'] as $ending => $size) {
            $new = $base . $ending;
            if ($new === $path) $new = $base . '-web.webp';
            exec('convert ' . $from . ' -auto-orient -resize ' . escapeshellarg($size) . ' -strip -quality 82 ' . escapeshellarg($new) . ' 2>&1', $output, $failed);
            if ($failed || !is_file($new) || !filesize($new)) {
                error_log('WebP conversion failed: ' . implode(' ', $output));
                return $path;
            }
        }
        return $new;
    }

    function image_thumb($path) {
        $thumb = preg_replace('/(-web)?\.webp$/', '-thumb.webp', $path);
        return is_file($thumb) ? $thumb : $path;
    }
}
