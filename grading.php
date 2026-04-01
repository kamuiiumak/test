<?php
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<!-- SweetAlert2 and Animations -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Glassmorphism Styles */
.glass-container {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    border-radius: 16px;
    padding: 24px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.glass-container:hover {
    box-shadow: 0 12px 40px 0 rgba(254, 158, 199, 0.15);
}

/* Page Header */
.page-title {
    color: #4a4a4a;
    font-weight: 700;
    position: relative;
    display: inline-block;
}
.page-title::after {
    content: '';
    position: absolute;
    width: 40px;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    bottom: -6px;
    left: 0;
    border-radius: 4px;
}

/* Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
.fade-in-up {
    animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    opacity: 0;
}
.delay-1 { animation-delay: 0.1s; }
.delay-2 { animation-delay: 0.2s; }

/* Table Styling */
.grading-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}
.grading-table th {
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    padding: 12px 16px;
    border-bottom: 2px solid #edf2f9;
}
.grading-table tbody tr {
    background: #ffffff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    border-radius: 8px;
    transition: all 0.2s ease;
}
.grading-table tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(254, 158, 199, 0.12);
}
.grading-table td {
    padding: 16px;
    vertical-align: middle;
}
.grading-table td:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
.grading-table td:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }

/* Input Styling */
.score-input {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    width: 100%;
    text-align: center;
    font-weight: 500;
    color: #4a5568;
    background: #f8fafc;
    transition: all 0.2s ease;
}
.score-input:focus {
    outline: none;
    border-color: var(--primary-color);
    background: #fff;
    box-shadow: 0 0 0 3px rgba(254, 158, 199, 0.2);
}
.score-input::-webkit-inner-spin-button, 
.score-input::-webkit-outer-spin-button { 
    -webkit-appearance: none; 
    margin: 0; 
}

