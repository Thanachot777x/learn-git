<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();

    if (isset($_POST['save_settings']) || isset($_POST['test_line']) || isset($_POST['test_email'])) {
        $line_enabled       = isset($_POST['line_enabled']) ? 1 : 0;
        $line_channel_token = trim($_POST['line_channel_token'] ?? '');
        $line_target_id     = trim($_POST['line_target_id'] ?? '');

        $email_enabled  = isset($_POST['email_enabled']) ? 1 : 0;
        $smtp_host      = trim($_POST['smtp_host'] ?? 'smtp.gmail.com');
        $smtp_port      = (int) ($_POST['smtp_port'] ?? 587);
        $smtp_secure    = in_array($_POST['smtp_secure'] ?? 'tls', ['tls', 'ssl', 'none'], true) ? $_POST['smtp_secure'] : 'tls';
        $smtp_user      = trim($_POST['smtp_user'] ?? '');
        $smtp_pass_in   = (string) ($_POST['smtp_pass'] ?? '');
        $smtp_from_name = trim($_POST['smtp_from_name'] ?? 'ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัวฯ');

        $curCfg = getNotificationSettings($pdo);
        $smtp_pass = ($smtp_pass_in !== '') ? $smtp_pass_in : ($curCfg['smtp_pass'] ?? '');

        $stmt = $pdo->prepare("
            UPDATE notification_settings
            SET line_enabled = ?, line_channel_token = ?, line_target_id = ?,
                email_enabled = ?, smtp_host = ?, smtp_port = ?, smtp_secure = ?,
                smtp_user = ?, smtp_pass = ?, smtp_from_name = ?
            WHERE id = 1
        ");
        $stmt->execute([
            $line_enabled, $line_channel_token, $line_target_id,
            $email_enabled, $smtp_host, $smtp_port, $smtp_secure,
            $smtp_user, $smtp_pass, $smtp_from_name
        ]);

        if (isset($_POST['save_settings'])) {
            $success = 'บันทึกการตั้งค่าการแจ้งเตือน LINE / Email เรียบร้อยแล้ว';
        }
    }

    if (isset($_POST['test_line'])) {
        $cfg = getNotificationSettings($pdo);
        $err = null;
        if (sendLinePushMessage((string)$cfg['line_channel_token'], (string)$cfg['line_target_id'], "🔔 ทดสอบการแจ้งเตือนจากระบบแจ้งซ่อมไอที โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)", $err)) {
            $success = 'ส่งข้อความทดสอบไปที่ LINE สำเร็จแล้ว!';
        } else {
            $error = $err ?: 'ส่งข้อความ LINE ไม่สำเร็จ';
        }
    }

    if (isset($_POST['test_email'])) {
        $cfg     = getNotificationSettings($pdo);
        $testTo  = trim($_POST['test_email_to'] ?? '');
        $err     = null;
        $html    = '<div style="font-family:sans-serif;padding:16px;border:1px solid #e2e8f0;border-radius:10px;">'
            . '<h3 style="margin:0 0 8px;color:#1d4ed8;">ทดสอบการแจ้งเตือน Email</h3>'
            . '<p style="margin:0;color:#334155;">ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์) เชื่อมต่อ SMTP สำเร็จแล้วค่ะ</p>'
            . '</div>';
        if (sendSmtpEmail($cfg, $testTo, 'ทดสอบแจ้งเตือน — ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัวฯ', $html, $err)) {
            $success = "ส่งอีเมลทดสอบไปยัง {$testTo} สำเร็จแล้ว!";
        } else {
            $error = $err ?: 'ส่งอีเมลไม่สำเร็จ';
        }
    }
}

$cfg = getNotificationSettings($pdo);
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-bell-fill text-primary me-2"></i>ตั้งค่าแจ้งเตือน LINE / Email</h4>
        <p class="text-muted small mb-0">เชื่อมต่อ LINE Messaging API และ SMTP Email เพื่อแจ้งเตือนอัตโนมัติเมื่อมีรายการแจ้งซ่อมหรืออัปเดตสถานะ</p>
    </div>
