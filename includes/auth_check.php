<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . BASE_URL . "/auth/login.php");
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    $allowed = is_array($role) ? $role : [$role];
    if (!in_array($_SESSION['role'], $allowed)) {
        header("Location: " . BASE_URL . "/" . $_SESSION['role'] . "/dashboard.php");
        exit();
    }
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * คืนค่า HTML รูปโปรไฟล์แบบวงกลม (หรือ fallback เป็นตัวอักษร/ไอคอนเมื่อยังไม่มีรูป)
 */
function renderAvatarContent(?string $avatarPath, string $fallbackHtml): string {
    if (!empty($avatarPath)) {
        $base = defined('BASE_URL') ? BASE_URL : '';
        $src  = htmlspecialchars($base . '/' . ltrim($avatarPath, '/'), ENT_QUOTES, 'UTF-8');
        return '<img src="' . $src . '" alt="avatar" style="width:100%;height:100%;object-fit:cover;object-position:top center;border-radius:50%;display:block;">';
    }
    return $fallbackHtml;
}

/**
 * ตรวจชนิด MIME จริงจากเนื้อหาไฟล์ (รองรับทั้งกรณีเปิดและไม่เปิด extension fileinfo)
 */
function detectImageMimeType(string $tmpPath): string {
    if (function_exists('mime_content_type')) {
        $mime = @mime_content_type($tmpPath);
        if (is_string($mime) && $mime !== '') {
            return $mime;
        }
    }
    if (function_exists('finfo_open')) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = @finfo_file($finfo, $tmpPath);
            @finfo_close($finfo);
            if (is_string($mime) && $mime !== '') {
                return $mime;
            }
        }
    }
    $imgInfo = @getimagesize($tmpPath);
    return is_array($imgInfo) && !empty($imgInfo['mime']) ? $imgInfo['mime'] : '';
}

/**
 * อัปโหลดรูปโปรไฟล์ผู้ใช้ไปยัง assets/img/avatars/ พร้อมตรวจชนิดไฟล์จริง
 */
function uploadUserAvatar(array $file, ?string &$errorMsg = null, ?string $oldAvatar = null): ?string {
    $allowedExt  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize     = 5 * 1024 * 1024;

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errorMsg = 'เกิดข้อผิดพลาดในการอัปโหลดรูปโปรไฟล์';
        return null;
    }
    if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxSize) {
        $errorMsg = 'ขนาดรูปโปรไฟล์ต้องไม่เกิน 5MB';
        return null;
    }

    $ext  = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
    $mime = detectImageMimeType($file['tmp_name']);
    if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
        $errorMsg = 'รูปโปรไฟล์ต้องเป็นไฟล์ JPG, PNG, GIF หรือ WEBP เท่านั้น';
        return null;
    }

    $uploadDir = dirname(__DIR__) . '/assets/img/avatars/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'avatar_' . time() . '_' . uniqid() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        $errorMsg = 'ไม่สามารถบันทึกรูปโปรไฟล์ได้';
        return null;
    }

    if (!empty($oldAvatar) && strpos($oldAvatar, 'assets/img/avatars/') === 0) {
        $baseDir = realpath($uploadDir);
        $oldReal = realpath(dirname(__DIR__) . '/' . $oldAvatar);
        if ($baseDir && $oldReal && strpos($oldReal, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_file($oldReal)) {
            @unlink($oldReal);
        }
    }

    return 'assets/img/avatars/' . $filename;
}