/* Grade Badge */
.grade-badge {
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.95rem;
    display: inline-block;
    color: white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: background 0.3s ease, transform 0.2s ease;
}
.grade-badge.grade-excellent { background: linear-gradient(135deg, #10b981, #059669); }
.grade-badge.grade-good { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.grade-badge.grade-average { background: linear-gradient(135deg, #f59e0b, #d97706); }
.grade-badge.grade-fail { background: linear-gradient(135deg, #ef4444, #dc2626); }
.grade-badge.grade-none { background: #cbd5e1; color: #475569; box-shadow: none; }

/* Save Indicator */
.save-status {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}
@keyframes spin { 100% { transform: rotate(360deg); } }
.status-loading { animation: spin 1s linear infinite; color: var(--primary-color); }
.status-success { color: #10b981; background: #d1fae5; transform: scale(1.1); }
.status-error { color: #ef4444; background: #fee2e2; transform: scale(1.1); }

/* Custom Form Select */
.form-select-custom {
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 0.95rem;
    color: #4a5568;
    background-color: rgba(255, 255, 255, 0.9);
    transition: all 0.3s ease;
}
.form-select-custom:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 4px rgba(254, 158, 199, 0.15);
}
.btn-primary-gradient {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border: none;
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(254, 158, 199, 0.3);
}
.btn-primary-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(254, 158, 199, 0.4);
    color: white;
}
</pre>
</style>

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
    <div>
        <h2 class="h3 page-title mb-2">บันทึกผลการเรียน</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-info-circle me-1"></i>ระบบจะคำนวณเกรดและบันทึกอัตโนมัติเมื่อมีการเปลี่ยนแปลงคะแนน</p>
    </div>
    <div class="badge rounded-pill px-4 py-2 text-white shadow-sm" style="background: linear-gradient(135deg, #1e293b, #334155); font-size: 0.95rem;">
        <i class="far fa-calendar-alt me-2 text-primary"></i>ปีการศึกษา 1/2566
    </div>
</div>

<!-- Filter Section -->
<div class="glass-container mb-4 fade-in-up delay-1">
    <form id="gradingFilterForm" class="row align-items-end g-3">
        <div class="col-md-4">
            <label class="form-label text-muted small fw-bold text-uppercase tracking-wide mb-1">ระดับชั้นเรียน</label>
            <select name="class_id" id="grade_filter_class" class="form-select form-select-custom class-dropdown" required>
                <option value="">กำลังโหลดชั้นเรียน...</option>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label text-muted small fw-bold text-uppercase tracking-wide mb-1">รายวิชา</label>
            <select name="subject_id" id="grade_filter_subject" class="form-select form-select-custom subject-dropdown" required>
                <option value="">กำลังโหลดวิชา...</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary-gradient w-100 h-100 d-flex align-items-center justify-content-center">
                <i class="fas fa-search me-2"></i>ดึงรายชื่อ
            </button>
        </div>
    </form>
</div>

<!-- Table Section -->
<div class="glass-container mb-4 d-none fade-in-up delay-2" id="gradingCard">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 2px dashed #e2e8f0;">
        <h5 class="m-0 font-weight-bold" style="color: var(--primary-dark);"><i class="fas fa-users-class me-2"></i>รายชื่อนักเรียน</h5>
        <div>
            <span class="badge bg-light text-dark border me-2"><i class="fas fa-circle text-success me-1 small"></i>บันทึกแล้ว</span>
            <span class="badge bg-light text-dark border"><i class="fas fa-spinner fa-spin text-primary me-1 small"></i>กำลังบันทึก</span>
        </div>
    </div>
    <div class="table-responsive" style="overflow-x: auto;">
        <table class="grading-table" width="100%">
            <thead>
                <tr>
                    <th width="12%">รหัสประจำตัว</th>
                    <th>ชื่อ - นามสกุล</th>
                    <th width="13%" class="text-center">คะแนนเก็บ (30)</th>
                    <th width="13%" class="text-center">กลางภาค (30)</th>
                    <th width="13%" class="text-center">ปลายภาค (40)</th>
                    <th width="10%" class="text-center">รวม (100)</th>
                    <th width="10%" class="text-center">ผลการเรียน</th>
                    <th width="8%" class="text-center">สถานะ</th>
                </tr>
            </thead>
            <tbody id="studentGradingBody">
                <!-- Data injected by JS -->
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Load Dropdowns
    $.get('api/classes_api.php?action=fetch_classes', function(res) {
        let html = '<option value="">-- เลือกระดับชั้น --</option>';
        if(res.status === 'success') {
            res.data.forEach(c => html += `<option value="${c.id}">${c.class_name}</option>`);
        }
        $('.class-dropdown').html(html);
    }).fail(function() {
        $('.class-dropdown').html('<option value="">เกิดข้อผิดพลาดในการโหลด</option>');
    });

    $.get('api/subjects_api.php?action=fetch', function(res) {
        let html = '<option value="">-- เลือกรายวิชา --</option>';
        if(res.status === 'success') {
            res.data.forEach(s => html += `<option value="${s.id}">[${s.subject_code}] ${s.subject_name}</option>`);
        }
        $('.subject-dropdown').html(html);
    }).fail(function() {
        $('.subject-dropdown').html('<option value="">เกิดข้อผิดพลาดในการโหลด</option>');
    });

    // 2. Form Submit (Fetch Students)
    $('#gradingFilterForm').submit(function(e) {
        e.preventDefault();
        const cid = $('#grade_filter_class').val();
        const sid = $('#grade_filter_subject').val();
        
        // Show loading state
        Swal.fire({
            title: 'กำลังดึงข้อมูล',
            text: 'โปรดรอสักครู่...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        loadStudentGrades(cid, sid);
    });

    // Grade Text formatting helper
    function getGradeClass(grade) {
        if (!grade || grade === '-') return 'grade-none';
        const g = parseFloat(grade);
        if (g >= 3.0) return 'grade-excellent';
        if (g >= 2.0) return 'grade-good';
        if (g >= 1.0) return 'grade-average';
        return 'grade-fail';
    }

    // Client-side grade calculation for optimistic UI updates
    function calculateOptimisticGrade(total) {
        if (total >= 80) return '4.0';
        if (total >= 75) return '3.5';
        if (total >= 70) return '3.0';
        if (total >= 65) return '2.5';
        if (total >= 60) return '2.0';
        if (total >= 55) return '1.5';
        if (total >= 50) return '1.0';
        return '0.0';
    }

    // Fetch and render data
    function loadStudentGrades(cid, sid) {
        $.get('api/grading_api.php?action=fetch_students', { class_id: cid, subject_id: sid }, function(res) {
            Swal.close();
            if (res.status === 'success') {
                if(res.data.length === 0) {
                    Swal.fire({ icon: 'info', title: 'ไม่พบข้อมูลนักเรียน', text: 'ไม่พบรายชื่อในชั้นเรียนนี้', confirmButtonColor: '#f07ea8' });
                    $('#gradingCard').addClass('d-none');
                    return;
                }

                let html = '';
                res.data.forEach(function(s, index) {
                    const total = s.total_score ? parseFloat(s.total_score).toFixed(1) : '0.0';
                    const gradeVal = s.grade || '-';
                    const badgeClass = getGradeClass(gradeVal);
                    
                    // Stagger animation delay
                    const delay = index * 0.05;

                    html += `
                        <tr data-student-id="${s.std_id}" style="animation: fadeInUp 0.4s ease forwards; opacity:0; animation-delay: ${delay}s;">
                            <td class="fw-bold text-muted">${s.student_id}</td>
                            <td class="fw-bold" style="color: #2d3748;">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-light d-flex justify-content-center align-items-center me-3" style="width:36px; height:36px; border: 2px solid #FE9EC7;">
                                        <i class="fas fa-user text-primary" style="opacity:0.7"></i>
                                    </div>
                                    ${s.fullname}
                                </div>
                            </td>
                            <td><input type="number" step="0.1" min="0" max="30" class="score-input" data-field="work_score" value="${s.work_score || 0}"></td>
                            <td><input type="number" step="0.1" min="0" max="30" class="score-input" data-field="midterm_score" value="${s.midterm_score || 0}"></td>
                            <td><input type="number" step="0.1" min="0" max="40" class="score-input" data-field="final_score" value="${s.final_score || 0}"></td>
                            <td class="text-center"><span class="h5 mb-0 fw-bold total-score-cell" style="color: #1e293b;">${total}</span></td>
                            <td class="text-center"><div class="grade-badge ${badgeClass} grade-cell">${gradeVal}</div></td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <div class="save-status"><i class="fas fa-minus text-muted" style="opacity:0.3"></i></div>
                                </div>
                            </td>
                        </tr>
                    `;
                });
                $('#studentGradingBody').html(html);
                $('#gradingCard').removeClass('d-none');
            } else {
                Swal.fire('ข้อผิดพลาด', res.message || 'ไม่สามารถโหลดข้อมูลได้', 'error');
            }
        }).fail(function() {
            Swal.fire('ข้อผิดพลาด', 'ปัญหาการเชื่อมต่อเซิร์ฟเวอร์', 'error');
        });
    }

    // 3. Auto-save on Input Change with Optimistic UI
    $(document).on('change', '.score-input', function() {
        const row = $(this).closest('tr');
        const studentId = row.data('student-id');
        const subjectId = $('#grade_filter_subject').val();
        const statusBox = row.find('.save-status');
        const totalCell = row.find('.total-score-cell');
        const gradeCell = row.find('.grade-cell');

        // Input validation formatting
        let val = parseFloat($(this).val());
        if(isNaN(val) || val < 0) val = 0;
        const max = parseFloat($(this).attr('max'));
        if(val > max) val = max;
        $(this).val(val);

        // Get all scores for calculation
        const work = parseFloat(row.find('[data-field="work_score"]').val()) || 0;
        const midterm = parseFloat(row.find('[data-field="midterm_score"]').val()) || 0;
        const final = parseFloat(row.find('[data-field="final_score"]').val()) || 0;

        // Optimistic Update
        const optimisticTotal = (work + midterm + final).toFixed(1);
        const optimisticGrade = calculateOptimisticGrade(work + midterm + final);
        
        totalCell.text(optimisticTotal);
        gradeCell.text(optimisticGrade).removeClass('grade-excelent grade-good grade-average grade-fail grade-none')
                 .addClass(getGradeClass(optimisticGrade));
                 
        // Show loading spinner
        statusBox.html('<i class="fas fa-spinner"></i>').removeClass('status-success status-error').addClass('status-loading');

        // Send to API
        $.post('api/grading_api.php?action=save_grade', {
            student_id: studentId,
            subject_id: subjectId,
            work_score: work,
            midterm_score: midterm,
            final_score: final
        }, function(res) {
            if (res.status === 'success') {
                // Update with server confirmed data to be 100% accurate
                const exactTotal = parseFloat(res.total).toFixed(1);
                totalCell.text(exactTotal);
                gradeCell.text(res.grade).removeClass('grade-excelent grade-good grade-average grade-fail grade-none')
                         .addClass(getGradeClass(res.grade));
                         
                // Success indicator animation
                statusBox.removeClass('status-loading').addClass('status-success').html('<i class="fas fa-check"></i>');
                
                // Pop effect for fun
                gradeCell.css('transform', 'scale(1.1)');
                setTimeout(() => gradeCell.css('transform', 'scale(1)'), 200);

            } else {
                statusBox.removeClass('status-loading').addClass('status-error').html('<i class="fas fa-times"></i>');
                Swal.fire({
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 3000,
                    icon: 'error', title: res.message || 'บันทึกไม่สำเร็จ'
                });
            }
        }).fail(function() {
            statusBox.removeClass('status-loading').addClass('status-error').html('<i class="fas fa-wifi"></i>');
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
