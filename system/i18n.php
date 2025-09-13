<?php
// Simple i18n translation helper
require_once __DIR__ . '/db.php';
use App\System\DB;

function t($key, $lang = null) {
    if ($lang === null) {
        $lang = $_SESSION['lang'] ?? 'en';
    }
    // Try DB translation first
    $row = DB::fetch('SELECT value FROM translations WHERE lang_code = ? AND tkey = ?', [$lang, $key]);
    if ($row && !empty($row['value'])) {
        return $row['value'];
    }
    // Fallback to static array
    static $dict = [
        'en' => [
            'welcome' => 'Welcome',
            'login' => 'Login',
            'logout' => 'Logout',
            'register' => 'Register',
            'profile' => 'Profile',
            'admin' => 'Admin',
            'forbidden' => 'Forbidden',
        ],
        'dv' => [
            'welcome' => 'ވެލްކޮމް',
            'login' => 'ލޮގިން',
            'logout' => 'ލޮގު އައިޓް',
            'register' => 'ރެޖިސްޓަރ',
            'profile' => 'ޕްރޮފައިލް',
            'admin' => 'އެޑްމިން',
            'forbidden' => 'ފޯރބިޑެން',
        ],
        'es' => [
            'welcome' => 'Bienvenido',
            'login' => 'Iniciar sesión',
            'logout' => 'Cerrar sesión',
            'register' => 'Registrarse',
            'profile' => 'Perfil',
            'admin' => 'Administrador',
            'forbidden' => 'Prohibido',
        ],
    ];
    return $dict[$lang][$key] ?? $key;
}
