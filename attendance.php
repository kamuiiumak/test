<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$isAdmin = ($_SESSION['role'] === 'admin');
$today = date('Y-m-d');
$thisMonth = date('Y-m');
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* ===== GLASSMORPHISM BASE ===== */
.glass-container {
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.45);
    box-shadow: 0 8px 32px rgba(31,38,135,0.07);
    border-radius: 16px;
    padding: 24px;
    transition: box-shadow 0.3s;
}
.glass-container:hover { box-shadow: 0 12px 40px rgba(254,158,199,0.15); }

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp {
    from { opacity:0; transform:translateY(15px); }
    to   { opacity:1; transform:translateY(0); }
}
.fade-in-up { animation: fadeInUp 0.5s cubic-bezier(.16,1,.3,1) forwards; opacity:0; }
.delay-1 { animation-delay:.1s; }
.delay-2 { animation-delay:.2s; }
.delay-3 { animation-delay:.3s; }

/* ===== PAGE TITLE ===== */
.page-title { color:#4a4a4a; font-weight:700; position:relative; display:inline-block; }
.page-title::after {
    content:''; position:absolute; width:40px; height:4px;
    background:linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    bottom:-6px; left:0; border-radius:4px;
}

/* ===== STAT CARDS ===== */
.stat-card {
    border-radius:14px; padding:18px 20px; display:flex; align-items:center;
    gap:16px; font-weight:600; transition:transform 0.2s, box-shadow 0.2s;
    border:none; box-shadow:0 4px 12px rgba(0,0,0,0.05);
}
.stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,0.10); }
.stat-icon {
    width:52px; height:52px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.4rem; flex-shrink:0;
}
.stat-number { font-size:1.8rem; font-weight:800; line-height:1; }
.stat-label  { font-size:0.8rem; color:#64748b; font-weight:500; }

.stat-present  { background:#f0fdf4; } .stat-present  .stat-icon { background:#dcfce7; color:#16a34a; }
.stat-absent   { background:#fef2f2; } .stat-absent   .stat-icon { background:#fee2e2; color:#dc2626; }
.stat-late     { background:#fffbeb; } .stat-late     .stat-icon { background:#fef3c7; color:#d97706; }
.stat-sick     { background:#eff6ff; } .stat-sick     .stat-icon { background:#dbeafe; color:#2563eb; }
.stat-total    { background:linear-gradient(135deg,#FE9EC7,#f07ea8); color:#fff; }
.stat-total    .stat-icon { background:rgba(255,255,255,0.25); color:#fff; }
.stat-total    .stat-label { color:rgba(255,255,255,0.8); }
.stat-total    .stat-number { color:#fff; }

/* ===== FORM ELEMENTS ===== */
.form-select-custom, .form-control-custom {
    border: 2px solid #e2e8f0; border-radius:10px; padding:10px 14px;
    font-size:.95rem; color:#4a5568; background:rgba(255,255,255,.9);
    transition:all .3s ease;
}
.form-select-custom:focus, .form-control-custom:focus {
    border-color:var(--primary-color);
    box-shadow:0 0 0 4px rgba(254,158,199,.15); outline:none;
}

/* ===== TABS ===== */
.att-tab-btn {
    padding:10px 24px; border-radius:10px; border:2px solid #e2e8f0;
    background:#fff; font-weight:600; cursor:pointer; transition:all .2s;
    color:#64748b;
}
.att-tab-btn.active {
    background:linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border-color:transparent; color:#fff;
    box-shadow:0 4px 12px rgba(254,158,199,0.35);
}

/* ===== ATTENDANCE TABLE ===== */
.att-table { width:100%; border-collapse:separate; border-spacing:0 8px; }
.att-table th {
    color:#6c757d; font-weight:600; text-transform:uppercase;
    font-size:.82rem; padding:10px 14px; border-bottom:2px solid #edf2f9;
}
.att-table tbody tr {
    background:#fff; box-shadow:0 2px 6px rgba(0,0,0,.02);
    border-radius:8px; transition:all .2s;
}
.att-table tbody tr:hover { transform:translateY(-2px); box-shadow:0 6px 12px rgba(254,158,199,.12); }
.att-table td { padding:12px 14px; vertical-align:middle; }
.att-table td:first-child { border-top-left-radius:8px; border-bottom-left-radius:8px; }
.att-table td:last-child  { border-top-right-radius:8px; border-bottom-right-radius:8px; }

/* ===== CUSTOM RADIO STATUS ===== */
.status-group { display:flex; gap:6px; flex-wrap:wrap; }
.status-pill { position:relative; }
.status-pill input[type=radio] { position:absolute; opacity:0; width:0; height:0; }
.status-pill label {
    display:inline-block; padding:5px 14px; border-radius:20px; cursor:pointer;
    font-weight:600; font-size:.8rem; border:2px solid transparent;
    background:#f1f5f9; color:#64748b; transition:all .2s;
    user-select:none;
}
.status-pill input:checked + label.lbl-present { background:#16a34a; color:#fff; }
.status-pill input:checked + label.lbl-absent  { background:#dc2626; color:#fff; }
.status-pill input:checked + label.lbl-late    { background:#d97706; color:#fff; }
.status-pill input:checked + label.lbl-sick    { background:#2563eb; color:#fff; }
.status-pill input:checked + label.lbl-leave   { background:#7c3aed; color:#fff; }
.status-pill label:hover { transform:scale(1.05); box-shadow:0 2px 6px rgba(0,0,0,.1); }

/* ===== LIVE COUNTER BAR ===== */
.counter-bar {
    display:flex; gap:8px; flex-wrap:wrap;
    padding:10px 16px; background:#f8fafc; border-radius:10px;
    border:1px solid #e2e8f0; margin-bottom:16px;
}
.counter-pill {
    padding:4px 14px; border-radius:20px; font-size:.82rem;
    font-weight:700; transition:all .2s;
}

/* ===== HISTORY TABLE ===== */
.history-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.history-table th {
    background:#f8fafc; color:#475569; font-weight:600; padding:8px 6px;
    border:1px solid #e2e8f0; text-align:center; position:sticky; top:0; z-index:1;
}
.history-table th.name-col { text-align:left; min-width:130px; }
.history-table td { border:1px solid #f1f5f9; padding:6px; text-align:center; }
.history-table tbody tr:hover { background:#fdf9fb; }
.hist-cell { width:28px; height:28px; border-radius:6px; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:.75rem; }
.hist-P { background:#dcfce7; color:#16a34a; }
.hist-A { background:#fee2e2; color:#dc2626; }
.hist-L { background:#fef3c7; color:#d97706; }
.hist-S { background:#dbeafe; color:#2563eb; }
.hist-V { background:#ede9fe; color:#7c3aed; }
.hist-none { background:#f1f5f9; color:#94a3b8; }

/* ===== SAVE BUTTON ===== */
.btn-save-att {
    background:linear-gradient(135deg,#16a34a,#15803d);
    border:none; color:#fff; padding:12px 32px; border-radius:10px;
    font-weight:700; font-size:1rem; transition:all .3s;
    box-shadow:0 4px 15px rgba(22,163,74,.25);
}
.btn-save-att:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(22,163,74,.35); color:#fff; }

/* ===== BUTTONS ===== */
.btn-primary-gradient {
    background:linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border:none; color:#fff; padding:10px 20px; border-radius:8px; font-weight:600;
    transition:all .3s; box-shadow:0 4px 15px rgba(254,158,199,.3);
}
.btn-primary-gradient:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(254,158,199,.4); color:#fff; }
</style>

<!-- ===== PAGE HEADER ===== -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 fade-in-up">
    <div>
        <h2 class="h3 page-title mb-2"><i class="fas fa-user-check me-2 text-primary"></i>บันทึกเวลาเรียน (Attendance)</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-calendar-day me-1 text-success"></i>วันนี้: <?= date('l, d F Y') ?></p>
    </div>
</div>

<!-- ===== FILTER CARD ===== -->
<div class="glass-container mb-4 fade-in-up delay-1">
    <form id="filterForm" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label text-muted small fw-bold text-uppercase mb-1"><i class="fas fa-users-class me-1"></i>เลือกระดับชั้นเรียน</label>
            <select id="filter_class" name="class_id" class="form-select form-select-custom class-dropdown" required>
                <option value="">-- กรุณาเลือก --</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted small fw-bold text-uppercase mb-1"><i class="fas fa-calendar-alt me-1"></i>เลือกวันที่</label>
            <input type="date" id="filter_date" name="attendance_date" class="form-control form-control-custom" value="<?= $today ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary-gradient w-100" style="height:46px;">
                <i class="fas fa-search me-2"></i>ดึงรายชื่อ
            </button>
        </div>
        <div class="col-md-3">
            <!-- Month input for history tab -->
            <label class="form-label text-muted small fw-bold text-uppercase mb-1"><i class="fas fa-history me-1"></i>ดูประวัติ (เดือน)</label>
            <input type="month" id="filter_month" class="form-control form-control-custom" value="<?= $thisMonth ?>">
        </div>
    </form>
</div>

<!-- ===== TAB SELECTOR ===== -->
<div class="d-flex gap-3 mb-4 fade-in-up delay-2" id="tabSelector" style="display:none!important;">
    <button class="att-tab-btn active" id="tabCheckIn">
        <i class="fas fa-clipboard-check me-2"></i>เช็คชื่อวันนี้
    </button>
    <button class="att-tab-btn" id="tabHistory">
        <i class="fas fa-history me-2"></i>ประวัติรายเดือน
    </button>
</div>

<!-- ===== SUMMARY STAT CARDS ===== -->
<div class="row g-3 mb-4 d-none fade-in-up delay-2" id="statCards">
    <div class="col-6 col-md-2">
        <div class="stat-card stat-total h-100">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-number" id="stat-total">0</div>
                <div class="stat-label">นักเรียนทั้งหมด</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card stat-present h-100">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-number text-success" id="stat-present">0</div>
                <div class="stat-label">มาเรียน</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card stat-absent h-100">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div>
                <div class="stat-number text-danger" id="stat-absent">0</div>
                <div class="stat-label">ขาดเรียน</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card stat-late h-100">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div>
                <div class="stat-number text-warning" id="stat-late">0</div>
                <div class="stat-label">มาสาย</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card stat-sick h-100">
            <div class="stat-icon"><i class="fas fa-notes-medical"></i></div>
            <div>
                <div class="stat-number text-primary" id="stat-sick">0</div>
                <div class="stat-label">ลา / ป่วย</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card h-100" style="background:#f8fafc">
            <div class="stat-icon" style="background:#f1f5f9;color:#94a3b8"><i class="fas fa-question-circle"></i></div>
            <div>
                <div class="stat-number text-muted" id="stat-unrecorded">0</div>
                <div class="stat-label">ยังไม่บันทึก</div>
            </div>
        </div>
    </div>
</div>

<!-- ===== CHECK-IN TAB ===== -->
<div id="checkInTab">
    <form id="saveAttForm">
        <input type="hidden" name="attendance_date" id="hidden_att_date">

        <div class="glass-container mb-4 d-none fade-in-up delay-3" id="attCard">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0 fw-bold" style="color:var(--primary-dark);">
                    <i class="fas fa-clipboard-list me-2"></i>รายชื่อนักเรียน
                </h5>
                <div>
                    <button type="button" id="btnMarkAll" class="btn btn-sm btn-success me-2">
                        <i class="fas fa-check me-1"></i>เลือกทั้งหมด "มาเรียน"
                    </button>
                </div>
            </div>

            <!-- Live Counter Bar -->
            <div class="counter-bar" id="liveCounterBar">
                <span class="counter-pill" style="background:#dcfce7;color:#16a34a;"><i class="fas fa-check me-1"></i>มาเรียน: <strong id="cnt-present">0</strong></span>
                <span class="counter-pill" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-times me-1"></i>ขาด: <strong id="cnt-absent">0</strong></span>
                <span class="counter-pill" style="background:#fef3c7;color:#d97706;"><i class="fas fa-clock me-1"></i>สาย: <strong id="cnt-late">0</strong></span>
                <span class="counter-pill" style="background:#dbeafe;color:#2563eb;"><i class="fas fa-notes-medical me-1"></i>ลา/ป่วย: <strong id="cnt-sick">0</strong></span>
                <span class="counter-pill" style="background:#f1f5f9;color:#64748b;"><i class="fas fa-question me-1"></i>ยังไม่เลือก: <strong id="cnt-none">0</strong></span>
            </div>

            <div class="table-responsive">
                <table class="att-table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="12%">รหัส</th>
                            <th>ชื่อ - นามสกุล</th>
                            <th width="42%" class="text-center">สถานะการเข้าเรียน</th>
                        </tr>
                    </thead>
                    <tbody id="attBody"></tbody>
                </table>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn-save-att">
                    <i class="fas fa-save me-2"></i>บันทึกการเข้าเรียนทั้งหมด
                </button>
            </div>
        </div>
    </form>
</div>

<!-- ===== HISTORY TAB ===== -->
<div id="historyTab" class="d-none">
    <div class="glass-container mb-4 fade-in-up delay-3" id="historyCard">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold" style="color:var(--primary-dark);">
                <i class="fas fa-history me-2"></i>ประวัติการเข้าเรียนรายเดือน
            </h5>
            <div class="d-flex gap-2 flex-wrap">
                <span class="hist-cell hist-P px-2">P = มา</span>
                <span class="hist-cell hist-A px-2">A = ขาด</span>
                <span class="hist-cell hist-L px-2">L = สาย</span>
                <span class="hist-cell hist-S px-2">S = ป่วย</span>
                <span class="hist-cell hist-V px-2">V = ลา</span>
            </div>
        </div>
        <div class="table-responsive" style="max-height:520px; overflow-y:auto;">
            <table class="history-table" id="historyTable">
                <thead id="historyHead"></thead>
                <tbody id="historyBody">
                    <tr><td colspan="30" class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin me-2"></i>กำลังโหลด...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // ===== LOAD CLASSES =====
    $.get('api/classes_api.php?action=fetch_classes', function(res) {
        let html = '<option value="">-- กรุณาเลือก --</option>';
        if (res.status === 'success') res.data.forEach(c => html += `<option value="${c.id}">${c.class_name}</option>`);
        $('.class-dropdown').html(html);
    });

    let currentTab = 'checkin';

    function getRadioRow(s, idx) {
        const status = s.status || '';
        const opts = [
            { val:'Present', lbl:'มาเรียน', cls:'lbl-present' },
            { val:'Absent',  lbl:'ขาด',     cls:'lbl-absent' },
            { val:'Late',    lbl:'สาย',      cls:'lbl-late' },
            { val:'Sick',    lbl:'ป่วย/ลาป่วย', cls:'lbl-sick' },
            { val:'Leave',   lbl:'ลาหยุด',   cls:'lbl-sick' },
        ];
        let radiosHtml = opts.map(o => `
            <div class="status-pill">
                <input type="radio" name="attendance[${s.std_id}]" id="att_${s.std_id}_${o.val}" value="${o.val}" ${status === o.val ? 'checked' : ''}>
                <label for="att_${s.std_id}_${o.val}" class="${o.cls}">${o.lbl}</label>
            </div>
        `).join('');
        return `
            <tr>
                <td class="text-muted small">${idx+1}</td>
                <td class="fw-bold text-muted">${s.student_id}</td>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        ${s.profile_picture 
                            ? `<img src="${s.profile_picture}" class="rounded-circle shadow-sm" width="40" height="40" style="object-fit: cover; border: 2px solid #FE9EC7;">`
                            : `<div class="rounded-circle bg-light d-flex justify-content-center align-items-center" style="width:40px;height:40px;border:2px solid #FE9EC7;flex-shrink:0;">
                                 <i class="fas fa-user text-primary" style="opacity:.7;font-size:1rem"></i>
                               </div>`
                        }
                        <span class="fw-bold text-dark">${s.fullname}</span>
                    </div>
                </td>
                <td>
                    <div class="status-group">${radiosHtml}</div>
                </td>
            </tr>
        `;
    }

    function updateLiveCounters() {
        let p=0, a=0, l=0, s=0, n=0, total=$('#attBody tr').length;
        $('#attBody tr').each(function() {
            const checked = $(this).find('input[type=radio]:checked').val();
            if (!checked) { n++; return; }
            if (checked === 'Present') p++;
            else if (checked === 'Absent') a++;
            else if (checked === 'Late') l++;
            else s++;
        });
        $('#cnt-present').text(p);
        $('#cnt-absent').text(a);
        $('#cnt-late').text(l);
        $('#cnt-sick').text(s);
        $('#cnt-none').text(n);
    }

    function loadSummary(class_id, date) {
        $.get('api/attendance_api.php?action=fetch_summary', { class_id, date }, function(res) {
            if (res.status === 'success') {
                const d = res.data;
                $('#stat-total').text(d.Total || 0);
                $('#stat-present').text(d.Present || 0);
                $('#stat-absent').text(d.Absent || 0);
                $('#stat-late').text(d.Late || 0);
                $('#stat-sick').text((d.Sick || 0) + (d.Leave || 0));
                $('#stat-unrecorded').text(d.Unrecorded || 0);
                $('#statCards').removeClass('d-none');
            }
        });
    }

    function loadCheckIn(class_id, date) {
        Swal.fire({ title:'กำลังโหลด...', allowOutsideClick:false, didOpen:()=>{ Swal.showLoading(); } });
        $.get('api/attendance_api.php?action=fetch_list', { class_id, date }, function(res) {
            Swal.close();
            if (res.status === 'success') {
                if (res.data.length === 0) {
                    Swal.fire('ไม่พบข้อมูล', 'ชั้นเรียนนี้ยังไม่มีนักเรียน', 'info');
                    return;
                }
                let html = '';
                res.data.forEach((s, i) => { html += getRadioRow(s, i); });
                $('#attBody').html(html);
                $('#attCard').removeClass('d-none');
                $('#tabSelector').css('display','flex');
                updateLiveCounters();
            } else {
                Swal.fire('ผิดพลาด', res.message, 'error');
            }
        });
    }

    function loadHistory(class_id, month) {
        Swal.fire({ title:'กำลังโหลดประวัติ...', allowOutsideClick:false, didOpen:()=>{ Swal.showLoading(); } });
        $.get('api/attendance_api.php?action=fetch_history', { class_id, month }, function(res) {
            Swal.close();
            if (res.status !== 'success') { Swal.fire('ผิดพลาด', res.message, 'error'); return; }

            const dates = res.data.map(r => r.attendance_date).filter((v,i,a) => a.indexOf(v) === i).sort();
            if (dates.length === 0) {
                $('#historyBody').html('<tr><td colspan="30" class="text-center text-muted py-4">ยังไม่มีข้อมูลประวัติในเดือนนี้</td></tr>');
                return;
            }

            // Build map: student -> {date: status}
            const map = {};
            const names = {};
            res.data.forEach(row => {
                if (!map[row.student_id]) { map[row.student_id] = {}; names[row.student_id] = row.fullname; }
                if (row.attendance_date && row.status) {
                    map[row.student_id][row.attendance_date] = row.status;
                }
            });

            // Build header
            let thHtml = '<tr><th class="name-col" style="min-width:150px">ชื่อ-นามสกุล</th>';
            dates.forEach(d => {
                const dateObj = new Date(d);
                const day = dateObj.getDate().toString().padStart(2,'0');
                const dayName = ['อา','จ','อ','พ','พฤ','ศ','ส'][dateObj.getDay()];
                thHtml += `<th><div>${day}</div><div style="font-size:.7rem;color:#94a3b8">${dayName}</div></th>`;
            });
            thHtml += '<th>%มา</th></tr>';
            $('#historyHead').html(thHtml);

            // Build rows
            let bodyHtml = '';
            Object.keys(map).forEach(sid => {
                let presentCount = 0;
                let cells = dates.map(d => {
                    const st = map[sid][d] || null;
                    if (st === 'Present') { presentCount++; return `<td><div class="hist-cell hist-P mx-auto">P</div></td>`; }
                    if (st === 'Absent')  return `<td><div class="hist-cell hist-A mx-auto">A</div></td>`;
                    if (st === 'Late')    { presentCount += 0.5; return `<td><div class="hist-cell hist-L mx-auto">L</div></td>`; }
                    if (st === 'Sick')    return `<td><div class="hist-cell hist-S mx-auto">S</div></td>`;
                    if (st === 'Leave')   return `<td><div class="hist-cell hist-V mx-auto">V</div></td>`;
                    return `<td><div class="hist-cell hist-none mx-auto">-</div></td>`;
                }).join('');
                const pct = dates.length > 0 ? Math.round((presentCount / dates.length) * 100) : 0;
                const pctColor = pct >= 80 ? '#16a34a' : pct >= 60 ? '#d97706' : '#dc2626';
                bodyHtml += `<tr>
                    <td class="text-start fw-bold" style="min-width:150px">${names[sid]}</td>
                    ${cells}
                    <td><span class="fw-bold" style="color:${pctColor}">${pct}%</span></td>
                </tr>`;
            });
            $('#historyBody').html(bodyHtml);
            $('#historyCard').removeClass('d-none');
        });
    }

    // ===== FILTER FORM SUBMIT =====
    $('#filterForm').submit(function(e) {
        e.preventDefault();
        const class_id = $('#filter_class').val();
        const date = $('#filter_date').val();
        if (!class_id) { Swal.fire('แจ้งเตือน','กรุณาเลือกระดับชั้นเรียนก่อน','warning'); return; }
        $('#hidden_att_date').val(date);
        loadSummary(class_id, date);
        if (currentTab === 'checkin') loadCheckIn(class_id, date);
        else loadHistory(class_id, $('#filter_month').val());
    });

    // ===== TABS =====
    $('#tabCheckIn').click(function() {
        currentTab = 'checkin';
        $(this).addClass('active'); $('#tabHistory').removeClass('active');
        $('#checkInTab').removeClass('d-none'); $('#historyTab').addClass('d-none');
    });
    $('#tabHistory').click(function() {
        currentTab = 'history';
        $(this).addClass('active'); $('#tabCheckIn').removeClass('active');
        $('#historyTab').removeClass('d-none'); $('#checkInTab').addClass('d-none');
        const class_id = $('#filter_class').val();
        const month = $('#filter_month').val();
        if (class_id) loadHistory(class_id, month);
    });

    // ===== MARK ALL PRESENT =====
    $('#btnMarkAll').click(function() {
        $('#attBody input[type=radio][value="Present"]').each(function() {
            $(this).prop('checked', true);
        });
        updateLiveCounters();
    });

    // ===== LIVE COUNT on radio change =====
    $(document).on('change', '#attBody input[type=radio]', updateLiveCounters);

    // ===== SAVE ATTENDANCE =====
    $('#saveAttForm').submit(function(e) {
        e.preventDefault();
        const unchecked = $('#attBody input[type=radio]:checked').length < $('#attBody tr').length;
        Swal.fire({
            title: 'บันทึกการเข้าเรียน?',
            text: unchecked ? 'มีบางคนที่ยังไม่ได้เลือกสถานะ ระบบจะบันทึกเฉพาะที่เลือกไว้เท่านั้น' : `บันทึกสถานะนักเรียนทั้งหมดในวันนี้`,
            icon: unchecked ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: '<i class="fas fa-save me-1"></i> ยืนยันบันทึก'
        }).then(result => {
            if (!result.isConfirmed) return;
            const btn = $(this).find('.btn-save-att');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังบันทึก...');
            $.post('api/attendance_api.php?action=save_bulk', $(this).serialize(), function(res) {
                btn.prop('disabled', false).html('<i class="fas fa-save me-2"></i>บันทึกการเข้าเรียนทั้งหมด');
                if (res.status === 'success') {
                    Swal.fire({ icon:'success', title:'บันทึกสำเร็จ!', text:res.message, timer:2500, showConfirmButton:false });
                    // Reload summary
                    loadSummary($('#filter_class').val(), $('#hidden_att_date').val());
                } else {
                    Swal.fire('เกิดข้อผิดพลาด', res.message, 'error');
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
