<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
}

// ดึงรายชื่อแผนก/กลุ่มสาระ
$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
// ดึงรายชื่อตำแหน่ง/หน้าที่
$positions = $pdo->query("SELECT id, name FROM positions ORDER BY sort_order, id")->fetchAll(PDO::FETCH_ASSOC);

// บันทึกข้อมูลส่วนตัว
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $uid           = (int) $_SESSION['user_id'];
    $fullname      = trim($_POST['fullname'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $line_user_id  = trim($_POST['line_user_id'] ?? '');
    $department_id = !empty($_POST['department']) ? (int) $_POST['department'] : null;
    $position_id   = !empty($_POST['position_id']) ? (int) $_POST['position_id'] : null;

    $curStmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ?");
    $curStmt->execute([$uid]);
    $current_avatar = $curStmt->fetchColumn() ?: null;

    if ($fullname === '') {
        $error = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'รูปแบบอีเมลไม่ถูกต้อง';
    } else {
        $email_taken = false;
        if ($email !== '') {
            $c = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
            $c->execute([$email, $uid]);
            $email_taken = $c->fetchColumn() > 0;
        }

        if ($department_id !== null) {
            $chk = $pdo->prepare("SELECT COUNT(*) FROM departments WHERE id = ?");
            $chk->execute([$department_id]);
            if ($chk->fetchColumn() == 0) {
                $department_id = null;
            }
        }

        $new_avatar = $current_avatar;
        if (!$email_taken && !empty($_FILES['avatar']['name'])) {
            $uploadErr  = null;
            $uploaded   = uploadUserAvatar($_FILES['avatar'], $uploadErr, $current_avatar);
            if ($uploaded === null) {
                $error = $uploadErr;
            } else {
                $new_avatar = $uploaded;
            }
        }

        if ($email_taken) {
            $error = "อีเมล '{$email}' ถูกใช้งานโดยผู้ใช้คนอื่นแล้ว";
        } elseif ($error === '') {
            $pdo->prepare("UPDATE users SET fullname = ?, email = ?, department_id = ?, position_id = ?, avatar = ?, line_user_id = ? WHERE id = ?")
                ->execute([
                    $fullname,
                    $email !== '' ? $email : null,
                    $department_id,
                    $position_id,
                    $new_avatar,
                    $line_user_id !== '' ? $line_user_id : null,
                    $uid
                ]);

            $_SESSION['fullname'] = $fullname; // ให้ชื่อบน header เปลี่ยนทันที
            $_SESSION['avatar']   = $new_avatar;
            $success = 'บันทึกข้อมูลส่วนตัวเรียบร้อยแล้ว';
        }
    }
}

// ดึงข้อมูลปัจจุบัน (ต้องอยู่หลังบันทึก เพื่อแสดงค่าล่าสุด)
$stmt = $pdo->prepare("
    SELECT u.*, d.name AS department
    FROM users u
    LEFT JOIN departments d ON d.id = u.department_id
    WHERE u.id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// เปลี่ยนรหัสผ่าน
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';

    if (empty($old_password) || empty($new_password) || empty($confirm)) {
        $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } elseif (!password_verify($old_password, $user['password'])) {
        $error = 'รหัสผ่านเดิมไม่ถูกต้อง';
    } elseif ($new_password !== $confirm) {
        $error = 'รหัสผ่านใหม่ไม่ตรงกัน';
    } elseif (strlen($new_password) < 4) {
        $error = 'รหัสผ่านใหม่ต้องมีอย่างน้อย 4 ตัวอักษร';
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")
            ->execute([$hashed, $_SESSION['user_id']]);
        $success = 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว';
    }
}

$role_text = [
    'teacher'    => 'ครู',
    'technician' => 'ช่าง',
    'admin'      => 'ผู้ดูแลระบบ'
];
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold"><i class="bi bi-person-circle me-2"></i>โปรไฟล์ของฉัน</h4>
        <p class="text-muted mb-0">จัดการข้อมูลส่วนตัวและรหัสผ่าน</p>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- ข้อมูลส่วนตัว -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-person me-2"></i>ข้อมูลส่วนตัว</h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div id="profileAvatarPreview" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center overflow-hidden"
                         style="width:68px;height:68px;font-size:1.5rem;flex-shrink:0;">
                        <?= renderAvatarContent($user['avatar'] ?? null, '<i class="bi bi-person-fill"></i>') ?>
                    </div>
                    <div>
                        <div class="fw-bold fs-5"><?= htmlspecialchars($user['fullname']) ?></div>
                        <div class="text-muted small">
                            <code><?= htmlspecialchars($user['username']) ?></code>
                            <span class="badge bg-secondary ms-1"><?= htmlspecialchars($role_text[$user['role']] ?? $user['role']) ?></span>
                        </div>
                    </div>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <?= csrfInput() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">รูปโปรไฟล์ <span class="text-muted fw-normal small">(JPG, PNG, WEBP ไม่เกิน 5MB)</span></label>
                        <input type="file" name="avatar" id="profileAvatarInput" class="form-control form-control-sm" accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                        <input type="text" name="fullname" class="form-control"
                               value="<?= htmlspecialchars($user['fullname']) ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">อีเมล <span class="text-muted fw-normal small">(รับแจ้งเตือนงานซ่อม)</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">LINE User ID <span class="text-muted fw-normal small">(ถ้ามี)</span></label>
                            <input type="text" name="line_user_id" class="form-control" placeholder="เช่น U1234abcd..."
                                   value="<?= htmlspecialchars($user['line_user_id'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- กลุ่มสาระ + ตำแหน่ง/หน้าที่ (อยู่ข้างกัน) -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">กลุ่มสาระการเรียนรู้</label>
                            <select name="department" class="form-select">
                                <option value="">-- เลือกกลุ่มสาระการเรียนรู้ --</option>
                                <?php foreach ($departments as $d): ?>
                                <option value="<?= (int)$d['id'] ?>"
                                    <?= (int)($user['department_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($d['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">ตำแหน่ง/หน้าที่</label>
                            <select name="position_id" class="form-select">
                                <option value="">-- เลือกตำแหน่ง/หน้าที่ --</option>
                                <?php foreach ($positions as $p): ?>
                                <option value="<?= (int)$p['id'] ?>"
                                    <?= (int)($user['position_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" name="update_profile" class="btn btn-primary w-100">
                        <i class="bi bi-floppy me-1"></i>บันทึกข้อมูลส่วนตัว
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- เปลี่ยนรหัสผ่าน -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-key me-2"></i>เปลี่ยนรหัสผ่าน</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfInput() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">รหัสผ่านเดิม <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="old_password" id="oldPwd" class="form-control"
                                   placeholder="กรอกรหัสผ่านเดิม" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('oldPwd', this)">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">รหัสผ่านใหม่ <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="newPwd" class="form-control"
                                   placeholder="กรอกรหัสผ่านใหม่ (อย่างน้อย 4 ตัวอักษร)" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('newPwd', this)">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">ยืนยันรหัสผ่านใหม่ <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" id="confirmPwd" class="form-control"
                                   placeholder="กรอกรหัสผ่านใหม่อีกครั้ง" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePwd('confirmPwd', this)">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary w-100">
                        <i class="bi bi-key me-1"></i>เปลี่ยนรหัสผ่าน
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePwd(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-slash';
    }
}

document.getElementById('profileAvatarInput')?.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file || !file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = e => {
        const box = document.getElementById('profileAvatarPreview');
        if (box) {
            box.innerHTML = `<img src="${e.target.result}" alt="preview" style="width:100%;height:100%;object-fit:cover;object-position:top center;border-radius:50%;display:block;">`;
        }
    };
    reader.readAsDataURL(file);
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>