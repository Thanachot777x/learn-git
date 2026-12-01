<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireRole('admin');

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
}

// เพิ่มตำแหน่ง
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pos'])) {
    $name = trim($_POST['name'] ?? '');
    if (empty($name)) {
        $error = 'กรุณากรอกชื่อตำแหน่ง/หน้าที่';
    } elseif (mb_strlen($name, 'UTF-8') > 100) {
        $error = 'ชื่อตำแหน่ง/หน้าที่ต้องไม่เกิน 100 ตัวอักษร';
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM positions WHERE name = ?");
        $check->execute([$name]);
        if ($check->fetchColumn() > 0) {
            $error = "ตำแหน่ง '{$name}' มีอยู่แล้ว";
        } else {
            $next = (int) $pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM positions")->fetchColumn();
            $pdo->prepare("INSERT INTO positions (name, sort_order) VALUES (?, ?)")->execute([$name, $next]);
            $success = "เพิ่มตำแหน่ง '{$name}' เรียบร้อยแล้ว";
        }
    }
}

// แก้ไขตำแหน่ง
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_pos'])) {
    $id   = (int) $_POST['id'];
    $name = trim($_POST['name'] ?? '');
    if (empty($name)) {
        $error = 'กรุณากรอกชื่อตำแหน่ง/หน้าที่';
    } elseif (mb_strlen($name, 'UTF-8') > 100) {
        $error = 'ชื่อตำแหน่ง/หน้าที่ต้องไม่เกิน 100 ตัวอักษร';
    } else {
        $check = $pdo->prepare("SELECT COUNT(*) FROM positions WHERE name = ? AND id != ?");
        $check->execute([$name, $id]);
        if ($check->fetchColumn() > 0) {
            $error = "ตำแหน่ง '{$name}' มีอยู่แล้ว";
        } else {
            $pdo->prepare("UPDATE positions SET name = ? WHERE id = ?")->execute([$name, $id]);
            $success = 'แก้ไขตำแหน่งเรียบร้อยแล้ว';
        }
    }
}

// ลบตำแหน่ง
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_pos'])) {
    $id = (int) $_POST['id'];

    // เช็คก่อนว่ามีผู้ใช้งานใช้ตำแหน่งนี้อยู่กี่คน
    $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE position_id = ?");
    $check->execute([$id]);
    $userCount = $check->fetchColumn();

    if ($userCount > 0) {
        $error = "ไม่สามารถลบตำแหน่งนี้ได้ เนื่องจากมีผู้ใช้งานอยู่ {$userCount} คน กรุณาย้ายผู้ใช้งานออกก่อน";
    } else {
        $pdo->prepare("DELETE FROM positions WHERE id = ?")->execute([$id]);
        $success = 'ลบตำแหน่งเรียบร้อยแล้ว';
    }
}

// เลื่อนตำแหน่งขึ้น/ลง
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['move_pos'])) {
    $id  = (int) $_POST['id'];
    $dir = (($_POST['dir'] ?? '') === 'up') ? -1 : 1;

    $ids = array_map('intval', $pdo->query("SELECT id FROM positions ORDER BY sort_order, id")->fetchAll(PDO::FETCH_COLUMN));
    $idx = array_search($id, $ids, true);

    if ($idx !== false && isset($ids[$idx + $dir])) {
        $swap = $idx + $dir;
        [$ids[$idx], $ids[$swap]] = [$ids[$swap], $ids[$idx]];

        // เรียงลำดับใหม่ 1..n ทั้งหมด (กันค่าซ้ำ)
        $pdo->beginTransaction();
        $upd = $pdo->prepare("UPDATE positions SET sort_order = ? WHERE id = ?");
        foreach ($ids as $n => $pid) {
            $upd->execute([$n + 1, $pid]);
        }
        $pdo->commit();
    }
    header('Location: manage_positions.php');
    exit;
}

