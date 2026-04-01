<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireAuth(['admin']);
require_once 'includes/header.php';
$isAdmin = ($_SESSION['role'] === 'admin');
?>

<style>
/* ===== BASE ===== */
.glass-container {
    background: rgba(255,255,255,0.88);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.5);
    box-shadow: 0 8px 32px rgba(31,38,135,0.07);
    border-radius: 16px; padding: 24px;
    transition: box-shadow .3s;
}
.glass-container:hover { box-shadow: 0 12px 40px rgba(254,158,199,0.14); }

@keyframes fadeInUp { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }
.fade-in-up { animation: fadeInUp .45s cubic-bezier(.16,1,.3,1) forwards; opacity:0; }
.d1{animation-delay:.08s} .d2{animation-delay:.16s} .d3{animation-delay:.24s}

/* ===== PAGE TITLE ===== */
.page-title { font-weight:800; color:#2d3748; position:relative; display:inline-block; }
.page-title::after {
    content:''; position:absolute; width:40px; height:4px;
    background:linear-gradient(90deg,var(--primary-color),var(--primary-dark));
    bottom:-6px; left:0; border-radius:4px;
}

/* ===== ADD BUTTON ===== */
.btn-add {
    background:linear-gradient(135deg,var(--primary-color),var(--primary-dark));
    border:none; color:#fff; padding:11px 22px; border-radius:10px; font-weight:700;
    transition:all .25s; box-shadow:0 4px 14px rgba(254,158,199,.32); font-size:.95rem;
}
.btn-add:hover { transform:translateY(-2px); box-shadow:0 7px 20px rgba(254,158,199,.42); color:#fff; }

/* ===== UNIFIED FILTER PANEL ===== */
.filter-label {
    font-size:.78rem; font-weight:700; text-transform:uppercase;
    color:#94a3b8; letter-spacing:.5px; margin-bottom:6px; display:block;
}
.form-ctrl {
    border:2px solid #e2e8f0; border-radius:10px; padding:10px 14px;
    font-size:.93rem; color:#374151; background:#fff; width:100%;
    transition:border-color .2s, box-shadow .2s;
    font-family:'Kanit',sans-serif;
}
.form-ctrl:focus {
    border-color:var(--primary-color); box-shadow:0 0 0 3px rgba(254,158,199,.18); outline:none;
}

/* Filter Mode Pills */
.filter-mode-group { display:flex; gap:8px; margin-bottom:18px; flex-wrap:wrap; }
.filter-mode-pill {
    padding:7px 18px; border-radius:20px; font-size:.84rem; font-weight:600; cursor:pointer;
    border:2px solid #e2e8f0; background:#fff; color:#64748b; transition:all .2s;
    display:flex; align-items:center; gap:6px; user-select:none;
}
.filter-mode-pill.active {
    background:linear-gradient(135deg,var(--primary-color),var(--primary-dark));
    border-color:transparent; color:#fff; box-shadow:0 3px 10px rgba(254,158,199,.35);
}

/* Filter input groups */
.filter-group { display:none; }
.filter-group.active { display:block; }

/* ===== STUDENT AUTOCOMPLETE ===== */
.search-wrap { position:relative; }
.student-suggestions {
    position:absolute; top:calc(100% + 5px); left:0; right:0; z-index:1000;
    background:#fff; border:2px solid var(--primary-color); border-radius:12px;
    box-shadow:0 12px 32px rgba(254,158,199,.22); max-height:280px; overflow-y:auto; display:none;
}
.sug-item {
    display:flex; align-items:center; gap:12px; padding:11px 16px; cursor:pointer;
    border-bottom:1px solid #f8fafc; transition:background .15s;
}
.sug-item:last-child { border-bottom:none; }
.sug-item:hover { background:#fdf5f9; }
.sug-avatar {
    width:34px; height:34px; border-radius:8px; flex-shrink:0;
    background:linear-gradient(135deg,#FE9EC7,#f07ea8); color:#fff;
    display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem;
}
.sug-name { font-weight:700; font-size:.88rem; color:#1e293b; }
.sug-meta { font-size:.76rem; color:#94a3b8; }
.sug-badge { margin-left:auto; font-size:.73rem; background:#f0f9ff; color:#0284c7; padding:2px 9px; border-radius:6px; font-weight:600; flex-shrink:0; }
.sug-empty { padding:14px; text-align:center; color:#94a3b8; font-size:.85rem; }

/* ===== ACTIVE FILTER BADGE ===== */
.active-filter-badge {
    display:inline-flex; align-items:center; gap:8px;
    background:linear-gradient(135deg,rgba(254,158,199,.15),rgba(254,158,199,.05));
    border:1.5px solid rgba(254,158,199,.4); border-radius:10px;
    padding:8px 14px; font-size:.85rem; font-weight:600; color:var(--primary-dark);
    margin-bottom:18px;
}
.active-filter-badge .badge-close {
    cursor:pointer; background:rgba(240,126,168,.15); border-radius:50%;
    width:20px; height:20px; display:flex; align-items:center; justify-content:center;
    font-size:.75rem; transition:background .15s; margin-left:4px;
}
.active-filter-badge .badge-close:hover { background:rgba(240,126,168,.35); }

/* ===== TIMETABLE GRID ===== */
.tt-wrapper { overflow-x:auto; padding-bottom:10px; }
.tt-table {
    width:100%; min-width:860px; border-collapse:separate; border-spacing:6px;
}
.tt-table th {
    background:#f8fafc; color:#475569; font-weight:700; text-align:center;
    padding:12px 8px; border-radius:10px; border:1px solid #e2e8f0; font-size:.87rem;
}
.tt-table td {
    background:#fafbfc; border-radius:10px; border:1px dashed #cbd5e1;
    text-align:center; vertical-align:middle; height:115px; padding:4px; min-width:130px;
}
.tt-table td.day-cell {
    background:#fff; font-weight:700; font-size:.98rem; color:#334155;
    border:1px solid #e2e8f0; border-left:6px solid #FE9EC7;
    min-width:76px; width:76px;
}
.day-Mon { border-left-color:#fbbf24!important; }
.day-Tue { border-left-color:#f472b6!important; }
.day-Wed { border-left-color:#34d399!important; }
.day-Thu { border-left-color:#fb923c!important; }
.day-Fri { border-left-color:#60a5fa!important; }

.lunch-td {
    background:repeating-linear-gradient(45deg,#f1f5f9,#f1f5f9 10px,#f8fafc 10px,#f8fafc 20px)!important;
    border:1px solid #e2e8f0!important; writing-mode:vertical-rl; text-orientation:upright;
    letter-spacing:4px; color:#94a3b8; font-weight:700; font-size:.78rem;
    border-radius:10px; width:38px; min-width:38px; padding:4px 0;
}

/* ===== SUBJECT CARD ===== */
.subject-card {
    background:linear-gradient(145deg,rgba(254,158,199,.08),rgba(255,255,255,.96));
    border:1px solid rgba(254,158,199,.3); border-radius:9px; padding:6px 5px;
    height:100%; display:flex; flex-direction:column; justify-content:center;
    position:relative; transition:all .2s; cursor:default;
    box-shadow:0 2px 6px rgba(0,0,0,.03);
}
.subject-card:hover { transform:scale(1.03); box-shadow:0 8px 18px rgba(254,158,199,.22); z-index:10; }
.sc-code    { font-weight:800; color:var(--primary-dark); font-size:.8rem; }
.sc-name    { font-size:.77rem; color:#334155; margin:1px 0; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.sc-teacher { font-size:.68rem; color:#64748b; }
.sc-room    { font-size:.68rem; font-weight:700; color:#0284c7; background:#e0f2fe; padding:2px 6px; border-radius:4px; align-self:center; margin-top:3px; }
.sc-class   { font-size:.66rem; color:#94a3b8; }

.btn-del-card {
    position:absolute; top:-6px; right:-6px; width:22px; height:22px; border-radius:50%;
    background:#ef4444; color:#fff; border:2px solid #fff; display:none;
    align-items:center; justify-content:center; font-size:10px; cursor:pointer;
    box-shadow:0 2px 4px rgba(0,0,0,.18); transition:transform .15s;
}
.subject-card:hover .btn-del-card { display:flex; }
.btn-del-card:hover { transform:scale(1.2); }

/* ===== EMPTY STATE ===== */
.empty-state { text-align:center; padding:52px 0; }
.empty-state i { font-size:3.5rem; opacity:.12; margin-bottom:14px; display:block; }

/* ===== MODAL ===== */
.glass-modal { border:none; border-radius:16px; background:rgba(255,255,255,.96); backdrop-filter:blur(20px); box-shadow:0 10px 40px rgba(0,0,0,.1); }
.glass-modal-hdr { border-bottom:2px solid #f1f5f9; background:#fff; border-top-left-radius:16px; border-top-right-radius:16px; }
</style>

<!-- ===== HEADER ===== -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 fade-in-up">
    <div>
        <h2 class="h3 page-title mb-2"><i class="fas fa-calendar-alt me-2 text-primary"></i>จัดระเบียบตารางสอน</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-filter me-1 text-success"></i>กรองตามชั้นเรียน ครูผู้สอน หรือค้นหานักเรียนรายบุคคล</p>
    </div>
    <?php if ($isAdmin): ?>
    <div class="mt-3 mt-md-0">
        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>สร้างตารางเรียนใหม่
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- ===== UNIFIED FILTER CARD ===== -->
<div class="glass-container mb-4 fade-in-up d1">

    <!-- Mode selector pills -->
    <div class="filter-mode-group" id="modeGroup">
        <div class="filter-mode-pill active" data-mode="teacher">
            <i class="fas fa-chalkboard-teacher"></i> ตามครูผู้สอน
        </div>
        <div class="filter-mode-pill" data-mode="student">
            <i class="fas fa-user-graduate"></i> ค้นหานักเรียน
        </div>
    </div>

    <!-- Filter: By Teacher -->
    <div class="filter-group active" id="grp-teacher">
        <label class="filter-label"><i class="fas fa-chalkboard-teacher me-1"></i>เลือกครูผู้สอน</label>
        <div class="row g-2 align-items-center">
            <div class="col">
                <select id="sel-teacher" class="form-ctrl">
                    <option value="">-- กรุณาเลือกครู --</option>
                </select>
            </div>
            <div class="col-auto">
                <button id="btn-reset-t" class="btn btn-light border fw-bold text-secondary px-3" style="height:46px;border-radius:10px;">
                    <i class="fas fa-times me-1"></i>ล้าง
                </button>
            </div>
        </div>
    </div>

    <!-- Filter: By Student -->
    <div class="filter-group" id="grp-student">
        <label class="filter-label"><i class="fas fa-search me-1"></i>พิมพ์ชื่อ หรือ รหัสนักเรียน</label>
        <div class="search-wrap">
            <div style="display:flex;gap:0;align-items:stretch;">
                <span style="border:2px solid #e2e8f0;border-right:none;border-radius:10px 0 0 10px;background:#fff;padding:0 14px;display:flex;align-items:center;">
                    <i class="fas fa-search text-muted" style="font-size:.9rem"></i>
                </span>
                <input type="text" id="stu-search-input" class="form-ctrl"
                    placeholder="เช่น S00001 หรือ นาย สมชาย..."
                    autocomplete="off"
                    style="border-radius:0 10px 10px 0;border-left:none;flex:1;">
            </div>
            <div class="student-suggestions" id="stu-suggestions"></div>
        </div>
        <div class="mt-2 small text-muted"><i class="fas fa-lightbulb text-warning me-1"></i>ระบบจะโหลดตารางเรียนของห้องที่นักเรียนสังกัดโดยอัตโนมัติ</div>
    </div>
</div>

<!-- ===== ACTIVE FILTER INDICATOR ===== -->
<div id="activeFilterBadge" class="active-filter-badge d-none fade-in-up">
    <i class="fas fa-filter"></i>
    <span id="activeFilterText">กำลังดู: —</span>
    <span class="badge-close" id="clearFilterBtn" title="ล้างตัวกรอง"><i class="fas fa-times"></i></span>
</div>

<!-- ===== TIMETABLE CARD ===== -->
<div class="glass-container fade-in-up d2">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="m-0 fw-bold" style="color:var(--primary-dark)">
            <i class="fas fa-th-large me-2"></i>ตารางการสอน
        </h5>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <!-- Day legend -->
            <div class="d-flex gap-2 flex-wrap" style="font-size:.78rem;">
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#fbbf24;margin-right:3px"></span>จันทร์</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#f472b6;margin-right:3px"></span>อังคาร</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#34d399;margin-right:3px"></span>พุธ</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#fb923c;margin-right:3px"></span>พฤหัสฯ</span>
                <span><span style="display:inline-block;width:10px;height:10px;border-radius:2px;background:#60a5fa;margin-right:3px"></span>ศุกร์</span>
            </div>
            <span class="badge bg-light text-dark border" style="font-size:.75rem;"><i class="fas fa-mobile-alt me-1 text-primary"></i>เลื่อนซ้าย-ขวาบนมือถือ</span>
        </div>
    </div>

    <!-- Empty state -->
    <div id="emptyState" class="empty-state">
        <i class="fas fa-calendar-alt text-muted"></i>
        <h5 class="text-muted fw-bold">เลือกตัวกรองเพื่อดูตารางเรียน</h5>
        <p class="text-muted small">กรองตามชั้นเรียน, ครูผู้สอน หรือค้นหาชื่อนักเรียนด้านบน</p>
    </div>

    <!-- Grid -->
    <div id="ttGrid" class="tt-wrapper d-none">
        <table class="tt-table">
            <thead>
                <tr>
                    <th style="width:76px">วัน / เวลา</th>
                    <th>08:30<br><small class="fw-normal text-muted" style="font-size:.72rem">09:30</small></th>
                    <th>09:30<br><small class="fw-normal text-muted" style="font-size:.72rem">10:30</small></th>
                    <th>10:30<br><small class="fw-normal text-muted" style="font-size:.72rem">11:30</small></th>
                    <th style="width:38px;padding:0"><i class="fas fa-utensils text-warning" style="font-size:.9rem"></i></th>
                    <th>12:30<br><small class="fw-normal text-muted" style="font-size:.72rem">13:30</small></th>
                    <th>13:30<br><small class="fw-normal text-muted" style="font-size:.72rem">14:30</small></th>
                    <th>14:30<br><small class="fw-normal text-muted" style="font-size:.72rem">15:30</small></th>
                </tr>
            </thead>
            <tbody id="ttBody"></tbody>
        </table>
    </div>
</div>

<?php if ($isAdmin): ?>
<!-- ===== ADD SCHEDULE MODAL ===== -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-hdr py-3">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-calendar-plus me-2"></i>จัดตารางเรียน / ตารางสอน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addForm">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small">เลือกวัน <span class="text-danger">*</span></label>
                            <select name="day_of_week" class="form-select" style="border-radius:10px;border:2px solid #e2e8f0;" required>
                                <option value="Monday">วันจันทร์</option>
                                <option value="Tuesday">วันอังคาร</option>
                                <option value="Wednesday">วันพุธ</option>
                                <option value="Thursday">วันพฤหัสบดี</option>
                                <option value="Friday">วันศุกร์</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">เวลาเริ่มต้น <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control" style="border-radius:10px;border:2px solid #e2e8f0;" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">เวลาสิ้นสุด <span class="text-danger">*</span></label>
                            <input type="time" name="end_time" class="form-control" style="border-radius:10px;border:2px solid #e2e8f0;" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">ครูผู้สอน <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-select teacher-dd" style="border-radius:10px;border:2px solid #e2e8f0;" required></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">รายวิชา <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select subject-dd" style="border-radius:10px;border:2px solid #e2e8f0;" required></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">ระดับชั้นเรียน <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select class-dd" style="border-radius:10px;border:2px solid #e2e8f0;" required></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">ห้องเรียน <span class="text-danger">*</span></label>
                            <select name="room_id" class="form-select room-dd" style="border-radius:10px;border:2px solid #e2e8f0;" required></select>
                        </div>
                    </div>
                    <div id="collisionBox" class="alert alert-danger mt-3 d-none d-flex align-items-start gap-3">
                        <i class="fas fa-exclamation-triangle fa-lg mt-1 text-danger"></i>
                        <div><h6 class="alert-heading fw-bold mb-1">ตารางเรียนทับซ้อน!</h6><span id="collisionMsg" class="small"></span></div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" id="submitBtn" class="btn-add px-4"><i class="fas fa-save me-2"></i>บันทึกตารางเรียน</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
$(document).ready(function () {
    const isAdmin = <?= $isAdmin ? 'true' : 'false' ?>;

    /* ─── TIME SLOTS ─── */
    const SLOTS = [
        { start:'08:30', end:'09:30' },
        { start:'09:30', end:'10:30' },
        { start:'10:30', end:'11:30' },
        { start:'12:30', end:'13:30' },
        { start:'13:30', end:'14:30' },
        { start:'14:30', end:'15:30' },
    ];
    const DAYS = [
        { id:'Monday',    name:'จันทร์',    css:'day-Mon' },
        { id:'Tuesday',   name:'อังคาร',    css:'day-Tue' },
        { id:'Wednesday', name:'พุธ',       css:'day-Wed' },
        { id:'Thursday',  name:'พฤหัสบดี', css:'day-Thu' },
        { id:'Friday',    name:'ศุกร์',     css:'day-Fri' },
    ];

    /* current filter state */
    let activeMode    = 'teacher';
    let activeTeacherId = null, activeStudentClassId = null;
    let activeLabel   = '';

    /* ─── BUILD GRID ─── */
    function buildGrid() {
        let html = '';
        DAYS.forEach(day => {
            html += `<tr><td class="day-cell ${day.css}">${day.name}</td>`;
            for (let i = 0; i < 3; i++) html += `<td id="c-${day.id}-${i}"></td>`;
            if (day.id === 'Monday') html += `<td rowspan="5" class="lunch-td">พักเที่ยง</td>`;
            for (let i = 3; i < 6; i++) html += `<td id="c-${day.id}-${i}"></td>`;
            html += '</tr>';
        });
        $('#ttBody').html(html);
    }

    /* ─── RENDER CARD ─── */
    function card(item) {
        const del = isAdmin ? `<div class="btn-del-card del-btn" data-id="${item.id}"><i class="fas fa-times"></i></div>` : '';
        return `<div class="subject-card">
            ${del}
            <div class="sc-code">${esc(item.subject_code)}</div>
            <div class="sc-name" title="${esc(item.subject_name)}">${esc(item.subject_name)}</div>
            <div class="sc-teacher"><i class="fas fa-user-tie" style="font-size:.62rem"></i> ${esc(item.teacher_name)}</div>
            <div class="sc-room"><i class="fas fa-door-open" style="font-size:.62rem"></i> ${esc(item.room_name)}</div>
            ${activeMode === 'teacher' ? `<div class="sc-class">${esc(item.class_name)}</div>` : ''}
        </div>`;
    }

    /* ─── FILL GRID ─── */
    function fillGrid(data) {
        buildGrid();
        if (!data || data.length === 0) return;
        data.forEach(item => {
            const si = SLOTS.findIndex(s => s.start === item.start_time);
            if (si < 0) return;
            $(`#c-${item.day_of_week}-${si}`).html(card(item));
        });
    }

    /* ─── LOAD SCHEDULE ─── */
    function loadSchedule(params, label) {
        activeLabel = label;
        Swal.fire({ title:'กำลังโหลดตารางเรียน...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
        $.get('api/schedules_api.php?action=fetch', params, function(res) {
            Swal.close();
            if (res.status !== 'success') { Swal.fire('ผิดพลาด', res.message, 'error'); return; }
            fillGrid(res.data);
            $('#emptyState').addClass('d-none');
            $('#ttGrid').removeClass('d-none');
            $('#activeFilterText').html(`<strong>กำลังดู:</strong> ${label}`);
            $('#activeFilterBadge').removeClass('d-none');
        });
    }

    function resetGrid() {
        $('#ttGrid').addClass('d-none');
        $('#emptyState').removeClass('d-none');
        $('#activeFilterBadge').addClass('d-none');
        $('#stu-search-input').val('');
        activeClassId = activeTeacherId = activeStudentClassId = null;
        activeLabel = '';
    }

    /* ─── MODE PILLS ─── */
    $('#modeGroup .filter-mode-pill').click(function () {
        activeMode = $(this).data('mode');
        $('.filter-mode-pill').removeClass('active');
        $(this).addClass('active');
        $('.filter-group').removeClass('active');
        $(`#grp-${activeMode}`).addClass('active');
        resetGrid();
    });

    /* ─── LOAD DROPDOWNS ─── */
    $.get('api/classes_api.php?action=fetch_classes', function(r) {
        let h = '<option value="">-- กรุณาเลือกชั้นเรียน --</option>';
        if (r.status==='success') r.data.forEach(c => h += `<option value="${c.id}">${c.class_name}</option>`);
        $('.class-dd').html(h);
    });
    $.get('api/teachers_api.php?action=fetch', function(r) {
        let h = '<option value="">-- กรุณาเลือกครู --</option>';
        if (r.status==='success') r.data.forEach(t => h += `<option value="${t.id}">${t.fullname}</option>`);
        $('#sel-teacher, .teacher-dd').html(h);
    });
    $.get('api/subjects_api.php?action=fetch', function(r) {
        let h = '<option value="">-- เลือกรายวิชา --</option>';
        if (r.status==='success') r.data.forEach(s => h += `<option value="${s.id}">[${s.subject_code}] ${s.subject_name}</option>`);
        $('.subject-dd').html(h);
    });
    $.get('api/classes_api.php?action=fetch_classrooms', function(r) {
        let h = '<option value="">-- เลือกห้อง --</option>';
        if (r.status==='success') r.data.forEach(rr => h += `<option value="${rr.id}">${rr.room_name}</option>`);
        $('.room-dd').html(h);
    });

    /* ─── BY TEACHER SELECT ─── */
    $('#sel-teacher').change(function () {
        const id = $(this).val();
        const name = $(this).find('option:selected').text();
        if (!id) { resetGrid(); return; }
        activeTeacherId = id;
        loadSchedule({ teacher_id: id }, `ครูผู้สอน: <em>${name}</em>`);
    });
    $('#btn-reset-t').click(function () { $('#sel-teacher').val('').trigger('change'); });

    /* ─── STUDENT SEARCH AUTOCOMPLETE ─── */
    let searchTimer;
    $('#stu-search-input').on('input', function () {
        const q = $(this).val().trim();
        clearTimeout(searchTimer);
        $('#stu-suggestions').hide();
        if (q.length < 1) { resetGrid(); return; }
        searchTimer = setTimeout(() => {
            $.get('api/schedules_api.php?action=search_students', { q }, function(res) {
                if (res.status !== 'success' || res.data.length === 0) {
                    $('#stu-suggestions').html(`<div class="sug-empty"><i class="fas fa-search me-2"></i>ไม่พบ "<strong>${esc(q)}</strong>"</div>`).show();
                    return;
                }
                let h = '';
                res.data.forEach(s => {
                    h += `<div class="sug-item"
                            data-name="${esc(s.fullname)}"
                            data-sid="${esc(s.student_id)}"
                            data-class-id="${s.class_id||''}"
                            data-class-name="${esc(s.class_name||'ไม่ระบุ')}">
                        <div class="sug-avatar">${esc(s.fullname.charAt(0))}</div>
                        <div>
                            <div class="sug-name">${esc(s.fullname)}</div>
                            <div class="sug-meta"><i class="fas fa-id-card me-1"></i>${esc(s.student_id)} · ${esc(s.class_name||'ยังไม่ระบุ')}</div>
                        </div>
                        <div class="sug-badge"><i class="fas fa-arrow-right me-1"></i>ดูตาราง</div>
                    </div>`;
                });
                $('#stu-suggestions').html(h).show();
            });
        }, 260);
    });

    $(document).on('click', '.sug-item', function () {
        const name    = $(this).data('name');
        const sid     = $(this).data('sid');
        const classId = $(this).data('class-id');
        const cn      = $(this).data('class-name');
        $('#stu-search-input').val(name);
        $('#stu-suggestions').hide();
        if (!classId) {
            Swal.fire('แจ้งเตือน', 'นักเรียนคนนี้ยังไม่ได้จัดชั้นเรียน', 'warning'); return;
        }
        activeStudentClassId = classId;
        loadSchedule({ class_id: classId }, `นักเรียน: <em>${name}</em> (${sid}) · ชั้น ${cn}`);
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-wrap').length) $('#stu-suggestions').hide();
    });

    /* ─── CLEAR FILTER BADGE ─── */
    $('#clearFilterBtn').click(function () {
        resetGrid();
        $('#sel-teacher').val('');
        $('#stu-search-input').val('');
    });

    /* ─── ADMIN: ADD SCHEDULE ─── */
    if (isAdmin) {
        $('#addForm').on('submit', function (e) {
            e.preventDefault();
            $('#collisionBox').addClass('d-none');
            const btn = $('#submitBtn');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังตรวจสอบ...');
            $.post('api/schedules_api.php?action=add', $(this).serialize(), function(res) {
                btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>บันทึกตารางเรียน');
                if (res.status === 'success') {
                    $('#addModal').modal('hide');
                    $('#addForm')[0].reset();
                    Swal.fire({ toast:true, position:'top-end', icon:'success', title:res.message, showConfirmButton:false, timer:3000 });
                    // Refresh current view
                    if (activeTeacherId) $('#sel-teacher').trigger('change');
                    else if (activeStudentClassId) loadSchedule({ class_id: activeStudentClassId }, activeLabel);
                } else {
                    if (res.message.includes('ทับซ้อน')) {
                        $('#collisionMsg').text(res.message);
                        $('#collisionBox').removeClass('d-none').hide().fadeIn();
                    } else Swal.fire('ข้อผิดพลาด', res.message, 'error');
                }
            }).fail(() => {
                btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>บันทึกตารางเรียน');
                Swal.fire('ผิดพลาด', 'Server error', 'error');
            });
        });

        $(document).on('click', '.del-btn', function () {
            const id = $(this).data('id');
            const cardEl = $(this).parent('.subject-card');
            Swal.fire({
                title:'ต้องการลบวิชานี้?', text:'ไม่สามารถย้อนกลับได้', icon:'warning',
                showCancelButton:true, confirmButtonColor:'#ef4444', cancelButtonColor:'#cbd5e1',
                confirmButtonText:'<i class="fas fa-trash me-1"></i>ยืนยันลบ', cancelButtonText:'ยกเลิก'
            }).then(r => {
                if (!r.isConfirmed) return;
                $.post('api/schedules_api.php?action=delete', { id }, function(res) {
                    if (res.status === 'success') {
                        cardEl.fadeOut(250, function(){ $(this).remove(); });
                        Swal.fire({ toast:true, position:'top-end', icon:'success', title:res.message, showConfirmButton:false, timer:3000 });
                    } else Swal.fire('ผิดพลาด', res.message, 'error');
                });
            });
        });
    }

    function esc(s) { return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
});
</script>

<?php require_once 'includes/footer.php'; ?>