</div>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-circle-fill me-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST">
    <?= csrfInput() ?>
    <div class="row g-4">
        <!-- LINE Messaging API -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-success"><i class="bi bi-chat-dots-fill me-2"></i>แจ้งเตือนผ่าน LINE (Messaging API)</span>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" name="line_enabled" id="lineEnabled" value="1" <?= !empty($cfg['line_enabled']) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="lineEnabled">เปิดใช้งาน</label>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Channel Access Token (Long-lived)</label>
                        <textarea name="line_channel_token" class="form-control form-control-sm" rows="3" placeholder="วาง Channel Access Token จาก LINE Developers"><?= htmlspecialchars($cfg['line_channel_token'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Group ID / User ID ปลายทาง (กลุ่มผู้ดูแล/ช่าง)</label>
                        <input type="text" name="line_target_id" class="form-control form-control-sm" placeholder="เช่น C1234... (กลุ่ม) หรือ U1234... (รายคน)" value="<?= htmlspecialchars($cfg['line_target_id'] ?? '') ?>">
                        <div class="form-text" style="font-size:11.5px;">เมื่อมี Ticket ใหม่เข้า ระบบจะส่งเข้า ID กลุ่มนี้ และส่งส่วนตัวให้ครู/ช่างที่มี LINE User ID ในโปรไฟล์ด้วย</div>
                    </div>

                    <div class="alert alert-light border small text-secondary mb-3">
                        <strong>วิธีตั้งค่าสั้นๆ:</strong> สร้าง LINE Official Account + Messaging API ใน <code>developers.line.biz</code> → ออก Channel Access Token → เชิญบอทเข้ากลุ่มแจ้งซ่อมโรงเรียน แล้วนำ Group ID มาใส่ค่ะ
                    </div>

                    <button type="submit" name="test_line" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-send me-1"></i>บันทึกและทดสอบส่ง LINE
                    </button>
                </div>
            </div>
        </div>

        <!-- SMTP Email -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-primary"><i class="bi bi-envelope-fill me-2"></i>แจ้งเตือนผ่าน Email (SMTP)</span>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" name="email_enabled" id="emailEnabled" value="1" <?= !empty($cfg['email_enabled']) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="emailEnabled">เปิดใช้งาน</label>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">SMTP Host</label>
                            <input type="text" name="smtp_host" class="form-control form-control-sm" value="<?= htmlspecialchars($cfg['smtp_host'] ?? 'smtp.gmail.com') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Port</label>
                            <input type="number" name="smtp_port" class="form-control form-control-sm" value="<?= (int)($cfg['smtp_port'] ?? 587) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">เข้ารหัส</label>
                            <select name="smtp_secure" class="form-select form-select-sm">
                                <option value="tls" <?= ($cfg['smtp_secure'] ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                <option value="ssl" <?= ($cfg['smtp_secure'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                                <option value="none" <?= ($cfg['smtp_secure'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">อีเมลผู้ส่ง (SMTP Username)</label>
                            <input type="email" name="smtp_user" class="form-control form-control-sm" placeholder="school@gmail.com" value="<?= htmlspecialchars($cfg['smtp_user'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">รหัสผ่าน / App Password</label>
                            <input type="password" name="smtp_pass" class="form-control form-control-sm" placeholder="<?= !empty($cfg['smtp_pass']) ? '•••••••• (เว้นว่างถ้าไม่เปลี่ยน)' : 'ใส่ App Password 16 หลัก' ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">ชื่อผู้ส่งที่แสดง</label>
                        <input type="text" name="smtp_from_name" class="form-control form-control-sm" value="<?= htmlspecialchars($cfg['smtp_from_name'] ?? 'ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัวฯ') ?>">
                    </div>

                    <div class="input-group input-group-sm">
                        <input type="email" name="test_email_to" class="form-control" placeholder="กรอกอีเมลสำหรับทดสอบรับข้อความ">
                        <button type="submit" name="test_email" class="btn btn-outline-primary">
                            <i class="bi bi-send me-1"></i>บันทึกและทดสอบส่ง Email
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" name="save_settings" class="btn btn-primary px-4">
            <i class="bi bi-floppy me-2"></i>บันทึกการตั้งค่าทั้งหมด
        </button>
    </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
