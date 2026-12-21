<?php
require_once __DIR__ . '/includes/config.php';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDB();

    $staff_id = trim($_POST['staff_id'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $dob = $_POST['date_of_birth'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $marital = $_POST['marital_status'] ?? 'Single';
    $rank = trim($_POST['current_rank'] ?? '');
    $license = trim($_POST['license_number'] ?? '');
    $gps = trim($_POST['gps'] ?? '');
    $ssnit = trim($_POST['ssnit_no'] ?? '');
    $emis = trim($_POST['emis_code'] ?? '');
    $bank_name = trim($_POST['bank_name'] ?? '');
    $bank_acc = trim($_POST['bank_account_number'] ?? '');
    $bank_branch = trim($_POST['bank_branch'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $class_taught = trim($_POST['class_taught'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $securityQuestion = trim($_POST['security_question'] ?? '');
    $securityAnswer = trim($_POST['security_answer'] ?? '');

    if (empty($staff_id) || empty($full_name) || empty($sex) || empty($username) || empty($password)) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif (!in_array($securityQuestion, getSecurityQuestions())) {
        $error = 'Please select a valid security question.';
    } elseif ($securityAnswer === '') {
        $error = 'Please provide an answer to your security question.';
    } else {
        // Check unique username and staff_id
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = 'Username already taken.';
        } else {
            $check2 = $pdo->prepare("SELECT id FROM teachers WHERE staff_id = ?");
            $check2->execute([$staff_id]);
            if ($check2->fetch()) {
                $error = 'Staff ID already registered.';
            } else {
                $photo = uploadFile($_FILES['passport_photo'] ?? null, 'photos');

                try {
                    $pdo->beginTransaction();

                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $secHash = password_hash(strtolower($securityAnswer), PASSWORD_DEFAULT);
                    $verificationCode = (string)random_int(100000, 999999);
                    $verificationExpiresAt = gmdate('Y-m-d H:i:s', time() + 600);
                    $stmt = $pdo->prepare("INSERT INTO users
                        (username, password, password_plain, role, full_name, email, phone, security_question, security_answer,
                         email_verified, email_verification_code_hash, email_verification_expires_at, email_verification_attempts, email_verification_sent_at)
                        VALUES (?, ?, ?, 'teacher', ?, ?, ?, ?, ?, 0, ?, ?, 0, UTC_TIMESTAMP())");
                    $stmt->execute([
                        $username, $hash, $password, $full_name, $email, $phone, $securityQuestion, $secHash,
                        password_hash($verificationCode, PASSWORD_DEFAULT), $verificationExpiresAt
                    ]);
                    $userId = $pdo->lastInsertId();

                    $stmt2 = $pdo->prepare("INSERT INTO teachers
                        (user_id, staff_id, full_name, date_of_birth, sex, marital_status, current_rank, license_number, gps, ssnit_no, emis_code, bank_name, bank_account_number, bank_branch, email, phone, passport_photo, class_taught, is_approved)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
                    $stmt2->execute([
                        $userId, $staff_id, $full_name, $dob ?: null, $sex, $marital, $rank, $license,
                        $gps, $ssnit, $emis, $bank_name, $bank_acc, $bank_branch, $email, $phone, $photo, $class_taught
                    ]);

                    $pdo->commit();

                    $_SESSION['pending_teacher_username'] = $username;
                    if (sendTeacherVerificationCode($email, $verificationCode)) {
                        $_SESSION['teacher_verification_notice'] = [
                            'message' => 'Registration complete. Enter the verification code sent to your email.',
                            'type' => 'success'
                        ];
                    } else {
                        $_SESSION['teacher_verification_notice'] = [
                            'message' => 'Your account was created, but the verification email could not be sent. Check the email settings and request another code below.',
                            'type' => 'error'
                        ];
                    }
                    redirect(APP_URL . '/verify_email.php');
                } catch (Exception $e) {
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    $error = 'Registration failed: ' . $e->getMessage();
                }
            }
        }
    }
}

// Get classes for dropdown
$pdo = getDB();
$classes = $pdo->query("SELECT class_name FROM classes ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration | School LMS</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="page-bg" style="background-image:url('<?= APP_URL ?>/assets/images/teacher_register_background.jpg');"></div>
<div class="main-content" style="max-width:900px; margin:2rem auto; position:relative; z-index:2;">
    <div class="card">
        <h2>Teachers Registration Form</h2>
        <p style="margin-bottom:1rem;color:#666;">Fill in your details and verify the code sent to your email. An administrator must approve your account before you can log in.</p>

        <?php if ($error): ?>
            <div class="flash-message flash-error"><?= sanitize($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label class="required">Passport Picture</label>
                    <input type="file" name="passport_photo" accept="image/*" data-preview="photoPrev">
                    <div class="photo-preview" id="photoPrev" style="margin-top:6px;">Photo</div>
                </div>
                <div class="form-group">
                    <label class="required">Staff ID</label>
                    <input type="text" name="staff_id" required value="<?= sanitize($_POST['staff_id'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="required">Full Name</label>
                    <input type="text" name="full_name" required value="<?= sanitize($_POST['full_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="<?= sanitize($_POST['date_of_birth'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="required">Sex</label>
                    <select name="sex" required>
                        <option value="">Select...</option>
                        <option value="Male" <?= ($_POST['sex'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($_POST['sex'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Marital Status</label>
                    <select name="marital_status">
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Divorced">Divorced</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Current Rank</label>
                    <input type="text" name="current_rank" value="<?= sanitize($_POST['current_rank'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>License Number</label>
                    <input type="text" name="license_number" value="<?= sanitize($_POST['license_number'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>GPS</label>
                    <input type="text" name="gps" value="<?= sanitize($_POST['gps'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>SSNIT No.</label>
                    <input type="text" name="ssnit_no" value="<?= sanitize($_POST['ssnit_no'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>EMIS CODE</label>
                    <input type="text" name="emis_code" value="<?= sanitize($_POST['emis_code'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" value="<?= sanitize($_POST['bank_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Bank Account Number</label>
                    <input type="text" name="bank_account_number" value="<?= sanitize($_POST['bank_account_number'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Bank Branch</label>
                    <input type="text" name="bank_branch" value="<?= sanitize($_POST['bank_branch'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="required">Email</label>
                    <input type="email" name="email" required value="<?= sanitize($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Class Taught (preferred)</label>
                    <select name="class_taught">
                        <option value="">Select...</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= sanitize($c) ?>"><?= sanitize($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="required">Username (for login)</label>
                    <input type="text" name="username" required value="<?= sanitize($_POST['username'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="required">Password</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label class="required">Confirm Password</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
            </div>

            <h3 style="margin-top:1.5rem;">Security Question <span class="hint" style="font-weight:normal;">(used to reset your password if you forget it)</span></h3>
            <div class="form-grid">
                <div class="form-group">
                    <label class="required">Security Question</label>
                    <select name="security_question" required>
                        <option value="">Select a question...</option>
                        <?php foreach (getSecurityQuestions() as $q): ?>
                            <option value="<?= sanitize($q) ?>" <?= ($_POST['security_question'] ?? '') === $q ? 'selected' : '' ?>><?= sanitize($q) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="required">Your Answer</label>
                    <input type="text" name="security_answer" required value="<?= sanitize($_POST['security_answer'] ?? '') ?>" autocomplete="off">
                    <div class="hint">Answer is case-insensitive.</div>
                </div>
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Submit Registration</button>
                <a href="<?= APP_URL ?>/index.php" class="btn btn-dark">Back to Login</a>
            </div>
        </form>
    </div>
</div>
<script src="<?= APP_URL ?>/assets/js/app.js"></script>
</body>
</html>