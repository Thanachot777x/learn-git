<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

// สรุปจำนวน ticket แยกตามสถานะ
$summary = $pdo->query("
    SELECT status, COUNT(*) as total
    FROM tickets
    GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$open_count        = (int)($summary['open']        ?? 0);
$in_progress_count = (int)($summary['in_progress'] ?? 0);
$resolved_count    = (int)($summary['resolved']    ?? 0);
$closed_count      = (int)($summary['closed']      ?? 0);
$total_count       = $open_count + $in_progress_count + $resolved_count + $closed_count;
$done_count        = $resolved_count + $closed_count;
$completion_rate   = $total_count > 0 ? round(($done_count / $total_count) * 100) : 0;

// สรุปสถิติแยกตามหมวดหมู่ปัญหา (สำหรับ Chart.js)
$category_summary = $pdo->query("
    SELECT category, COUNT(*) as total
    FROM tickets
    GROUP BY category
")->fetchAll(PDO::FETCH_KEY_PAIR);

$cat_hw = (int)($category_summary['hardware'] ?? 0);
$cat_sw = (int)($category_summary['software'] ?? 0);
$cat_nw = (int)($category_summary['network']  ?? 0);
$cat_ot = (int)($category_summary['other']    ?? 0);

// จำนวนที่ยังไม่มอบหมาย
$unassigned_count = (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE assigned_to IS NULL")->fetchColumn();

// Ticket ที่ยังไม่มอบหมาย (แสดง 10 รายการล่าสุด เรียงตามความเร่งด่วน)
$unassigned = $pdo->query("
    SELECT t.*,
           u.fullname AS reporter,
           u.avatar AS reporter_avatar,
           COALESCE(d.name, u.department) AS department,
           COALESCE(b.name, t.building) AS building_name
    FROM tickets t
    JOIN users u ON t.user_id = u.id
    LEFT JOIN departments d ON d.id = u.department_id
    LEFT JOIN buildings b ON b.id = t.building_id
    WHERE t.assigned_to IS NULL
    ORDER BY FIELD(t.priority,'urgent','high','medium','low'), t.created_at DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// ห้องที่แจ้งปัญหาบ่อยที่สุด (Top 5)
$top_rooms = $pdo->query("
    SELECT COALESCE(b.name, t.building) AS building, t.room, COUNT(*) AS total
    FROM tickets t
    LEFT JOIN buildings b ON b.id = t.building_id
    WHERE t.room IS NOT NULL AND t.room <> '' AND t.room <> '-'
    GROUP BY COALESCE(b.name, t.building), t.room
    ORDER BY total DESC, t.room ASC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
$max_room_total = !empty($top_rooms) ? max(array_column($top_rooms, 'total')) : 1;

// ภาระงานผู้ดูแลซ่อม / ช่าง
$tech_stats = $pdo->query("
    SELECT u.id, u.fullname, u.avatar,
           COALESCE(d.name, u.department) AS department,
           COUNT(t.id) AS total_jobs,
           SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) AS active_jobs,
           SUM(CASE WHEN t.status IN ('resolved', 'closed') THEN 1 ELSE 0 END) AS done_jobs
    FROM users u
    LEFT JOIN departments d ON d.id = u.department_id
    LEFT JOIN tickets t ON t.assigned_to = u.id
    WHERE u.role = 'technician' AND u.status = 'active'
    GROUP BY u.id, u.fullname, u.avatar, department
    ORDER BY total_jobs DESC, u.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$priority_class = ['low'=>'secondary','medium'=>'info','high'=>'warning','urgent'=>'danger'];
$priority_text  = ['low'=>'ปกติ','medium'=>'ปานกลาง','high'=>'สูง','urgent'=>'เร่งด่วน'];
$pct = fn($n) => $total_count > 0 ? round(($n / $total_count) * 100) : 0;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.dash-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:22px; }
.dash-title { font-size:20px; font-weight:700; color:#0f172a; margin:0 0 2px; }
.dash-sub { font-size:13px; color:#64748b; margin:0; }
.stat-card {
    background:#fff; border:1px solid #e2e8f0; border-radius:14px;
    padding:18px 20px; position:relative; overflow:hidden;
    transition: transform .18s ease, box-shadow .18s ease;
    box-shadow: 0 2px 8px rgba(15,23,42,0.03);
}
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15,23,42,0.06); }
.stat-card .accent { position:absolute; top:0; left:0; width:4px; height:100%; border-radius:14px 0 0 14px; }
.stat-card .s-top { display:flex; align-items:flex-start; justify-content:space-between; gap:10px; }
.stat-card .s-label { font-size:12.5px; color:#64748b; font-weight:500; margin-bottom:6px; }
.stat-card .s-value { font-size:28px; font-weight:700; line-height:1.05; margin-bottom:6px; }
.stat-card .s-icon-box {
    width:40px; height:40px; border-radius:11px;
    display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0;
}
.stat-card .s-sub { font-size:11.5px; color:#94a3b8; }
.c-danger   { color:#dc2626; } .a-danger   { background:#dc2626; } .bg-soft-danger   { background:#fef2f2; color:#dc2626; }
.c-warning  { color:#d97706; } .a-warning  { background:#d97706; } .bg-soft-warning  { background:#fffbeb; color:#d97706; }
.c-success  { color:#16a34a; } .a-success  { background:#16a34a; } .bg-soft-success  { background:#f0fdf4; color:#16a34a; }
.c-secondary{ color:#475569; } .a-secondary{ background:#64748b; } .bg-soft-secondary{ background:#f1f5f9; color:#475569; }
.c-primary  { color:#1d4ed8; } .a-primary  { background:#2563eb; } .bg-soft-primary  { background:#eff6ff; color:#2563eb; }
.unassigned-badge { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; font-size:12px; padding:3px 10px; border-radius:20px; font-weight:600; }
.panel-card { background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 2px 10px rgba(15,23,42,0.03); overflow:hidden; height:100%; }
.panel-head { padding:16px 20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center; gap:10px; }
.panel-head h6 { font-weight:700; font-size:14.5px; color:#0f172a; margin:0; display:flex; align-items:center; gap:8px; }
.room-bar-wrap { height:6px; background:#f1f5f9; border-radius:99px; overflow:hidden; margin-top:6px; }
.room-bar-fill { height:100%; background:linear-gradient(90deg, #3b82f6, #2563eb); border-radius:99px; }
.rank-pill { width:24px; height:24px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; background:#eff6ff; color:#1d4ed8; }
.rank-pill.top1 { background:#fef2f2; color:#dc2626; }
.mini-av { width:34px; height:34px; border-radius:50%; background:#dbeafe; color:#1e40af; font-size:12px; font-weight:600; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden; }
</style>

<div class="dash-header">
    <div>
        <h4 class="dash-title">ภาพรวมระบบแจ้งซ่อมไอที</h4>
        <p class="dash-sub">สวัสดี, <strong><?= htmlspecialchars($_SESSION['fullname']) ?></strong> — โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL ?>/admin/assign_tickets.php" class="btn btn-primary btn-sm" style="border-radius:8px;">
            <i class="bi bi-person-check me-1"></i>มอบหมายงาน<?= $unassigned_count > 0 ? " ({$unassigned_count})" : '' ?>
        </a>
        <a href="<?= BASE_URL ?>/admin/manage_tickets.php" class="btn btn-outline-secondary btn-sm" style="border-radius:8px;">
            <i class="bi bi-list-ul me-1"></i>รายการทั้งหมด
        </a>
        <a href="<?= BASE_URL ?>/admin/export_excel.php" class="btn btn-sm" style="border-radius:8px; background:#16a34a; color:#fff;">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl col-md-4 col-6">
        <div class="stat-card">
            <div class="accent a-primary"></div>
            <div class="s-top">
                <div>
                    <div class="s-label">รายการทั้งหมด</div>
                    <div class="s-value c-primary"><?= $total_count ?></div>
                    <div class="s-sub">แจ้งซ่อมสะสมในระบบ</div>
                </div>
                <div class="s-icon-box bg-soft-primary"><i class="bi bi-ticket-detailed"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-4 col-6">
        <div class="stat-card">
            <div class="accent a-danger"></div>
            <div class="s-top">
                <div>
                    <div class="s-label">รอดำเนินการ</div>
                    <div class="s-value c-danger"><?= $open_count ?></div>
                    <div class="s-sub"><?= $unassigned_count ?> รอมอบหมาย (<?= $pct($open_count) ?>%)</div>
                </div>
                <div class="s-icon-box bg-soft-danger"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-4 col-6">
        <div class="stat-card">
            <div class="accent a-warning"></div>
            <div class="s-top">
                <div>
                    <div class="s-label">กำลังแก้ไข</div>
                    <div class="s-value c-warning"><?= $in_progress_count ?></div>
                    <div class="s-sub">คิดเป็น <?= $pct($in_progress_count) ?>% ของทั้งหมด</div>
                </div>
                <div class="s-icon-box bg-soft-warning"><i class="bi bi-tools"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-6 col-6">
        <div class="stat-card">
            <div class="accent a-success"></div>
            <div class="s-top">
                <div>
                    <div class="s-label">แก้ไขแล้ว</div>
                    <div class="s-value c-success"><?= $resolved_count ?></div>
                    <div class="s-sub">คิดเป็น <?= $pct($resolved_count) ?>% ของทั้งหมด</div>
                </div>
                <div class="s-icon-box bg-soft-success"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl col-md-6 col-12">
        <div class="stat-card">
            <div class="accent a-secondary"></div>
            <div class="s-top">
                <div>
                    <div class="s-label">ปิดงานแล้ว</div>
                    <div class="s-value c-secondary"><?= $closed_count ?></div>
                    <div class="s-sub">อัตราแล้วเสร็จ <?= $completion_rate ?>%</div>
                </div>
                <div class="s-icon-box bg-soft-secondary"><i class="bi bi-archive"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="panel-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-pie-chart-fill text-primary me-2"></i>สัดส่วนประเภทปัญหา</h6>
                <span class="badge bg-light text-secondary border"><?= $total_count ?> รายการ</span>
            </div>
            <div style="height: 250px; position: relative;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-bar-chart-line-fill text-success me-2"></i>สรุปสถานะการดำเนินงาน</h6>
                <span class="badge bg-success-subtle text-success border border-success-subtle">สำเร็จ <?= $completion_rate ?>%</span>
            </div>
            <div style="height: 250px; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Insights Row: Top Rooms + Technician Workload -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="panel-card">
            <div class="panel-head">
                <h6><i class="bi bi-geo-alt-fill text-danger"></i>ห้อง / จุดที่แจ้งปัญหาบ่อย (Top 5)</h6>
            </div>
            <div class="p-3">
                <?php if (empty($top_rooms)): ?>
                    <div class="text-center text-muted py-4 small">ยังไม่มีข้อมูลห้องที่แจ้งปัญหา</div>
                <?php else: ?>
                    <?php foreach ($top_rooms as $i => $r):
                        $w = max(12, round(($r['total'] / $max_room_total) * 100));
                    ?>
                    <div class="mb-3 <?= $i === count($top_rooms) - 1 ? 'mb-0' : '' ?>">
                        <div class="d-flex justify-content-between align-items-center" style="font-size:13px;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rank-pill <?= $i === 0 ? 'top1' : '' ?>"><?= $i + 1 ?></span>
                                <div>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($r['room']) ?></span>
                                    <span class="text-muted small ms-1">• <?= htmlspecialchars($r['building'] ?: 'ไม่ระบุอาคาร') ?></span>
                                </div>
                            </div>
                            <span class="badge <?= $i === 0 ? 'bg-danger-subtle text-danger' : 'bg-light text-dark border' ?>"><?= (int)$r['total'] ?> ครั้ง</span>
                        </div>
                        <div class="room-bar-wrap">
                            <div class="room-bar-fill" style="width:<?= $w ?>%;<?= $i === 0 ? 'background:linear-gradient(90deg,#ef4444,#dc2626);' : '' ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel-card">
            <div class="panel-head">
                <h6><i class="bi bi-person-workspace text-primary"></i>ภาระงานผู้รับผิดชอบซ่อม</h6>
                <span class="text-muted small"><?= count($tech_stats) ?> คน</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle" style="font-size:13px;">
                    <thead class="table-light">
                        <tr>
                            <th>ผู้ดูแล / ช่าง</th>
                            <th class="text-center">กำลังแก้ไข</th>
                            <th class="text-center">เสร็จแล้ว</th>
                            <th class="text-center">รวม</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tech_stats as $ts):
                            $init = htmlspecialchars(mb_substr($ts['fullname'], 0, 2, 'UTF-8'));
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="mini-av"><?= renderAvatarContent($ts['avatar'] ?? null, $init) ?></div>
                                    <div>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($ts['fullname']) ?></div>
                                        <div class="text-muted" style="font-size:11.5px;"><?= htmlspecialchars($ts['department'] ?: '-') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center"><span class="badge bg-warning-subtle text-warning-emphasis"><?= (int)$ts['active_jobs'] ?></span></td>
                            <td class="text-center"><span class="badge bg-success-subtle text-success"><?= (int)$ts['done_jobs'] ?></span></td>
                            <td class="text-center fw-bold"><?= (int)$ts['total_jobs'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($tech_stats)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">ยังไม่มีผู้รับผิดชอบงานซ่อม</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Ticket ที่ยังไม่มอบหมาย -->
<div class="panel-card mb-4">
    <div class="panel-head">
        <div class="d-flex align-items-center gap-2">
            <h6><i class="bi bi-inbox-fill text-danger"></i>รายการแจ้งซ่อมที่รอมอบหมาย</h6>
            <?php if ($unassigned_count > 0): ?>
            <span class="unassigned-badge"><?= $unassigned_count ?> รายการ</span>
            <?php endif; ?>
        </div>
        <a href="<?= BASE_URL ?>/admin/assign_tickets.php?status=open" class="btn btn-sm btn-outline-primary" style="border-radius:8px;">
            จัดการทั้งหมด <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle" style="font-size:13px;">
            <thead class="table-light">
                <tr>
                    <th>Ticket No.</th>
                    <th>หัวข้อ / สถานที่</th>
                    <th>ผู้แจ้ง / กลุ่มสาระการเรียนรู้</th>
                    <th>ความเร่งด่วน</th>
                    <th>วันที่แจ้ง</th>
                    <th class="text-end">ดำเนินการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($unassigned as $t):
                    $prio    = $t['priority'] ?? 'low';
                    $p_class = $priority_class[$prio] ?? 'secondary';
                    $p_text  = $priority_text[$prio]  ?? '-';
                    $repInit = htmlspecialchars(mb_substr($t['reporter'], 0, 2, 'UTF-8'));
                    $loc     = trim(($t['building_name'] ?: '') . (!empty($t['room']) && $t['room'] !== '-' ? ' • ' . $t['room'] : ''));
                ?>
                <tr>
                    <td><code class="fw-semibold"><?= htmlspecialchars($t['ticket_no']) ?></code></td>
                    <td>
                        <div class="fw-semibold text-dark"><?= htmlspecialchars($t['title']) ?></div>
                        <?php if ($loc !== ''): ?>
                        <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($loc) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="mini-av" style="width:30px;height:30px;font-size:11px;"><?= renderAvatarContent($t['reporter_avatar'] ?? null, $repInit) ?></div>
                            <div>
                                <div class="text-dark"><?= htmlspecialchars($t['reporter']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($t['department'] ?? '-') ?></small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-<?= $p_class ?>"><?= $p_text ?></span></td>
                    <td><small class="text-muted"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></small></td>
                    <td class="text-end" style="white-space:nowrap;">
                        <a href="<?= BASE_URL ?>/admin/view_ticket.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-secondary me-1" style="border-radius:8px;">
                            <i class="bi bi-eye"></i> ดู
                        </a>
                        <a href="<?= BASE_URL ?>/admin/assign_tickets.php" class="btn btn-sm btn-primary" style="border-radius:8px;">
                            <i class="bi bi-person-check"></i> มอบหมาย
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($unassigned)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-check-circle fs-3 d-block mb-2 text-success"></i>
                        ไม่มีรายการแจ้งซ่อมที่รอมอบหมาย
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const ctxCat = document.getElementById('categoryChart').getContext('2d');
new Chart(ctxCat, {
    type: 'doughnut',
    data: {
        labels: [
            'ฮาร์ดแวร์ (<?= $cat_hw ?>)',
            'ซอฟต์แวร์ / ระบบ (<?= $cat_sw ?>)',
            'เครือข่าย Wi-Fi (<?= $cat_nw ?>)',
            'อื่นๆ (<?= $cat_ot ?>)'
        ],
        datasets: [{
            data: [<?= $cat_hw ?>, <?= $cat_sw ?>, <?= $cat_nw ?>, <?= $cat_ot ?>],
            backgroundColor: ['#ef4444', '#3b82f6', '#10b981', '#f59e0b'],
            borderWidth: 3,
            borderColor: '#ffffff',
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '64%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 14, usePointStyle: true, pointStyle: 'circle', font: { size: 12 } }
            }
        }
    }
});

const ctxStat = document.getElementById('statusChart').getContext('2d');
new Chart(ctxStat, {
    type: 'bar',
    data: {
        labels: ['รอดำเนินการ', 'กำลังแก้ไข', 'แก้ไขแล้ว', 'ปิดแล้ว'],
        datasets: [{
            label: 'จำนวนรายการ',
            data: [<?= $open_count ?>, <?= $in_progress_count ?>, <?= $resolved_count ?>, <?= $closed_count ?>],
            backgroundColor: ['#ef4444', '#f59e0b', '#10b981', '#64748b'],
            borderRadius: 8,
            maxBarThickness: 44
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, precision: 0 },
                grid: { color: 'rgba(148, 163, 184, 0.18)' }
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
