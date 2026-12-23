<?php
// Panel language: English is the key, lang-ru.php holds the Russian text. Website content is never touched.
const PANEL_LANGS = ['en' => 'English', 'ru' => 'Русский'];

function panel_lang() {
    $lang = $_COOKIE['admin_lang'] ?? 'en';
    return is_string($lang) && isset(PANEL_LANGS[$lang]) ? $lang : 'en';
}

// The dictionary is ours, so the result is trusted HTML text.
function __($text) {
    static $words = null;
    $words ??= panel_lang() === 'en' ? [] : require __DIR__ . '/lang-' . panel_lang() . '.php';
    return $words[$text] ?? $text;
}

function panel_lang_switch($back) {
    $lang = $_GET['panel_lang'] ?? null;
    if (!is_string($lang) || !isset(PANEL_LANGS[$lang])) return;
    setcookie('admin_lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    header('Location: ' . $back);
    exit;
}

function panel_lang_links($url, $class = '') {
    foreach (PANEL_LANGS as $code => $name) {
        echo '<a class="', $class, '" href="', htmlspecialchars($url . (str_contains($url, '?') ? '&' : '?') . 'panel_lang=' . $code), '" lang="', $code, '"', $code === panel_lang() ? ' aria-current="true"' : '', '>', $name, '</a>';
    }
}
