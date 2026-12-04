<?php
// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') !== false ? getenv('DB_USER') : null);
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : null);
define('DB_NAME', getenv('DB_NAME') ?: 'school_lms');
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// App settings
define('APP_NAME', 'School LMS');

function detectAppBasePath() {
    $documentRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $appRoot = str_replace('\\', '/', dirname(__DIR__));

    if ($documentRoot !== '' && strpos($appRoot, $documentRoot) === 0) {
        $relativePath = substr($appRoot, strlen($documentRoot));
        $relativePath = trim($relativePath, '/');
        return $relativePath !== '' ? '/' . $relativePath : '';
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if ($scriptName !== '') {
        $path = trim(dirname($scriptName), '/');
        return $path !== '' ? '/' . $path : '';
    }

    return '';
}

$basePath = detectAppBasePath();
$configuredAppUrl = getenv('APP_URL');
if ($configuredAppUrl === false || $configuredAppUrl === '') {
    if (APP_ENV === 'production') {
        error_log('APP_URL must be configured in production.');
        http_response_code(500);
        exit('Application configuration is incomplete.');
    }

    $scheme = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/\A[a-z0-9.-]+(?::[0-9]{1,5})?\z/i', $host)) {
        $host = 'localhost';
    }
    $configuredAppUrl = $scheme . '://' . $host . $basePath;
}

$parsedAppUrl = parse_url($configuredAppUrl);
if ($parsedAppUrl === false || empty($parsedAppUrl['scheme']) || empty($parsedAppUrl['host']) ||
    !in_array(strtolower($parsedAppUrl['scheme']), ['http', 'https'], true) ||
    isset($parsedAppUrl['user']) || isset($parsedAppUrl['pass']) || isset($parsedAppUrl['query']) || isset($parsedAppUrl['fragment'])) {
    error_log('APP_URL must be an absolute http or https URL without credentials, query, or fragment.');
    http_response_code(500);
    exit('Application configuration is incomplete.');
}
define('APP_URL', rtrim($configuredAppUrl, '/'));

define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('PHOTO_PATH', UPLOAD_PATH . 'photos/');
define('LOGO_PATH', UPLOAD_PATH . 'logos/');

// Session
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $parsedAppUrl['path'] ?? '/',
        'secure' => strtolower($parsedAppUrl['scheme']) === 'https',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
}

function verifyCsrfToken(): void {
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !is_string($sessionToken) ||
        $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        exit('This form expired or could not be verified. Reload the page and try again.');
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verifyCsrfToken();
}

// Database connection with prepared statements support
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        if (DB_USER === null || DB_PASS === null || DB_USER === '' ||
            (APP_ENV === 'production' && DB_PASS === '')) {
            error_log('Database credentials are not configured securely.');
            http_response_code(500);
            exit('Application database configuration is incomplete.');
        }
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('The application could not connect to its database.');
        }
    }
    return $pdo;
}

// Helper functions
function sanitize($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(APP_URL . '/index.php');
    }
}

function requireRole($roles) {
    requireLogin();
    if (!is_array($roles)) $roles = [$roles];
    if (!in_array($_SESSION['role'] ?? '', $roles)) {
        redirect(APP_URL . '/index.php?error=unauthorized');
    }
}

function calculateAge($dob) {
    if (empty($dob)) return null;
    $birth = new DateTime($dob);
    $today = new DateTime();
    return $today->diff($birth)->y;
}

function getGradeRemark($total) {
    $score = (int)$total;
    if ($score < 0) $score = 0;
    if ($score > 100) $score = 100;
    if ($score >= 90) return ['grade' => 'A1', 'remark' => 'EXCELLENT', 'aggregate' => 1];
    if ($score >= 80) return ['grade' => 'B2', 'remark' => 'VERY GOOD', 'aggregate' => 2];
    if ($score >= 75) return ['grade' => 'B3', 'remark' => 'GOOD', 'aggregate' => 3];
    if ($score >= 70) return ['grade' => 'C4', 'remark' => 'CREDIT', 'aggregate' => 4];
    if ($score >= 65) return ['grade' => 'C5', 'remark' => 'CREDIT', 'aggregate' => 5];
    if ($score >= 60) return ['grade' => 'C6', 'remark' => 'CREDIT', 'aggregate' => 6];
    if ($score >= 55) return ['grade' => 'D7', 'remark' => 'PASS', 'aggregate' => 7];
    if ($score >= 50) return ['grade' => 'E8', 'remark' => 'PASS', 'aggregate' => 8];
    return ['grade' => 'F9', 'remark' => 'FAIL', 'aggregate' => 9];
}

function flash($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function getSecurityQuestions() {
    return [
        'What is your mother\'s maiden name?',
        'What was the name of your first pet?',
        'What is the name of your first school?',
        'In which city were you born?',
        'What is your favourite meal?',
        'What is the name of your best friend?',
    ];
}

function uploadFile($file, $subdir = 'photos') {
    if ($file === null || !is_array($file)) return null;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? null) !== UPLOAD_ERR_OK || empty($file['tmp_name']) ||
        !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The image upload could not be completed.');
    }
    if (($file['size'] ?? 0) <= 0 || $file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Images must be no larger than 5 MB.');
    }
    if ($subdir !== 'photos') {
        throw new InvalidArgumentException('Unsupported upload directory.');
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $imageInfo = getimagesize($file['tmp_name']);
    if (!isset($allowed[$mime]) || $imageInfo === false || $imageInfo['mime'] !== $mime) {
        throw new RuntimeException('Upload a valid JPEG, PNG, or WebP image.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $destDir = UPLOAD_PATH . $subdir . '/';
    if (!is_dir($destDir) && !mkdir($destDir, 0750, true) && !is_dir($destDir)) {
        throw new RuntimeException('The image upload directory is unavailable.');
    }
    $dest = $destDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('The uploaded image could not be saved.');
    }
    return $subdir . '/' . $filename;
}
?>