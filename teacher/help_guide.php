<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$is_teacher = ($_SESSION['role'] ?? '') === 'teacher';

$guides = [
    [
        'group'       => 'hardware',
        'group_label' => 'ตัวเครื่อง / อุปกรณ์',
        'badge_bg'    => '#fef2f2',
        'badge_color' => '#dc2626',
        'icon'        => 'bi-projector',
        'icon_bg'     => '#eff6ff',
        'icon_color'  => '#2563eb',
        'title'       => 'โปรเจคเตอร์ / Smart TV ภาพไม่ขึ้น',
        'summary'     => 'จอขึ้น No Signal หรือต่อสายจากคอมพิวเตอร์แล้วไม่แสดงภาพ',
        'device_type' => 'โปรเจคเตอร์ / Smart TV / จอภาพ',
        'keywords'    => 'โปรเจคเตอร์ projector smart tv จอภาพ hdmi vga no signal ภาพไม่ขึ้น',
        'steps'       => [
            'ตรวจสอบปลั๊กไฟและกดสวิตช์เปิดเครื่องโปรเจคเตอร์หรือทีวี (ดูไฟสถานะที่ตัวเครื่อง)',
            'กดปุ่ม Input / Source ที่รีโมตหรือตัวเครื่อง แล้วสลับให้ตรงช่องที่เสียบสาย (เช่น HDMI 1, HDMI 2)',
            'บนคอมพิวเตอร์/โน้ตบุ๊ก กดปุ่ม Windows + P พร้อมกัน แล้วเลือก Duplicate (ทำซ้ำ)',
            'ลองขยับสายสัญญาณ HDMI หรือ VGA ทั้งฝั่งคอมและฝั่งจอให้แน่นอีกครั้ง',
        ],
    ],
    [
        'group'       => 'network',
        'group_label' => 'อินเทอร์เน็ต / Wi-Fi',
        'badge_bg'    => '#ecfdf5',
        'badge_color' => '#059669',
        'icon'        => 'bi-wifi-off',
        'icon_bg'     => '#ecfdf5',
        'icon_color'  => '#059669',
        'title'       => 'ต่อ Wi-Fi / อินเทอร์เน็ตไม่ได้ หรือหลุดบ่อย',
        'summary'     => 'เข้าเว็บไซต์ไม่ได้ สัญญาณขึ้นรูปโลก หรือเชื่อมต่อ Wi-Fi โรงเรียนไม่ติด',
        'device_type' => 'เครือข่าย (Network / Wi-Fi)',
        'keywords'    => 'เน็ต อินเทอร์เน็ต wifi ไวไฟ lan ต่อเน็ตไม่ได้ ช้า หลุดบ่อย',
        'steps'       => [
            'กดปิด Wi-Fi ที่มุมขวาล่างของจอ แล้วเปิดใหม่อีกครั้ง (เช็กว่าไม่ได้เผลอเปิดโหมดเครื่องบิน)',
            'คลิกขวาที่ชื่อ Wi-Fi โรงเรียน เลือก Forget (ลืมเครือข่าย) แล้วเชื่อมต่อและใส่รหัสผ่านใหม่',
            'หากใช้คอมตั้งโต๊ะแบบสาย LAN ให้ลองถอดสายด้านหลังเครื่องออกแล้วเสียบใหม่จนดังคลิก',
            'ลองรีสตาร์ทคอมพิวเตอร์หรือแท็บเล็ต 1 รอบ แล้วทดสอบเปิดเว็บไซต์อื่นดู',
        ],
    ],
    [
        'group'       => 'hardware',
        'group_label' => 'ตัวเครื่อง / อุปกรณ์',
        'badge_bg'    => '#fef2f2',
        'badge_color' => '#dc2626',
        'icon'        => 'bi-printer',
        'icon_bg'     => '#fffbeb',
        'icon_color'  => '#d97706',
        'title'       => 'เครื่องปริ้นพิมพ์ไม่ออก / คิวงานค้าง',
        'summary'     => 'กดสั่งพิมพ์แล้วเครื่องเงียบ ไฟเตือนกะพริบ หรือสั่งพิมพ์ผิดเครื่อง',
        'device_type' => 'เครื่องพิมพ์ (Printer / สแกนเนอร์)',
        'keywords'    => 'ปริ้น พิมพ์ printer กระดาษติด หมึก ไฟกระพริบ สแกนเนอร์',
        'steps'       => [
            'เช็กว่าเปิดสวิตช์เครื่องปริ้นแล้ว มีกระดาษในถาด และไม่มีไฟสีส้ม/แดงกะพริบ (กระดาษติดหรือหมึกหมด)',
            'ตรวจสาย USB ที่ต่อเข้าคอมพิวเตอร์ว่าเสียบแน่น หรือถ้าเป็นเครื่องไร้สายให้เช็กว่าต่อ Wi-Fi วงเดียวกัน',
            'ตอนกดสั่ง Print ดูช่องชื่อเครื่องพิมพ์ว่าเลือกชื่อรุ่นเครื่องจริงอยู่ (ไม่ใช่ Microsoft Print to PDF)',
            'ลองปิดเครื่องปริ้น ถอดปลั๊กทิ้งไว้ 10 วินาที แล้วเปิดใหม่เพื่อให้เครื่องล้างคิวงานที่ค้าง',
        ],
    ],
    [
        'group'       => 'hardware',
        'group_label' => 'ตัวเครื่อง / อุปกรณ์',
        'badge_bg'    => '#fef2f2',
        'badge_color' => '#dc2626',
        'icon'        => 'bi-pc-display-horizontal',
        'icon_bg'     => '#eff6ff',
        'icon_color'  => '#1d4ed8',
        'title'       => 'คอมพิวเตอร์เปิดไม่ติด / หน้าจอค้าง',
        'summary'     => 'กดปุ่มเปิดแล้วหน้าจอดำ เม้าส์ขยับไม่ได้ หรือเครื่องค้างไม่ตอบสนอง',
        'device_type' => 'คอมพิวเตอร์ / โน้ตบุ๊ก',
        'keywords'    => 'คอม คอมพิวเตอร์ โน้ตบุ๊ก เปิดไม่ติด จอดำ ค้าง เมาส์ คีย์บอร์ด ปลั๊กไฟ',
        'steps'       => [
            'ตรวจสอบสวิตช์ปลั๊กพ่วง ไฟที่ปลั๊ก และสายไฟด้านหลังตัวเครื่องและหน้าจอว่าเสียบแน่นสนิท',
            'สังเกตปุ่มเปิดที่หน้าจอแยก ว่าเปิดสวิตช์จอแล้วหรือยัง (คอมบางเครื่องเปิดติดแล้วแต่จอยังปิดอยู่)',
            'หากเครื่องค้างขยับเมาส์ไม่ได้ ลองกดปุ่ม Ctrl + Alt + Delete เพื่อปิดโปรแกรมที่ค้าง',
            'ถ้ายังค้างนิ่ง ให้กดปุ่ม Power ที่ตัวเครื่องค้างไว้ 5-10 วินาทีจนดับ แล้วรอสักครู่ค่อยกดเปิดใหม่',
        ],
    ],
    [
        'group'       => 'hardware',
        'group_label' => 'ตัวเครื่อง / อุปกรณ์',
        'badge_bg'    => '#fef2f2',
        'badge_color' => '#dc2626',
        'icon'        => 'bi-volume-mute',
        'icon_bg'     => '#f5f3ff',
        'icon_color'  => '#7c3aed',
        'title'       => 'ไม่มีเสียงออกลำโพง / ไมโครโฟนไม่ดัง',
        'summary'     => 'เปิดคลิปหรือสอนในห้องเรียนแล้วเสียงไม่ออก หรือไมค์ไม่เข้าเครื่อง',
        'device_type' => 'เครื่องเสียง / ไมโครโฟน',
        'keywords'    => 'เสียง ลำโพง ไมค์ ไมโครโฟน ไม่มีเสียง mute หูฟัง',
        'steps'       => [
            'ดูรูปลำโพงที่มุมขวาล่างของจอ Windows ว่าไม่ถูกปิดเสียง (ไม่มีเครื่องหมายกากบาท) และเลื่อนเสียงขึ้น',
            'คลิกที่รูปลำโพงมุมขวาล่าง แล้วกดลูกศรข้างแถบเสียง เพื่อสลับเลือก Output เป็นลำโพงหรือ HDMI ที่ใช้อยู่',
            'เช็กแจ็คสายเสียงสีเขียว/สายลำโพงที่เสียบหลังเครื่องหรือข้างโน้ตบุ๊ก รวมถึงปุ่ม Volume ที่ตัวลำโพง',
            'หากเป็นไมโครโฟนไร้สาย ให้ตรวจถ่าน/แบตเตอรี่และไฟสัญญาณที่ตัวรับด้วย',
        ],
    ],
    [
        'group'       => 'software',
        'group_label' => 'โปรแกรม / ระบบงาน',
        'badge_bg'    => '#eff6ff',
        'badge_color' => '#2563eb',
        'icon'        => 'bi-window-x',
        'icon_bg'     => '#eff6ff',
        'icon_color'  => '#2563eb',
        'title'       => 'เข้าเว็บระบบงานโรงเรียนไม่ได้ (ปพ.5 / สอบออนไลน์)',
        'summary'     => 'หน้าเว็บโหลดไม่ขึ้น ล็อกอินไม่ผ่าน หรือหน้าจอค้างข้อมูลเก่า',
        'device_type' => 'ระบบงานโรงเรียน (ปพ.5 / สอบออนไลน์)',
        'keywords'    => 'เว็บ ระบบงาน ปพ.5 สอบออนไลน์ เข้าระบบไม่ได้ รหัสผ่าน โปรแกรม error ค้าง',
        'steps'       => [
            'ลองเปิดหน้าเว็บในโหมดไม่ระบุตัวตน (กด Ctrl + Shift + N) หรือเปลี่ยนเบราว์เซอร์เป็น Chrome / Edge',
            'ทดสอบเปิดเว็บไซต์อื่นดู เพื่อเช็กว่าปัญหาไม่ได้เกิดจากอินเทอร์เน็ตหลุด',
            'กด Ctrl + F5 เพื่อล้างแคชหน้าเว็บที่ค้างแล้วโหลดข้อมูลล่าสุดขึ้นมาใหม่',
            'หากลืมรหัสผ่านหรือขึ้นข้อความสิทธิ์ไม่ถูกต้อง สามารถแจ้งซ่อม/แจ้งผู้ดูแลระบบรีเซ็ตให้ได้เลย',
        ],
    ],
];
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<style>
.guide-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 20px;
}
.guide-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 4px; }
.guide-sub { font-size: 13px; color: #64748b; margin: 0; }
.guide-toolbar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
.guide-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
.guide-tab {
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 500;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.15s ease;
}
.guide-tab:hover { background: #f1f5f9; color: #0f172a; }
.guide-tab.active { background: #2563eb; color: #ffffff; border-color: #2563eb; font-weight: 600; }

.guide-search-wrap { position: relative; min-width: 240px; flex: 0 1 300px; }
.guide-search-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; }
.guide-search-input {
    width: 100%;
    padding: 8px 12px 8px 34px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    color: #0f172a;
    outline: none;
}
.guide-search-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }

.guide-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}
.guide-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}
.guide-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px -4px rgba(15, 23, 42, 0.07); }
.guide-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}
.guide-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.guide-badge {
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
}
.guide-card-title { font-size: 15.5px; font-weight: 700; color: #0f172a; margin: 0 0 4px; line-height: 1.35; }
.guide-card-summary { font-size: 12.5px; color: #64748b; margin: 0 0 14px; line-height: 1.45; }

.guide-steps {
    list-style: none;
    padding: 0;
    margin: 0 0 18px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.guide-steps li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 13px;
    color: #334155;
    line-height: 1.5;
}
.guide-step-num {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #eff6ff;
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 2px;
}
.guide-card-foot {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.btn-report-issue {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    background: #eff6ff;
    color: #1d4ed8;
    transition: all 0.15s ease;
}
.btn-report-issue:hover { background: #2563eb; color: #ffffff; }

.guide-cta {
    background: linear-gradient(135deg, #eff6ff, #f8fafc);
    border: 1px solid #bfdbfe;
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}
.btn-cta-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff !important;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
}
.btn-cta-primary:hover { transform: translateY(-1px); }
</style>

<div class="guide-header">
    <div>
        <h4 class="guide-title"><i class="bi bi-journal-check me-2" style="color:#2563eb;"></i>คู่มือแก้ปัญหา IT เบื้องต้นด้วยตนเอง</h4>
        <p class="guide-sub">ตรวจสอบวิธีแก้ปัญหาที่พบบ่อยในห้องเรียนและสำนักงาน ก่อนเปิดใบงานแจ้งซ่อม</p>
    </div>
    <?php if ($is_teacher): ?>
        <a href="<?= BASE_URL ?>/teacher/submit_ticket.php" class="btn-cta-primary">
            <i class="bi bi-plus-circle"></i> เปิดใบงานแจ้งซ่อม
        </a>
    <?php endif; ?>
</div>

<div class="guide-toolbar">
    <div class="guide-tabs" id="guideFilterTabs">
        <button type="button" class="guide-tab active" data-group="all">ทั้งหมด (<?= count($guides) ?>)</button>
        <button type="button" class="guide-tab" data-group="hardware">ตัวเครื่อง / อุปกรณ์</button>
        <button type="button" class="guide-tab" data-group="network">อินเทอร์เน็ต / Wi-Fi</button>
        <button type="button" class="guide-tab" data-group="software">โปรแกรม / ระบบงาน</button>
    </div>
    <div class="guide-search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="guideSearchInput" class="guide-search-input" placeholder="ค้นหาอาการ เช่น โปรเจคเตอร์, Wi-Fi, ปริ้น...">
    </div>
</div>

<div class="guide-grid" id="guideGrid">
    <?php foreach ($guides as $g): ?>
        <?php
            $ticketHref = BASE_URL . '/teacher/submit_ticket.php?category=' . urlencode($g['group'])
                        . '&device_type=' . urlencode($g['device_type']);
        ?>
        <div class="guide-card"
             data-group="<?= htmlspecialchars($g['group']) ?>"
             data-keywords="<?= htmlspecialchars(mb_strtolower($g['title'] . ' ' . $g['summary'] . ' ' . $g['keywords'], 'UTF-8')) ?>">
            <div class="guide-card-top">
                <div class="guide-icon-box" style="background:<?= $g['icon_bg'] ?>; color:<?= $g['icon_color'] ?>;">
                    <i class="bi <?= $g['icon'] ?>"></i>
                </div>
                <span class="guide-badge" style="background:<?= $g['badge_bg'] ?>; color:<?= $g['badge_color'] ?>;">
                    <?= htmlspecialchars($g['group_label']) ?>
                </span>
            </div>

            <h5 class="guide-card-title"><?= htmlspecialchars($g['title']) ?></h5>
            <p class="guide-card-summary"><?= htmlspecialchars($g['summary']) ?></p>

            <ol class="guide-steps">
                <?php foreach ($g['steps'] as $idx => $step): ?>
                    <li>
                        <span class="guide-step-num"><?= $idx + 1 ?></span>
                        <span><?= htmlspecialchars($step) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>

            <div class="guide-card-foot">
                <span class="text-muted" style="font-size:12px;">ลองแล้วไม่หาย?</span>
                <?php if ($is_teacher): ?>
                    <a href="<?= $ticketHref ?>" class="btn-report-issue">
                        แจ้งซ่อมเรื่องนี้ <i class="bi bi-arrow-right"></i>
                    </a>
                <?php else: ?>
                    <span class="text-muted" style="font-size:12px;">ให้ครู/ผู้ใช้งานเปิดแจ้งซ่อมได้ทันที</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div id="guideEmptyState" class="text-center py-5 bg-white rounded-3 border mb-4" style="display:none;">
    <i class="bi bi-search fs-2 text-muted opacity-50 d-block mb-2"></i>
    <p class="text-muted mb-2">ไม่พบหัวข้อที่ตรงกับคำค้นหา</p>
    <?php if ($is_teacher): ?>
        <a href="<?= BASE_URL ?>/teacher/submit_ticket.php" class="btn-report-issue">
            เปิดใบงานแจ้งซ่อมได้เลย <i class="bi bi-arrow-right"></i>
        </a>
    <?php endif; ?>
</div>

<div class="guide-cta">
    <div>
        <div class="fw-bold text-dark" style="font-size:15px;">ตรวจสอบเบื้องต้นแล้วยังใช้งานไม่ได้ใช่ไหม?</div>
        <div class="text-muted" style="font-size:13px;">สามารถเปิดใบงานแจ้งซ่อมได้ทันที พร้อมระบุสิ่งที่ลองเช็กแล้วเพื่อให้ช่างเข้าแก้ไขได้ไวขึ้น</div>
    </div>
    <?php if ($is_teacher): ?>
        <a href="<?= BASE_URL ?>/teacher/submit_ticket.php" class="btn-cta-primary">
            <i class="bi bi-send"></i> แจ้งซ่อมทันที
        </a>
    <?php endif; ?>
</div>

<script>
const guideTabs = document.querySelectorAll('#guideFilterTabs .guide-tab');
const guideSearch = document.getElementById('guideSearchInput');
const guideCards = document.querySelectorAll('#guideGrid .guide-card');
const guideEmpty = document.getElementById('guideEmptyState');
let activeGroup = 'all';

function filterGuides() {
    const q = (guideSearch?.value || '').trim().toLowerCase();
    let visibleCount = 0;

    guideCards.forEach(card => {
        const matchGroup = activeGroup === 'all' || card.dataset.group === activeGroup;
        const matchText = q === '' || (card.dataset.keywords || '').includes(q);
        const show = matchGroup && matchText;
        card.style.display = show ? 'flex' : 'none';
        if (show) visibleCount++;
    });

    if (guideEmpty) {
        guideEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

guideTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        guideTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        activeGroup = tab.dataset.group || 'all';
        filterGuides();
    });
});

guideSearch?.addEventListener('input', filterGuides);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
