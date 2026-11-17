<?php
require_once __DIR__ . '/includes/config.php';
requireRole(['admin', 'headteacher', 'teacher']);
$pageTitle = 'Security Question';
$pdo = getDB();

$questions = getSecurityQuestions();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['security_question'] ?? '');
    $answer = trim($_POST['security_answer'] ?? '');

    if (!in_array($question, $questions)) {
        $errors[] = 'Please select a valid security question.';
    }
    if ($answer === '') {
        $errors[] = 'Please provide an answer to your security question.';
    }

    if (empty($errors)) {
        $hashed = password_hash(strtolower($answer), PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET security_question = ?, security_answer = ? WHERE id = ?");
        $stmt->execute([$question, $hashed, $_SESSION['user_id']]);
        flash('Security question saved successfully.');
        redirect(APP_URL . '/security_question.php');
    }
}

$stmt = $pdo->prepare("SELECT security_question, security_answer FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$current = $stmt->fetch();

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <h1>Security Question</h1>
</div>

<div class="card" style="max-width:600px;">
    <p class="hint" style="margin-bottom:1.2rem;">
        Set a security question and answer. If you ever forget your password, you can use this to reset it yourself without contacting the administrator.
    </p>

    <?php if (!empty($errors)): ?>
        <div class="flash-message flash-error">
            <span>
                <?php foreach ($errors as $err): ?>
                    <div><?= sanitize($err) ?></div>
                <?php endforeach; ?>
            </span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    <?php endif; ?>

    <?php if ($current && !empty($current['security_question'])): ?>
        <div class="flash-message flash-info" style="margin-bottom:1rem;">
            <span>Current question: <strong><?= sanitize($current['security_question']) ?></strong></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="required">Security Question</label>
            <select name="security_question" required>
                <option value="">Select a question...</option>
                <?php foreach ($questions as $q): ?>
                    <option value="<?= sanitize($q) ?>" <?= ($_POST['security_question'] ?? $current['security_question'] ?? '') === $q ? 'selected' : '' ?>><?= sanitize($q) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="required">Your Answer</label>
            <input type="text" name="security_answer" required value="<?= sanitize($_POST['security_answer'] ?? '') ?>" autocomplete="off">
            <div class="hint">Answer is case-insensitive. Choose something only you would know.</div>
        </div>
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Save Security Question</button>
            <a href="<?= APP_URL ?>/<?= ($_SESSION['role'] ?? '') === 'admin' ? 'admin' : (($_SESSION['role'] ?? '') === 'headteacher' ? 'headteacher' : 'teacher') ?>/dashboard.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