// ดึงรายการตำแหน่ง (เรียงตามที่จัดไว้)
$positions = $pdo->query("SELECT * FROM positions ORDER BY sort_order, id")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<style>
.page-title { font-size: 18px; font-weight: 500; margin: 0 0 14px; }
.btn-add { background: #16a34a; color: #fff; border: none; border-radius: 7px; padding: 9px 18px; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 16px; }
.btn-add:hover { background: #15803d; }
.section-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden; }
table { width: 100%; border-collapse: collapse; font-size: 13px; }
thead tr { background: #eef3fb; }
th { padding: 12px 16px; text-align: center; font-weight: 600; font-size: 13px; color: #374151; border-bottom: 1px solid #e5e7eb; }
td { padding: 12px 16px; border-top: 1px solid #f3f4f6; vertical-align: middle; text-align: center; }
tr:hover td { background: #f9fafb; }
.btn-edit { background: #16a34a; color: #fff; border: none; border-radius: 6px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
.btn-edit:hover { background: #15803d; }
.move-group { display: inline-flex; flex-direction: column; gap: 4px; margin: 0; }
.btn-move { background: #f3f4f6; color: #475569; border: 1px solid #e5e7eb; border-radius: 6px; width: 34px; height: 24px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: 11px; padding: 0; transition: all 0.15s ease; }
.btn-move:hover:not(:disabled) { background: #dbeafe; border-color: #93c5fd; color: #1d4ed8; }
.btn-move:active:not(:disabled) { transform: scale(0.92); }
.btn-move:disabled { opacity: 0.4; cursor: not-allowed; }
.btn-del { background: #f59e0b; color: #fff; border: none; border-radius: 6px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
.btn-del:hover { background: #d97706; }
.alert-ok { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; border-radius: 8px; padding: 10px 16px; font-size: 13px; margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
.alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px; padding: 10px 16px; font-size: 13px; margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
</style>

<p class="page-title">ตำแหน่ง/หน้าที่</p>

<?php if ($success): ?>
<div class="alert-ok"><i class="bi bi-check-circle"></i><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert-err"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<button class="btn-add" data-bs-toggle="modal" data-bs-target="#modalAddPos">
    <i class="bi bi-plus-circle"></i> เพิ่มตำแหน่ง
</button>

<div class="section-card">
    <table>
        <thead>
            <tr>
                <th style="width:100px;">ลำดับ</th>
                <th style="text-align:left;">ชื่อตำแหน่ง/หน้าที่</th>
                <th style="width:100px;">ย้าย</th>
                <th style="width:100px;">แก้ไข</th>
                <th style="width:100px;">ลบ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($positions as $i => $p): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td style="text-align:left;"><?= htmlspecialchars($p['name']) ?></td>
                <td>
                    <form method="POST" class="move-group">
                        <?= csrfInput() ?>
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="move_pos" value="1">
                        <button type="submit" name="dir" value="up" class="btn-move" title="เลื่อนขึ้น"
                                <?= $i === 0 ? 'disabled' : '' ?>>
                            <i class="bi bi-caret-up-fill"></i>
                        </button>
                        <button type="submit" name="dir" value="down" class="btn-move" title="เลื่อนลง"
                                <?= $i === count($positions) - 1 ? 'disabled' : '' ?>>
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </form>
                </td>
                <td>
                    <button class="btn-edit"
                            data-bs-toggle="modal" data-bs-target="#modalEditPos"
                            data-id="<?= $p['id'] ?>"
                            data-name="<?= htmlspecialchars($p['name']) ?>"
                            title="แก้ไข">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                </td>
                <td>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('ยืนยันลบตำแหน่ง \'<?= htmlspecialchars($p['name'], ENT_QUOTES) ?>\'?')">
                        <?= csrfInput() ?>
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" name="delete_pos" class="btn-del" title="ลบ">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($positions)): ?>
            <tr><td colspan="5" style="color:#9ca3af; padding:2rem;">ไม่มีข้อมูลตำแหน่ง/หน้าที่</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal เพิ่มตำแหน่ง -->
<div class="modal fade" id="modalAddPos" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size:15px; font-weight:500;">
                    <i class="bi bi-plus-circle me-2"></i>เพิ่มตำแหน่ง/หน้าที่
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <?= csrfInput() ?>
                <div class="modal-body">
                    <label class="form-label" style="font-size:13px;">ชื่อตำแหน่ง/หน้าที่</label>
                    <input type="text" name="name" class="form-control" required maxlength="100" placeholder="กรอกชื่อตำแหน่ง/หน้าที่">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="add_pos" class="btn btn-sm btn-success">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal แก้ไขตำแหน่ง -->
<div class="modal fade" id="modalEditPos" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-size:15px; font-weight:500;">
                    <i class="bi bi-pencil-fill me-2"></i>แก้ไขตำแหน่ง/หน้าที่
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <?= csrfInput() ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editPosId">
                    <label class="form-label" style="font-size:13px;">ชื่อตำแหน่ง/หน้าที่</label>
                    <input type="text" name="name" id="editPosName" class="form-control" required maxlength="100">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="edit_pos" class="btn btn-sm btn-success">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('modalEditPos').addEventListener('show.bs.modal', e => {
    const btn = e.relatedTarget;
    document.getElementById('editPosId').value   = btn.getAttribute('data-id');
    document.getElementById('editPosName').value = btn.getAttribute('data-name');
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>