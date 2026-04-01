<?php
require_once 'includes/db.php';
require_once 'includes/header.php';
$username = htmlspecialchars($_SESSION['username'] ?? 'User');
$role = $_SESSION['role'] ?? 'guest';
$todayTH = date('l, d F Y');
?>
<style>
/* ===== GLASSMORPHISM BASE ===== */
.glass-card {
    background: rgba(255,255,255,0.88);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,0.5);
    box-shadow: 0 8px 32px rgba(31,38,135,0.07);
    border-radius: 18px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
}
.glass-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 40px rgba(254,158,199,0.15);
}

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp  { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
@keyframes countUp   { from{opacity:0;transform:scale(.8)} to{opacity:1;transform:scale(1)} }
@keyframes pulse     { 0%,100%{opacity:1} 50%{opacity:.4} }

.fade-in-up { animation: fadeInUp .55s cubic-bezier(.16,1,.3,1) both; opacity:0; }
.d0{animation-delay:0s}.d1{animation-delay:.08s}.d2{animation-delay:.16s}.d3{animation-delay:.24s}
.d4{animation-delay:.32s}.d5{animation-delay:.40s}.d6{animation-delay:.48s}.d7{animation-delay:.56s}

/* ===== PAGE HEADER ===== */
.dash-header { margin-bottom: 28px; }
.dash-greeting { font-size:1.9rem; font-weight:800; color:#2d3748; line-height:1.2; }
.dash-sub { font-size:.9rem; color:#94a3b8; margin-top:4px; }
.live-badge {
    display:inline-flex; align-items:center; gap:6px;
    background:rgba(22,163,74,.1); color:#16a34a; border:1px solid rgba(22,163,74,.2);
    padding:5px 14px; border-radius:20px; font-size:.82rem; font-weight:600;
}
.live-dot { width:8px; height:8px; border-radius:50%; background:#16a34a; animation: pulse 1.5s infinite; }

/* ===== KPI CARDS ===== */
.kpi-card {
    padding: 22px 24px; border-radius: 18px; position: relative; overflow: hidden;
    border: none; box-shadow: 0 4px 20px rgba(0,0,0,.06);
    transition: transform .25s, box-shadow .25s;
}
.kpi-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,.1); }
.kpi-icon {
    width: 54px; height: 54px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; margin-bottom: 14px; position: relative; z-index:1;
}
.kpi-number { font-size: 2.2rem; font-weight: 800; line-height: 1; position:relative; z-index:1; }
.kpi-label  { font-size: .82rem; font-weight: 500; margin-top: 4px; position:relative; z-index:1; }
.kpi-bg-shape {
    position:absolute; right:-20px; bottom:-20px; font-size:5rem;
    opacity:.07; transform: rotate(-15deg); color:inherit;
}

.kpi-pink   { background:linear-gradient(135deg,#FE9EC7,#f07ea8); color:#fff; }
.kpi-green  { background:linear-gradient(135deg,#34d399,#10b981); color:#fff; }
.kpi-blue   { background:linear-gradient(135deg,#60a5fa,#3b82f6); color:#fff; }
.kpi-orange { background:linear-gradient(135deg,#fb923c,#ea580c); color:#fff; }
.kpi-purple { background:linear-gradient(135deg,#a78bfa,#7c3aed); color:#fff; }
.kpi-teal   { background:linear-gradient(135deg,#2dd4bf,#0d9488); color:#fff; }
.kpi-icon   { background: rgba(255,255,255,.22); color:#fff; }

/* ===== SECTION HEADER ===== */
.section-title {
    font-size:1rem; font-weight:700; color:#374151;
    display:flex; align-items:center; gap:10px; margin-bottom:16px;
}
.section-title::after {
    content:''; flex:1; height:1px; background:linear-gradient(90deg,#e2e8f0,transparent);
}

/* ===== ATTENDANCE TODAY RING ===== */
.att-ring-wrap { display:flex; align-items:center; justify-content:center; flex-direction:column; padding:10px 0; }
.att-ring-pct  { font-size:2.4rem; font-weight:800; color:#16a34a; margin-top:-16px; }
.att-ring-sub  { font-size:.8rem; color:#64748b; }
.att-legend    { display:flex; flex-direction:column; gap:10px; }
.att-legend-row { display:flex; align-items:center; gap:10px; font-size:.88rem; }
.att-legend-dot { width:12px; height:12px; border-radius:3px; flex-shrink:0; }

/* ===== CLASS TABLE ===== */
.class-table { width:100%; border-collapse:separate; border-spacing:0 6px; }
.class-table th { font-size:.78rem; text-transform:uppercase; color:#94a3b8; font-weight:600; padding:6px 10px; }
.class-table td { padding:8px 10px; vertical-align:middle; background:#fff; }
.class-table td:first-child { border-radius:8px 0 0 8px; }
.class-table td:last-child  { border-radius:0 8px 8px 0; }
.class-table tr:hover td    { background:#fdf9fb; }
.att-bar-wrap { height:6px; background:#f1f5f9; border-radius:10px; overflow:hidden; flex:1; }
.att-bar-fill { height:100%; border-radius:10px; transition:width .8s ease; }

/* ===== GRADES TIMELINE ===== */
.grade-event  { display:flex; gap:12px; padding:10px 0; border-bottom:1px solid #f1f5f9; }
.grade-event:last-child { border-bottom:none; }
.grade-avatar { width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg,#FE9EC7,#f07ea8); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.9rem; flex-shrink:0; }
.grade-badge  { padding:2px 10px; border-radius:10px; font-size:.78rem; font-weight:700; }

/* ===== REFRESH INDICATOR ===== */
#refreshBar { height:3px; background:linear-gradient(90deg,#FE9EC7,#f07ea8); transition:width .5s; position:fixed; top:0; left:0; z-index:9999; }
</style>

<!-- No Refresh Bar -->

<!-- ===== HEADER ===== -->
<div class="dash-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center fade-in-up d0">
    <div>
        <div class="dash-greeting">
            สวัสดี <span style="color:var(--primary-dark)"><?= $username ?></span>
        </div>
        <div class="dash-sub"><i class="fas fa-calendar-alt me-1"></i><?= date('l, j F Y') ?> | บทบาท: <strong class="text-primary"><?= strtoupper($role) ?></strong></div>
    </div>
</div>

<!-- ===== KPI ROW ===== -->
<div class="row g-3 mb-4">
    <?php
    $kpis = [
        ['id'=>'kpi-teachers',  'label'=>'คุณครูทั้งหมด',    'icon'=>'fa-chalkboard-teacher','cls'=>'kpi-pink',   'unit'=>'ท่าน'],
        ['id'=>'kpi-students',  'label'=>'นักเรียนทั้งหมด',  'icon'=>'fa-user-graduate',     'cls'=>'kpi-green',  'unit'=>'คน'],
        ['id'=>'kpi-classes',   'label'=>'ระดับชั้นเรียน',    'icon'=>'fa-layer-group',       'cls'=>'kpi-blue',   'unit'=>'ชั้น'],
        ['id'=>'kpi-subjects',  'label'=>'รายวิชาเปิดสอน',   'icon'=>'fa-book-open',         'cls'=>'kpi-orange', 'unit'=>'วิชา'],
        ['id'=>'kpi-att-present','label'=>'มาเรียนวันนี้',   'icon'=>'fa-check-circle',      'cls'=>'kpi-purple', 'unit'=>'คน'],
        ['id'=>'kpi-att-absent', 'label'=>'ขาดเรียนวันนี้',   'icon'=>'fa-times-circle',      'cls'=>'kpi-teal',   'unit'=>'คน'],
    ];
    foreach ($kpis as $i => $kpi): ?>
    <div class="col-6 col-md-4 col-xl-2 fade-in-up d<?= $i ?>">
        <div class="kpi-card <?= $kpi['cls'] ?>">
            <div class="kpi-icon"><i class="fas <?= $kpi['icon'] ?>"></i></div>
            <div class="kpi-number" id="<?= $kpi['id'] ?>">—</div>
            <div class="kpi-label"><?= $kpi['label'] ?></div>
            <div class="kpi-bg-shape"><i class="fas <?= $kpi['icon'] ?>"></i></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ===== CHARTS ROW ===== -->
<div class="row g-4 mb-4">
    <!-- Weekly Attendance Chart -->
    <div class="col-xl-8 fade-in-up d3">
        <div class="glass-card p-4 h-100">
            <div class="section-title"><i class="fas fa-chart-area text-primary"></i>สถิติการมาเรียนย้อนหลัง 7 วัน</div>
            <div style="height:280px;position:relative;">
                <canvas id="chartWeekly"></canvas>
            </div>
        </div>
    </div>
    <!-- Grade Doughnut -->
    <div class="col-xl-4 fade-in-up d4">
        <div class="glass-card p-4 h-100">
            <div class="section-title"><i class="fas fa-chart-pie text-primary"></i>ภาพรวมผลการเรียน</div>
            <div style="height:220px;position:relative;">
                <canvas id="chartGrades"></canvas>
            </div>
            <div class="mt-3 d-flex flex-wrap gap-2 justify-content-center" id="gradeLegend"></div>
        </div>
    </div>
</div>

<!-- ===== BOTTOM ROW ===== -->
<div class="row g-4 mb-4">
    <!-- Today's Attendance -->
    <div class="col-xl-4 fade-in-up d4">
        <div class="glass-card p-4 h-100">
            <div class="section-title"><i class="fas fa-user-check text-primary"></i>การมาเรียนวันนี้</div>
            <div class="row align-items-center">
                <div class="col-6">
                    <div class="att-ring-wrap">
                        <canvas id="chartAttRing" width="130" height="130"></canvas>
                        <div class="att-ring-pct" id="pctPresent">—%</div>
                        <div class="att-ring-sub">อัตราการมาเรียน</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="att-legend">
                        <div class="att-legend-row"><div class="att-legend-dot" style="background:#16a34a"></div><span>มาเรียน: <strong id="legPresent">—</strong></span></div>
                        <div class="att-legend-row"><div class="att-legend-dot" style="background:#dc2626"></div><span>ขาด: <strong id="legAbsent">—</strong></span></div>
                        <div class="att-legend-row"><div class="att-legend-dot" style="background:#d97706"></div><span>สาย: <strong id="legLate">—</strong></span></div>
                        <div class="att-legend-row"><div class="att-legend-dot" style="background:#2563eb"></div><span>ลา/ป่วย: <strong id="legSick">—</strong></span></div>
                        <div class="att-legend-row"><div class="att-legend-dot" style="background:#e2e8f0"></div><span>ยังไม่บันทึก: <strong id="legUnrec">—</strong></span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Class Attendance Table -->
    <div class="col-xl-4 fade-in-up d5">
        <div class="glass-card p-4 h-100">
            <div class="section-title"><i class="fas fa-users text-primary"></i>การมาเรียนแยกตามชั้น</div>
            <div style="max-height:260px;overflow-y:auto;">
                <table class="class-table">
                    <thead><tr><th>ชั้น</th><th>มาเรียน</th><th>%</th></tr></thead>
                    <tbody id="classAttBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Grade Feed -->
    <div class="col-xl-4 fade-in-up d6">
        <div class="glass-card p-4 h-100">
            <div class="section-title"><i class="fas fa-graduation-cap text-primary"></i>ผลการเรียนล่าสุด</div>
            <div id="recentGradesFeed">
                <div class="text-center text-muted py-4"><i class="fas fa-spinner fa-spin"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- ===== STUDENT COUNT BY CLASS CHART ===== -->
<div class="row g-4 mb-4">
    <div class="col-12 fade-in-up d7">
        <div class="glass-card p-4">
            <div class="section-title"><i class="fas fa-chart-bar text-primary"></i>จำนวนนักเรียนแยกตามชั้นเรียน</div>
            <div style="height:250px;position:relative;">
                <canvas id="chartClassSize"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// ===== CHART.JS INSTANCES =====
let chartWeekly, chartGrades, chartAttRing, chartClassSize;

// Helper: format date as short Thai label
function shortDate(dateStr) {
    const d = new Date(dateStr);
    const days = ['อา','จ','อ','พ','พฤ','ศ','ส'];
    return days[d.getDay()] + ' ' + d.getDate();
}

// ===== ANIMATE NUMBER =====
function animateNumber(el, targetVal) {
    const duration = 800;
    const start = performance.now();
    const from = parseInt($(el).text()) || 0;
    const to = parseInt(targetVal) || 0;
    function step(now) {
        const progress = Math.min((now - start) / duration, 1);
        const ease = 1 - Math.pow(1 - progress, 3);
        $(el).text(Math.round(from + (to - from) * ease));
        if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}

// ===== GRADE BADGE COLOR =====
function gradeBadgeStyle(grade) {
    const g = parseFloat(grade);
    if (g >= 3.5) return 'background:#dcfce7;color:#16a34a';
    if (g >= 2.5) return 'background:#dbeafe;color:#2563eb';
    if (g >= 1.5) return 'background:#fef3c7;color:#d97706';
    return 'background:#fee2e2;color:#dc2626';
}

// ===== MAIN DASHBOARD LOADER =====
function loadDashboard() {
    $.get('api/dashboard_api.php?action=all', function(res) {
        if (res.status !== 'success') return;

        // Update last updated timestamp
        const t = new Date(res.timestamp);
        $('#lastUpdated').text('อัปเดต ' + t.getHours().toString().padStart(2,'0') + ':' + t.getMinutes().toString().padStart(2,'0') + ':' + t.getSeconds().toString().padStart(2,'0') + ' น.');

        const kpi = res.kpi;
        // === KPI CARDS ===
        animateNumber('#kpi-teachers',  kpi.teachers);
        animateNumber('#kpi-students',  kpi.students);
        animateNumber('#kpi-classes',   kpi.classes);
        animateNumber('#kpi-subjects',  kpi.subjects);
        animateNumber('#kpi-att-present', res.attendance_today.present);
        animateNumber('#kpi-att-absent',  res.attendance_today.absent);

        // === TODAY ATTENDANCE ===
        const att = res.attendance_today;
        const pct = Math.round(att.pct_present || 0);
        $('#pctPresent').text(pct + '%');
        $('#legPresent').text(att.present || 0);
        $('#legAbsent').text(att.absent || 0);
        $('#legLate').text(att.late || 0);
        $('#legSick').text(parseInt(att.sick || 0) + parseInt(att.leave || 0));
        $('#legUnrec').text(att.unrecorded || 0);

        // Attendance Ring
        const ringData = [
            parseInt(att.present || 0),
            parseInt(att.absent || 0),
            parseInt(att.late || 0),
            (parseInt(att.sick || 0) + parseInt(att.leave || 0)),
            parseInt(att.unrecorded || 0)
        ];
        
        console.log("Chart Data:", ringData); // Verify data in console
        
        const canvas = document.getElementById('chartAttRing');
        if (canvas) {
            if (!chartAttRing) {
                chartAttRing = new Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: ['มาเรียน','ขาด','สาย','ลา/ป่วย','ไม่บันทึก'],
                        datasets: [{ 
                            data: ringData, 
                            backgroundColor:['#16a34a','#dc2626','#d97706','#2563eb','#e2e8f0'], 
                            borderWidth:0,
                            hoverOffset: 4
                        }]
                    },
                    options: { 
                        maintainAspectRatio:false, 
                        adaptive: true,
                        cutout:'70%', 
                        plugins:{legend:{display:false}}, 
                        animation:{animateRotate:true, animateScale:true} 
                    }
                });
            } else {
                chartAttRing.data.datasets[0].data = ringData;
                chartAttRing.update();
            }
        } else {
            console.error("Canvas #chartAttRing not found!");
        }

        // === CLASS ATTENDANCE TABLE ===
        let classHtml = '';
        res.class_att.forEach(c => {
            const pct = c.total_students > 0 ? Math.round((c.present/c.total_students)*100) : 0;
            const barColor = pct >= 80 ? '#16a34a' : pct >= 60 ? '#d97706' : '#dc2626';
            classHtml += `<tr>
                <td class="fw-bold small">${c.class_name}</td>
                <td class="small text-center">${c.present}/${c.total_students}</td>
                <td style="width:80px">
                    <div class="d-flex align-items-center gap-1">
                        <div class="att-bar-wrap"><div class="att-bar-fill" style="width:${pct}%;background:${barColor}"></div></div>
                        <span class="small fw-bold" style="color:${barColor};min-width:32px">${pct}%</span>
                    </div>
                </td>
            </tr>`;
        });
        $('#classAttBody').html(classHtml || '<tr><td colspan="3" class="text-muted text-center small py-3">ยังไม่มีข้อมูลวันนี้</td></tr>');

        // === WEEKLY ATTENDANCE CHART ===
        const wLabels = res.weekly.map(r => shortDate(r.attendance_date));
        const wPresent = res.weekly.map(r => parseInt(r.present)||0);
        const wAbsent  = res.weekly.map(r => parseInt(r.absent)||0);
        const wLate    = res.weekly.map(r => parseInt(r.late)||0);
        if (!chartWeekly) {
            chartWeekly = new Chart(document.getElementById('chartWeekly'), {
                type: 'bar',
                data: {
                    labels: wLabels,
                    datasets: [
                        { label:'มาเรียน', data:wPresent, backgroundColor:'rgba(22,163,74,.8)', borderRadius:6, stack:'s' },
                        { label:'สาย',     data:wLate,    backgroundColor:'rgba(217,119,6,.8)',  borderRadius:6, stack:'s' },
                        { label:'ขาด',     data:wAbsent,  backgroundColor:'rgba(220,38,38,.8)', borderRadius:6, stack:'s' },
                    ]
                },
                options: {
                    maintainAspectRatio:false, responsive:true,
                    scales: { x:{grid:{display:false}}, y:{beginAtZero:true, grid:{color:'rgba(0,0,0,.04)'}} },
                    plugins: { legend:{position:'top',labels:{usePointStyle:true,boxWidth:10,font:{family:'Kanit'}}} }
                }
            });
        } else {
            chartWeekly.data.labels = wLabels;
            chartWeekly.data.datasets[0].data = wPresent;
            chartWeekly.data.datasets[1].data = wLate;
            chartWeekly.data.datasets[2].data = wAbsent;
            chartWeekly.update('active');
        }

        // === GRADE DOUGHNUT ===
        const g = res.grades;
        const gDistLabels = ['เกรด 4.0 (80+)', 'เกรด 3.0-3.5 (70-79)', 'เกรด 2.0-2.5 (60-69)', 'เกรด 1.0-1.5 (50-59)', 'เกรด 0 (<50)'];
        const gDistData   = [parseInt(g.g4)||0, parseInt(g.g3)||0, parseInt(g.g2)||0, parseInt(g.g1)||0, parseInt(g.g0)||0];
        const gDistColors = ['#FE9EC7','#34d399','#60a5fa','#fbbf24','#f87171'];
        if (!chartGrades) {
            chartGrades = new Chart(document.getElementById('chartGrades'), {
                type:'doughnut',
                data:{labels:gDistLabels, datasets:[{data:gDistData, backgroundColor:gDistColors, borderWidth:0}]},
                options:{maintainAspectRatio:false, cutout:'70%', plugins:{legend:{display:false}}}
            });
            // Legend
            let legHtml = '';
            gDistLabels.forEach((l,i) => { legHtml += `<span class="d-flex align-items-center gap-1 small"><span style="width:10px;height:10px;border-radius:2px;background:${gDistColors[i]};display:inline-block"></span>${l}</span>`; });
            $('#gradeLegend').html(legHtml);
        } else {
            chartGrades.data.datasets[0].data = gDistData;
            chartGrades.update('active');
        }

        // === RECENT GRADES FEED ===
        let feedHtml = '';
        if (res.recent_grades.length === 0) {
            feedHtml = '<div class="text-muted text-center small py-3">ยังไม่มีข้อมูลการบันทึกผลการเรียน</div>';
        } else {
            res.recent_grades.forEach(r => {
                const initial = r.student_name.charAt(0);
                feedHtml += `
                <div class="grade-event">
                    <div class="grade-avatar">${initial}</div>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark small">${r.student_name}</div>
                        <div class="text-muted" style="font-size:.8rem">${r.subject_name} | ${r.semester}</div>
                        <div class="mt-1">
                            <span class="grade-badge" style="${gradeBadgeStyle(r.grade)}">
                                เกรด ${r.grade} (${parseFloat(r.total_score).toFixed(1)} คะแนน)
                            </span>
                        </div>
                    </div>
                </div>`;
            });
        }
        $('#recentGradesFeed').html(feedHtml);

        // === STUDENT COUNT PER CLASS ===
        const csLabels = res.class_sizes.map(r => r.class_name);
        const csData   = res.class_sizes.map(r => parseInt(r.student_count)||0);
        if (!chartClassSize) {
            chartClassSize = new Chart(document.getElementById('chartClassSize'), {
                type:'bar',
                data:{
                    labels:csLabels,
                    datasets:[{ label:'จำนวนนักเรียน (คน)', data:csData, borderRadius:8,
                        backgroundColor:csData.map((_,i) => `hsla(${(340+i*15)%360},85%,70%,0.85)`) }]
                },
                options:{
                    maintainAspectRatio:false, responsive:true,
                    scales:{ x:{grid:{display:false}}, y:{beginAtZero:true,grid:{color:'rgba(0,0,0,.04)'}} },
                    plugins:{ legend:{display:false} }
                }
            });
        } else {
            chartClassSize.data.labels = csLabels;
            chartClassSize.data.datasets[0].data = csData;
            chartClassSize.update('active');
        }
    });
}

// ===== INITIAL LOAD ONLY (Removed Auto-refresh per request) =====
loadDashboard();
</script>

<?php require_once 'includes/footer.php'; ?>
