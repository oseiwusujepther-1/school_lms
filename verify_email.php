<?php
require_once __DIR__ . '/includes/config.php';

$pdo = getDB();
$error = '';
$notice = $_SESSION['teacher_verification_notice'] ?? null;
unset($_SESSION['teacher_verification_notice']);
$username = trim($_POST['username'] ?? ($_SESSION['pending_teacher_username'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'verify';

    if ($username === '') {
        $error = 'Enter the username used during registration.';
    } elseif ($action === 'resend') {
        $stmt = $pdo->prepare("SELECT id, email, email_verified, email_verification_sent_at FROM users WHERE username = ? AND role = 'teacher' LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && !(int)$user['email_verified']) {
            $sentAt = $user['email_verification_sent_at'] ? strtotime($user['email_verification_sent_at'] . ' UTC') : 0;
            if ($sentAt && time() - $sentAt < 60) {
                $error = 'Please wait one minute between code requests.';
            } else {
                $code = (string)random_int(100000, 999999);
                $expiresAt = gmdate('Y-m-d H:i:s', time() + 600);
                $update = $pdo->prepare("UPDATE users
                    SET email_verification_code_hash = ?, email_verification_expires_at = ?,
                        email_verification_attempts = 0, email_verification_sent_at = UTC_TIMESTAMP()
                    WHERE id = ? AND email_verified = 0");
                $update->execute([password_hash($code, PASSWORD_DEFAULT), $expiresAt, $user['id']]);

                if ($update->rowCount() && sendTeacherVerificationCode($user['email'], $code)) {
                    $notice = ['message' => 'A new verification code has been sent to your registered email.', 'type' => 'success'];
                } else {
                    $error = 'The verification email could not be sent. Check the email settings and try again later.';
                }
            }
        } else {
            $notice = ['message' => 'If this username belongs to an unverified teacher account, a new code has been sent.', 'type' => 'success'];
        }
    } else {
        $code = trim($_POST['code'] ?? '');
        if (!preg_match('/^\d{6}$/', $code)) {
            $error = 'Enter the six-digit code from your email.';
        } else {
            $stmt = $pdo->prepare("SELECT id, email_verification_code_hash, email_verification_expires_at, email_verification_attempts, email_verified
                FROM users WHERE username = ? AND role = 'teacher' LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user || (int)$user['email_verified']) {
                $error = 'This account does not need email verification.';
            } elseif ((int)$user['email_verification_attempts'] >= 5) {
                $error = 'Too many incorrect attempts. Request a new code to continue.';
            } elseif (
                empty($user['email_verification_code_hash']) ||
                empty($user['email_verification_expires_at']) ||
                strtotime($user['email_verification_expires_at'] . ' UTC') < time()
            ) {
                $error = 'This code has expired. Request a new code to continue.';
            } elseif (!password_verify($code, $user['email_verification_code_hash'])) {
                $pdo->prepare("UPDATE users SET email_verification_attempts = email_verification_attempts + 1
                    WHERE id = ? AND email_verified = 0 AND email_verification_attempts < 5")
                    ->execute([$user['id']]);
                $error = 'The verification code is incorrect.';
            } else {
                $update = $pdo->prepare("UPDATE users SET email_verified = 1, email_verification_code_hash = NULL,
                    email_verification_expires_at = NULL, email_verification_attempts = 0, email_verification_sent_at = NULL
                    WHERE id = ? AND email_verified = 0 AND email_verification_code_hash = ?
                        AND email_verification_expires_at >= UTC_TIMESTAMP() AND email_verification_attempts < 5");
                $update->execute([$user['id'], $user['email_verification_code_hash']]);

                if ($update->rowCount()) {
                    unset($_SESSION['pending_teacher_username']);
                    $notice = [
                        'message' => 'Email verified. Your account is pending administrator approval; you can log in once approved.',
                        'type' => 'success'
                    ];
                    $username = '';
                } else {
                    $error = 'Email verification could not be completed. Please try again.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Teacher Email | School LMS</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="main-content" style="max-width:520px; margin:2rem auto; position:relative; z-index:2;">
    <div class="card">
        <h2>Verify your email</h2>
        <p>Enter the username you registered with and the six-digit code sent to your email. Codes expire after 10 minutes.</p>

        <?php if ($error): ?>
            <div class="flash-message flash-error"><?= sanitize($error) ?></div>
        <?php endif; ?>
        <?php if ($notice): ?>
            <div class="flash-message flash-<?= sanitize($notice['type']) ?>"><?= sanitize($notice['message']) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="required">Username</label>
                <input type="text" name="username" required value="<?= sanitize($username) ?>" autocomplete="username">
            </div>
            <div class="form-group">
                <label class="required">Email code</label>
                <input type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code">
            </div>
            <div class="btn-group">
                <button type="submit" name="action" value="verify" class="btn btn-primary">Verify Email</button>
                <button type="submit" name="action" value="resend" formnovalidate class="btn btn-secondary">Send a new code</button>
                <a href="<?= APP_URL ?>/index.php" class="btn btn-dark">Back to Login</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
