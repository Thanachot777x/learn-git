<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));

$role_names = [
    'teacher'    => 'ครู',
    'technician' => 'ช่าง',
    'admin'      => 'ผู้ดูแลระบบ'
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบแจ้งซ่อมไอที — โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/school-logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css?v=2" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f8fafc;
            font-family: 'Prompt', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            display: flex;
            min-height: 100vh;
            color: #334155;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            transition: transform 0.25s ease;
            box-shadow: 4px 0 24px rgba(0,0,0,0.12);
        }
        .sidebar-logo {
            padding: 24px 20px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar-logo .logo-icon {
            width: 40px; height: 40px;
            background: #ffffff;
            border-radius: 50%;
            padding: 2px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }
        .sidebar-logo .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }
        .sidebar-logo span { color: #f8fafc; font-size: 17px; font-weight: 700; letter-spacing: 0.5px; }
        .sidebar-section {
            padding: 16px 16px 6px;
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        .sidebar-menu { padding: 8px 12px; flex: 1; overflow-y: auto; }
        .sidebar-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #94a3b8;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 4px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-item:hover { background: rgba(255,255,255,0.06); color: #f8fafc; transform: translateX(3px); }
        .sidebar-item.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            font-weight: 600;
        }
        .sidebar-item i { font-size: 17px; width: 20px; text-align: center; }
        .sidebar-bottom { padding: 14px 12px; border-top: 1px solid rgba(255,255,255,0.06); }
        .sidebar-user { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 10px; background: rgba(255,255,255,0.04); }
        .sidebar-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff;
            font-size: 13px; font-weight: 600;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }
        .sidebar-user-info { flex: 1; overflow: hidden; }
        .sidebar-user-name { font-size: 13px; color: #f8fafc; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-role { font-size: 11px; color: #94a3b8; text-transform: capitalize; }

        /* Overlay (mobile) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 199;
        }
        .sidebar-overlay.show { display: block; }

        /* Topbar */
        .topbar {
            position: fixed;
            top: 0; left: 240px; right: 0;
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 28px;
            gap: 16px;
            z-index: 99;
            transition: left 0.25s ease;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .topbar-greeting { font-size: 13.5px; color: #64748b; margin-right: auto; }
        .topbar-greeting strong { color: #0f172a; font-weight: 600; }
        .topbar-btn {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: #64748b; font-weight: 500;
            background: none; border: none;
            cursor: pointer; padding: 7px 12px;
            border-radius: 8px; text-decoration: none;
            transition: all 0.15s ease;
        }
        .topbar-btn:hover { background: #f1f5f9; color: #0f172a; }
        .topbar-btn.logout { color: #ef4444; }
        .topbar-btn.logout:hover { background: #fef2f2; color: #dc2626; }
        .topbar-divider { width: 1px; height: 22px; background: #cbd5e1; }

        /* Notification Dropdown */
        .notif-dropdown-wrap { position: relative; }
        .notif-badge {
            position: absolute; top: 0px; right: 4px;
            background: #ef4444; color: #fff;
            font-size: 10px; font-weight: 700;
            padding: 1px 5px; border-radius: 10px;
            box-shadow: 0 0 0 2px #fff;
            line-height: 1.2;
        }
        .notif-menu {
            width: 320px; max-height: 420px; overflow-y: auto;
            border-radius: 12px; border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.05);
            padding: 0;
        }
        .notif-header {
            padding: 12px 16px; border-bottom: 1px solid #f1f5f9;
            display: flex; align-items: center; justify-content: space-between;
            font-weight: 600; font-size: 13px; color: #0f172a;
            background: #fff;
            position: sticky; top: 0; z-index: 10;
        }
        .notif-item {
            padding: 12px 16px; border-bottom: 1px solid #f8fafc;
            display: block; text-decoration: none; color: #334155;
            transition: background 0.15s ease;
        }
        .notif-item:hover { background: #f8fafc; }
        .notif-item.unread { background: #eff6ff; }
        .notif-item.unread:hover { background: #dbeafe; }
        .notif-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; color: #0f172a; }
        .notif-msg { font-size: 12px; color: #64748b; margin-bottom: 4px; line-height: 1.3; }
        .notif-time { font-size: 10.5px; color: #94a3b8; }
        .btn-hamburger {
            display: none;
            background: none; border: none;
            font-size: 22px; color: #334155;
            cursor: pointer; padding: 6px 10px;
            border-radius: 8px;
            margin-right: 8px;
        }
        .btn-hamburger:hover { background: #f1f5f9; }

        /* Main content */
        .main-wrap { margin-left: 240px; padding-top: 60px; flex: 1; min-height: 100vh; transition: margin-left 0.25s ease; }
        .main-content { padding: 28px; max-width: 1400px; margin: 0 auto; }

        
/* Mobile */
@media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); }
    .topbar { left: 0; padding: 0 18px; }

    .main-wrap {
        margin-left: 0;
        width: 100%;
    }

    .btn-hamburger { display: block; }
    .main-content { padding: 18px; }
}

        
    </style>
</head>
<body>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><img src="<?= BASE_URL ?>/assets/img/school-logo.png" alt="โลโก้โรงเรียนบ้านครัวฯ"></div>
        <div style="line-height:1.2;">
            <span style="display:block; font-size:14px;">โรงเรียนบ้านครัวฯ</span>
            <small style="color:#94a3b8; font-size:11px; font-weight:400;">ระบบแจ้งซ่อมไอที</small>
        </div>
    </div>
    <div class="sidebar-menu">
        <?php if (isset($_SESSION['role'])): ?>

        <?php if ($_SESSION['role'] === 'teacher'): ?>
            
            <a href="<?= BASE_URL ?>/teacher/dashboard.php"
               class="sidebar-item <?= $current_page==='dashboard.php' && $current_dir==='teacher' ? 'active':'' ?>">
                 หน้าหลัก
            </a>
            <a href="<?= BASE_URL ?>/teacher/submit_ticket.php"
               class="sidebar-item <?= $current_page==='submit_ticket.php' ? 'active':'' ?>">
                 แจ้งปัญหา
            </a>
            <a href="<?= BASE_URL ?>/teacher/profile.php"
               class="sidebar-item <?= $current_page==='profile.php' ? 'active':'' ?>">
                ข้อมูลส่วนตัว
            </a>

        <?php elseif ($_SESSION['role'] === 'technician'): ?>
            
            <a href="<?= BASE_URL ?>/technician/dashboard.php"
               class="sidebar-item <?= $current_page==='dashboard.php' && $current_dir==='technician' ? 'active':'' ?>">
                หน้าหลัก
            </a>
            <a href="<?= BASE_URL ?>/technician/my_tickets.php"
               class="sidebar-item <?= $current_page==='my_tickets.php' ? 'active':'' ?>">
                 รายการแจ้งซ่อม
            </a>
            <a href="<?= BASE_URL ?>/teacher/profile.php"
               class="sidebar-item <?= $current_page==='profile.php' ? 'active':'' ?>">
                 ข้อมูลส่วนตัว
            </a>

        <?php elseif ($_SESSION['role'] === 'admin'): ?>
            <a href="<?= BASE_URL ?>/admin/dashboard.php"
               class="sidebar-item <?= $current_page==='dashboard.php' && $current_dir==='admin' ? 'active':'' ?>">
                ภาพรวม
            </a>
            
            <a href="<?= BASE_URL ?>/admin/assign_tickets.php"
               class="sidebar-item <?= $current_page==='assign_tickets.php' ? 'active':'' ?>">
                 มอบหมายงาน
            </a>

            <a href="<?= BASE_URL ?>/admin/manage_users.php"
               class="sidebar-item <?= $current_page==='manage_users.php' ? 'active':'' ?>">
                 ผู้ใช้งาน
            </a>

            <a href="<?= BASE_URL ?>/admin/manage_departments.php"
               class="sidebar-item <?= $current_page==='manage_departments.php' ? 'active':'' ?>">
                 กลุ่มสาระการเรียนรู้
            </a>
            <a href="<?= BASE_URL ?>/admin/manage_positions.php"
   class="sidebar-item <?= $current_page==='manage_positions.php' ? 'active':'' ?>">
     ตำแหน่ง/หน้าที่
</a>
            <a href="<?= BASE_URL ?>/admin/manage_device_types.php"
               class="sidebar-item <?= $current_page==='manage_device_types.php' ? 'active':'' ?>">
                 จัดการข้อมูลอุปกรณ์
            </a>
            <a href="<?= BASE_URL ?>/admin/manage_buildings.php"
               class="sidebar-item <?= $current_page==='manage_buildings.php' ? 'active':'' ?>">
                 จัดการข้อมูลอาคาร / ตึก
            </a>
            <a href="<?= BASE_URL ?>/admin/manage_notifications.php"
               class="sidebar-item <?= $current_page==='manage_notifications.php' ? 'active':'' ?>">
                 แจ้งเตือน LINE / Email
            </a>
            <a href="<?= BASE_URL ?>/teacher/profile.php"
               class="sidebar-item <?= $current_page==='profile.php' ? 'active':'' ?>">
                 ข้อมูลส่วนตัว
            </a>
            <a href="<?= BASE_URL ?>/admin/backup.php"
               class="sidebar-item <?= $current_page==='backup.php' ? 'active':'' ?>">
                 สำรองข้อมูล
            </a>
        <?php endif; ?>

        <?php endif; ?>
    </div>

    <div class="sidebar-bottom">
        <?php if (isset($_SESSION['fullname'])): ?>
        <?php
            $sidebar_avatar = $_SESSION['avatar'] ?? null;
            if ($sidebar_avatar === null && isset($_SESSION['user_id']) && isset($pdo)) {
                $av_stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ? LIMIT 1");
                $av_stmt->execute([$_SESSION['user_id']]);
                $sidebar_avatar = $av_stmt->fetchColumn() ?: null;
                $_SESSION['avatar'] = $sidebar_avatar;
            }
            $sidebar_initials = htmlspecialchars(mb_substr($_SESSION['fullname'], 0, 2, 'UTF-8'));
        ?>
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                <?= function_exists('renderAvatarContent') ? renderAvatarContent($sidebar_avatar, $sidebar_initials) : $sidebar_initials ?>
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= htmlspecialchars($_SESSION['fullname']) ?></div>
                <div class="sidebar-user-role"><?= htmlspecialchars($role_names[$_SESSION['role']] ?? $_SESSION['role']) ?></div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Topbar -->
<div class="topbar">
    <button class="btn-hamburger" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>
    <span class="topbar-greeting">
        ยินดีต้อนรับ, <strong><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?></strong>
    </span>
    <?php
    $unread_notif_count = 0;
    $latest_notifs = [];
    if (isset($_SESSION['user_id']) && isset($pdo)) {
        $unread_notif_count = getUnreadNotificationCount($pdo, $_SESSION['user_id']);
        $latest_notifs = getLatestNotifications($pdo, $_SESSION['user_id'], 5);
    }
    ?>
    <div class="notif-dropdown-wrap dropdown">
        <button class="topbar-btn border-0 bg-transparent dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell"></i> แจ้งเตือน
            <?php if ($unread_notif_count > 0): ?>
                <span class="notif-badge"><?= $unread_notif_count > 99 ? '99+' : $unread_notif_count ?></span>
            <?php endif; ?>
        </button>
        <div class="dropdown-menu dropdown-menu-end notif-menu">
            <div class="notif-header">
                <span><i class="bi bi-bell me-1"></i> การแจ้งเตือน</span>
                <?php if ($unread_notif_count > 0): ?>
                    <a href="<?= BASE_URL ?>/includes/mark_read.php?all=1" class="text-primary text-decoration-none small">อ่านทั้งหมด</a>
                <?php endif; ?>
            </div>
            <?php if (empty($latest_notifs)): ?>
                <div class="text-center text-muted py-4 small">
                    <i class="bi bi-bell-slash fs-4 d-block mb-1 opacity-50"></i>
                    ไม่มีการแจ้งเตือน
                </div>
            <?php else: ?>
                <?php foreach ($latest_notifs as $n): ?>
                    <a href="<?= BASE_URL ?>/includes/mark_read.php?id=<?= $n['id'] ?>&redirect=<?= urlencode($n['link'] ?: (BASE_URL . '/' . $_SESSION['role'] . '/dashboard.php')) ?>"
                       class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>">
                        <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
                        <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
                        <div class="notif-time"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="topbar-divider"></div>
    <a href="<?= BASE_URL ?>/auth/logout.php" class="topbar-btn logout">
        <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
    </a>
</div>

<!-- Main -->
<div class="main-wrap">
    <div class="main-content">

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['flash_error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}
</script>