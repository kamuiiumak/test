<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$role = $_SESSION['role'] ?? 'student';
$isAdmin = ($role === 'admin');
?>

<style>
/* ===== GLASSMORPHISM BASE ===== */
.glass-container {
    background: rgba(255,255,255,0.87);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.45);
    box-shadow: 0 8px 32px rgba(31,38,135,0.07);
    border-radius: 18px; padding: 24px; overflow: hidden;
    transition: box-shadow 0.3s;
}
.glass-container:hover { box-shadow: 0 12px 40px rgba(254,158,199,0.15); }

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
.fade-in-up { animation: fadeInUp .5s cubic-bezier(.16,1,.3,1) both; }
.d1{animation-delay:.08s}.d2{animation-delay:.16s}.d3{animation-delay:.24s}

/* ===== PAGE TITLE ===== */
.page-title { font-weight:800; color:#2d3748; position:relative; display:inline-block; }
.page-title::after {
    content:'';position:absolute;width:40px;height:4px;
    background:linear-gradient(90deg,var(--primary-color),var(--primary-dark));
    bottom:-6px;left:0;border-radius:4px;
}

/* ===== PROFILE HERO CARD ===== */
.profile-hero {
    background: linear-gradient(135deg, #FE9EC7 0%, #f07ea8 50%, #e8608e 100%);
    border-radius: 18px; color: #fff; padding: 28px 32px;
    display: flex; align-items: center; gap: 24px;
    box-shadow: 0 8px 30px rgba(254,158,199,0.35);
    position: relative; overflow: hidden;
}
.profile-hero::before {
    content:''; position:absolute; right:-30px; top:-30px;
    width:200px; height:200px; border-radius:50%;
    background: rgba(255,255,255,0.08);
}
.profile-hero::after {
    content:''; position:absolute; right:40px; top:40px;
    width:120px; height:120px; border-radius:50%;
    background: rgba(255,255,255,0.06);
}
.profile-avatar {
    width: 72px; height: 72px; border-radius: 18px;
    background: rgba(255,255,255,0.25); display:flex;
    align-items:center; justify-content:center; font-size:2rem;
    border: 3px solid rgba(255,255,255,0.4); flex-shrink:0; position:relative;z-index:1;
}
.profile-info { position:relative;z-index:1; flex-grow:1; }
.profile-name { font-size:1.6rem; font-weight:800; margin-bottom:4px; }
.profile-meta { font-size:.92rem; opacity:.85; }
.profile-badge {
    background:rgba(255,255,255,.22); border:1px solid rgba(255,255,255,.3);
    padding:5px 14px; border-radius:20px; font-size:.82rem; font-weight:600;
    display:inline-flex; align-items:center; gap:6px; margin-top:8px;
}

/* ===== STATS MINI CARDS ===== */
.mini-stat {
    background:rgba(255,255,255,.25); border:1px solid rgba(255,255,255,.35);
    border-radius:12px; padding:14px 18px; text-align:center;
    position:relative;z-index:1; flex:1; min-width:80px;
}
.mini-stat-num { font-size:1.8rem; font-weight:800; line-height:1; }
.mini-stat-lbl { font-size:.75rem; opacity:.8; margin-top:2px; }

/* ===== FILTER CONTROLS ===== */
.form-select-custom, .form-control-custom {
    border:2px solid #e2e8f0; border-radius:10px; padding:10px 14px;
    font-size:.95rem; color:#4a5568; background:rgba(255,255,255,.9); transition:all .3s;
}
.form-select-custom:focus, .form-control-custom:focus {
    border-color:var(--primary-color); box-shadow:0 0 0 4px rgba(254,158,199,.15); outline:none;
}

/* ===== TIMETABLE GRID ===== */
.tt-wrapper { overflow-x:auto; padding-bottom:8px; }
.tt-table   { width:100%; min-width:860px; border-collapse:separate; border-spacing:6px; }
.tt-table th {
    background:#f8fafc; color:#475569; font-weight:700; text-align:center;
    padding:12px 8px; border-radius:10px; border:1px solid #e2e8f0; font-size:.88rem;
}
.tt-table th.time-col { color:#94a3b8; font-size:.82rem; }
.tt-table td {
    background:#fafbfc; border-radius:10px; border:1px dashed #cbd5e1;
    text-align:center; vertical-align:middle; height:115px; padding:4px; min-width:130px;
}
.tt-table td.day-header {
    background:#fff; font-weight:800; font-size:.95rem; color:#334155;
    border:1px solid #e2e8f0; width:80px; min-width:80px;
    border-left:6px solid #FE9EC7;
}
.tt-table td.day-header.day-Monday    { border-left-color:#fbbf24; }
.tt-table td.day-header.day-Tuesday   { border-left-color:#f472b6; }
.tt-table td.day-header.day-Wednesday { border-left-color:#34d399; }
.tt-table td.day-header.day-Thursday  { border-left-color:#fb923c; }
.tt-table td.day-header.day-Friday    { border-left-color:#60a5fa; }

.lunch-td {
    background:repeating-linear-gradient(45deg,#f1f5f9,#f1f5f9 10px,#f8fafc 10px,#f8fafc 20px)!important;
    border:1px solid #e2e8f0!important; word-break:normal; white-space:nowrap;
    writing-mode:vertical-rl; text-orientation:upright; letter-spacing:3px;
    color:#64748b; font-size:.82rem; font-weight:700; border-radius:10px; width:42px; min-width:42px;
}

/* ===== SUBJECT CARD ===== */
.subject-card {
    background: linear-gradient(145deg,rgba(254,158,199,.08),rgba(255,255,255,.95));
    border: 1px solid rgba(254,158,199,.25); border-radius:10px;
    padding:6px 5px; height:100%; display:flex; flex-direction:column;
    justify-content:center; gap:2px; transition:all .2s ease; cursor:default;
    box-shadow:0 2px 8px rgba(0,0,0,.03);
}
.subject-card:hover { transform:scale(1.03); box-shadow:0 8px 20px rgba(254,158,199,.2); z-index:5; position:relative; }
.sc-code    { font-weight:800; color:var(--primary-dark); font-size:.82rem; }
.sc-name    { font-size:.79rem; color:#334155; font-weight:600; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.3; }
.sc-teacher { font-size:.72rem; color:#64748b; margin-top:2px; }
.sc-loc     { font-size:.70rem; font-weight:700; color:#0284c7; background:#e0f2fe; padding:2px 6px; border-radius:4px; align-self:center; margin-top:3px; }
.sc-credits { font-size:.68rem; background:#f0fdf4; color:#16a34a; padding:1px 5px; border-radius:4px; align-self:center; }
/* Day-tinted card accent */
.sc-Monday    { border-top:3px solid #fbbf24; }
.sc-Tuesday   { border-top:3px solid #f472b6; }
.sc-Wednesday { border-top:3px solid #34d399; }
.sc-Thursday  { border-top:3px solid #fb923c; }
.sc-Friday    { border-top:3px solid #60a5fa; }

/* ===== NO DATA EMPTY STATE ===== */
.empty-state { text-align:center; padding:48px 0; }
.empty-icon  { font-size:4rem; opacity:.15; margin-bottom:16px; }

/* ===== LEGEND ===== */
.legend-row { display:flex; gap:12px; flex-wrap:wrap; }
.legend-dot { display:inline-block; width:14px; height:14px; border-radius:3px; margin-right:5px; }
</style>

<!-- ===== PAGE HEADER ===== -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 fade-in-up">
    <div>
        <h2 class="h3 page-title mb-2"><i class="fas fa-table me-2 text-primary"></i>ตารางเรียนของฉัน</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-clock me-1 text-success"></i>แสดงตารางเรียนเป็นรายสัปดาห์ (จันทร์ – ศุกร์)</p>
    </div>
</div>

<!-- ===== ADMIN FILTER (Admin only) ===== -->
<?php if ($isAdmin): ?>
<div class="glass-container mb-4 fade-in-up d1">
    <p class="text-muted small mb-2 fw-bold"><i class="fas fa-shield-alt text-danger me-1"></i>Admin: กรองตามชั้นเรียนหรือครู (ไม่เลือก = โหลดจาก Session อัตโนมัติ)</p>
    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label text-muted small fw-bold text-uppercase mb-1">ระดับชั้นเรียน</label>
            <select id="admin_class" class="form-select form-select-custom">
                <option value="">-- เลือกชั้นเรียน --</option>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label text-muted small fw-bold text-uppercase mb-1">คุณครูผู้สอน</label>
            <select id="admin_teacher" class="form-select form-select-custom">
                <option value="">-- เลือกครู --</option>
            </select>
        </div>
        <div class="col-md-2">
            <button id="adminFilterBtn" class="btn w-100 fw-bold text-white" style="background:linear-gradient(135deg,var(--primary-color),var(--primary-dark));height:46px;border-radius:10px;">
                <i class="fas fa-search me-1"></i>โหลด
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ===== PROFILE HERO ===== -->
<div class="profile-hero mb-4 fade-in-up d1" id="profileHero" style="display:none!important;">
    <div class="profile-avatar" id="profileIcon"><i class="fas fa-user-graduate"></i></div>
    <div class="profile-info">
        <div class="profile-name" id="profileName">กำลังโหลด...</div>
        <div class="profile-meta" id="profileMeta"></div>
        <div class="profile-badge" id="profileBadge"><i class="fas fa-id-card me-1"></i>...</div>
    </div>
    <div class="d-flex gap-3 ms-auto" id="profileStats"></div>
</div>

<!-- ===== TIMETABLE ===== -->
<div class="glass-container fade-in-up d2" id="ttContainer">
    <!-- Empty state initial -->
    <div class="empty-state" id="loadingState">
        <div class="empty-icon"><i class="fas fa-spinner fa-spin text-primary"></i></div>
        <p class="text-muted fw-bold">กำลังโหลดตารางเรียน...</p>
    </div>
    <div class="empty-state d-none" id="emptyState">
        <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
        <h5 class="text-muted fw-bold">ยังไม่มีข้อมูลตารางเรียน</h5>
        <p class="text-muted small">บัญชีนี้ยังไม่ได้ผูกกับนักเรียน/ครู หรือยังไม่มีตารางสอนในระบบ</p>
    </div>
    <div class="d-none" id="ttMain">
        <!-- Legend -->
        <div class="legend-row mb-3">
            <span><span class="legend-dot" style="background:#fbbf24"></span>วันจันทร์</span>
            <span><span class="legend-dot" style="background:#f472b6"></span>วันอังคาร</span>
            <span><span class="legend-dot" style="background:#34d399"></span>วันพุธ</span>
            <span><span class="legend-dot" style="background:#fb923c"></span>วันพฤหัสบดี</span>
            <span><span class="legend-dot" style="background:#60a5fa"></span>วันศุกร์</span>
        </div>
        <div class="tt-wrapper">
            <table class="tt-table">
                <thead>
                    <tr>
                        <th class="time-col" style="width:80px">วัน / เวลา</th>
                        <th>08:30<br><span class="text-muted fw-normal" style="font-size:.72rem">09:30</span></th>
                        <th>09:30<br><span class="text-muted fw-normal" style="font-size:.72rem">10:30</span></th>
                        <th>10:30<br><span class="text-muted fw-normal" style="font-size:.72rem">11:30</span></th>
                        <th class="time-col" style="width:42px!important;min-width:42px!important;max-width:42px; font-size:.75rem;opacity:.5;">พัก</th>
                        <th>12:30<br><span class="text-muted fw-normal" style="font-size:.72rem">13:30</span></th>
                        <th>13:30<br><span class="text-muted fw-normal" style="font-size:.72rem">14:30</span></th>
                        <th>14:30<br><span class="text-muted fw-normal" style="font-size:.72rem">15:30</span></th>
                    </tr>
                </thead>
                <tbody id="ttBody"></tbody>
            </table>
        </div>
        <!-- Weekly summary row -->
        <div class="mt-4 pt-3 border-top" id="weekSummary"></div>
    </div>
</div>

<script>
$(document).ready(function() {
    const TIME_SLOTS = [
        { start:'08:30', end:'09:30' },
        { start:'09:30', end:'10:30' },
        { start:'10:30', end:'11:30' },
        // LUNCH GAP
        { start:'12:30', end:'13:30' },
        { start:'13:30', end:'14:30' },
        { start:'14:30', end:'15:30' },
    ];
    const DAYS = [
        { id:'Monday',    name:'จันทร์',      short:'จ' },
        { id:'Tuesday',   name:'อังคาร',      short:'อ' },
        { id:'Wednesday', name:'พุธ',         short:'พ' },
        { id:'Thursday',  name:'พฤหัสบดี',   short:'พฤ' },
        { id:'Friday',    name:'ศุกร์',       short:'ศ' },
    ];

    // ===== ADMIN DROPDOWNS =====
    <?php if ($isAdmin): ?>
    $.get('api/classes_api.php?action=fetch_classes', function(r) {
        if (r.status !== 'success') return;
        let h = '<option value="">-- เลือกชั้นเรียน --</option>';
        r.data.forEach(c => h += `<option value="${c.id}">${c.class_name}</option>`);
        $('#admin_class').html(h);
    });
    $.get('api/teachers_api.php?action=fetch', function(r) {
        if (r.status !== 'success') return;
        let h = '<option value="">-- เลือกครู --</option>';
        r.data.forEach(t => h += `<option value="${t.id}">${t.fullname}</option>`);
        $('#admin_teacher').html(h);
    });
    $('#adminFilterBtn').click(function() {
        const cls = $('#admin_class').val();
        const tch = $('#admin_teacher').val();
        loadTimetable('api/schedules_api.php?action=fetch_mine&class_id=' + cls + '&teacher_id=' + tch);
    });
    <?php endif; ?>

    // ===== LOAD TIMETABLE =====
    function loadTimetable(apiUrl) {
        $('#loadingState').removeClass('d-none');
        $('#emptyState').addClass('d-none');
        $('#ttMain').addClass('d-none');
        $('#profileHero').css('display','none');

        $.get(apiUrl, function(res) {
            $('#loadingState').addClass('d-none');

            if (res.status !== 'success' || !res.data) {
                $('#emptyState').removeClass('d-none');
                return;
            }

            // ===== PROFILE HERO =====
            const p = res.profile || {};
            const isTeacher = p.type === 'teacher';
            $('#profileIcon').html(isTeacher ? '<i class="fas fa-chalkboard-teacher"></i>' : '<i class="fas fa-user-graduate"></i>');
            $('#profileName').text(p.name || '—');
            $('#profileBadge').html(`<i class="fas fa-id-card me-1"></i>${p.id || ''}`);
            $('#profileMeta').html(
                isTeacher
                    ? `<i class="fas fa-book me-1"></i>สาขา: ${p.department || '—'}`
                    : `<i class="fas fa-school me-1"></i>ชั้นเรียน: ${res.data[0] ? res.data[0].class_name : '—'}`
            );

            // Mini stats
            const totalPeriods = res.data.length;
            const subjects = [...new Set(res.data.map(r => r.subject_code))].length;
            const perDay = {};
            res.data.forEach(r => { perDay[r.day_of_week] = (perDay[r.day_of_week]||0)+1; });
            const maxPerDay = Math.max(...Object.values(perDay), 0);
            $('#profileStats').html(`
                <div class="mini-stat"><div class="mini-stat-num">${totalPeriods}</div><div class="mini-stat-lbl">คาบ/สัปดาห์</div></div>
                <div class="mini-stat"><div class="mini-stat-num">${subjects}</div><div class="mini-stat-lbl">วิชาทั้งหมด</div></div>
                <div class="mini-stat"><div class="mini-stat-num">${maxPerDay}</div><div class="mini-stat-lbl">สูงสุด/วัน</div></div>
            `);
            $('#profileHero').css('display','flex');

            if (res.data.length === 0) {
                $('#emptyState').removeClass('d-none');
                return;
            }

            // ===== BUILD GRID MAP =====
            const map = {}; // map[day][slotIndex] = item
            res.data.forEach(item => {
                const si = TIME_SLOTS.findIndex(ts => ts.start === item.start_time);
                if (si === -1) return;
                if (!map[item.day_of_week]) map[item.day_of_week] = {};
                if (!map[item.day_of_week][si]) map[item.day_of_week][si] = [];
                map[item.day_of_week][si].push(item);
            });

            // ===== RENDER TABLE ROWS =====
            let html = '';
            DAYS.forEach(day => {
                html += `<tr>`;
                html += `<td class="day-header day-${day.id}">${day.name}</td>`;

                // Slots 0-2 (morning)
                for (let i = 0; i < 3; i++) {
                    html += renderCell(map, day.id, i);
                }

                // Lunch (only first day gets rowspan=5)
                if (day.id === 'Monday') {
                    html += `<td rowspan="5" class="lunch-td">พักเที่ยง</td>`;
                }

                // Slots 3-5 (afternoon)
                for (let i = 3; i < 6; i++) {
                    html += renderCell(map, day.id, i);
                }
                html += `</tr>`;
            });
            $('#ttBody').html(html);

            // ===== WEEK SUMMARY =====
            let sumHtml = '<div class="d-flex flex-wrap gap-3">';
            DAYS.forEach(day => {
                const count = Object.keys(map[day.id] || {}).length;
                const colors = {Monday:'#fbbf24',Tuesday:'#f472b6',Wednesday:'#34d399',Thursday:'#fb923c',Friday:'#60a5fa'};
                sumHtml += `<div style="display:flex;align-items:center;gap:6px">
                    <span style="width:24px;height:24px;border-radius:6px;background:${colors[day.id]};display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:.8rem;font-weight:800">${day.short}</span>
                    <span class="small fw-bold">${day.name}: <strong>${count} คาบ</strong></span>
                </div>`;
            });
            sumHtml += '</div>';
            $('#weekSummary').html(sumHtml);

            $('#ttMain').removeClass('d-none');

        }).fail(function() {
            $('#loadingState').addClass('d-none');
            $('#emptyState').removeClass('d-none');
        });
    }

    function renderCell(map, dayId, slotIdx) {
        const items = (map[dayId] || {})[slotIdx];
        if (!items || items.length === 0) {
            return `<td></td>`;
        }
        // Multiple subjects in same slot (teacher view might have this)
        let inner = items.map(item => `
            <div class="subject-card sc-${item.day_of_week}">
                <div class="sc-code">${escHtml(item.subject_code)}</div>
                <div class="sc-name" title="${escHtml(item.subject_name)}">${escHtml(item.subject_name)}</div>
                <div class="sc-teacher"><i class="fas fa-user-tie" style="font-size:.65rem"></i> ${escHtml(item.teacher_name)}</div>
                <div class="sc-loc"><i class="fas fa-door-open" style="font-size:.65rem"></i> ${escHtml(item.room_name)}</div>
                ${item.credits ? `<div class="sc-credits">${item.credits} หน่วยกิต</div>` : ''}
            </div>
        `).join('');
        return `<td>${inner}</td>`;
    }

    function escHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    // ===== INITIAL AUTO-LOAD =====
    <?php if (!$isAdmin): ?>
    // Non-admin: load own schedule automatically
    loadTimetable('api/schedules_api.php?action=fetch_mine');
    <?php else: ?>
    // Admin: show empty until they choose
    $('#loadingState').addClass('d-none');
    $('#emptyState').removeClass('d-none');
    <?php endif; ?>
});
</script>

<?php require_once 'includes/footer.php'; ?>
