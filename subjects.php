<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireAuth(['admin']);
require_once 'includes/header.php';
?>

<style>
/* ===== GLASSMORPHISM BASE ===== */
.glass-container {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.07);
    border-radius: 16px;
    padding: 24px;
    transition: box-shadow 0.3s;
}
.glass-container:hover { box-shadow: 0 12px 40px rgba(254, 158, 199, 0.15); }

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
.fade-in-up { animation: fadeInUp 0.5s cubic-bezier(.16, 1, .3, 1) forwards; opacity: 0; }
.delay-1 { animation-delay: 0.1s; }

/* ===== PAGE TITLE ===== */
.page-title { color: #4a4a4a; font-weight: 700; position: relative; display: inline-block; }
.page-title::after {
    content: ''; position: absolute; width: 40px; height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
    bottom: -6px; left: 0; border-radius: 4px;
}

/* ===== TABLE STYLING ===== */
.custom-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
.custom-table th {
    color: #6c757d; font-weight: 600; text-transform: uppercase;
    font-size: 0.82rem; padding: 12px 16px; border-bottom: 2px solid #edf2f9;
}
.custom-table tbody tr {
    background: #fff; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
    border-radius: 8px; transition: all 0.2s;
}
.custom-table tbody tr:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(254, 158, 199, 0.12); }
.custom-table td { padding: 14px 16px; vertical-align: middle; }
.custom-table td:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
.custom-table td:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }

/* ===== BUTTONS ===== */
.btn-primary-gradient {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border: none; color: #fff; padding: 10px 20px; border-radius: 10px; font-weight: 600;
    transition: all 0.3s; box-shadow: 0 4px 15px rgba(254, 158, 199, 0.3);
}
.btn-primary-gradient:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(254, 158, 199, 0.4); color: #fff; }

.btn-action {
    width: 34px; height: 34px; padding: 0; display: inline-flex;
    align-items: center; justify-content: center; border-radius: 8px; transition: all 0.2s;
}
.btn-action:hover { transform: scale(1.1); }

/* ===== MODAL ===== */
.glass-modal { border: none; border-radius: 16px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); }
.glass-modal-header { border-bottom: 2px solid #f1f5f9; background: #fff; border-top-left-radius: 16px; border-top-right-radius: 16px; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
    <div>
        <h2 class="h3 page-title mb-2"><i class="fas fa-book me-2 text-primary"></i>จัดการข้อมูลรายวิชา</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-list-ol me-1"></i>กำหนดรหัสวิชา ชื่อวิชา และหน่วยกิตประจำวิชา</p>
    </div>
    <button class="btn-primary-gradient" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
        <i class="fas fa-plus me-2"></i>เพิ่มรายวิชา
    </button>
</div>

<div class="glass-container mb-4 fade-in-up delay-1">
    <div class="table-responsive">
        <table class="custom-table" id="subjectTable" width="100%">
            <thead>
                <tr>
                    <th width="20%">รหัสวิชา</th>
                    <th>ชื่อรายวิชา</th>
                    <th width="15%" class="text-center">หน่วยกิต</th>
                    <th width="15%" class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody id="subjectListData">
                <!-- Data loaded via AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i>เพิ่มข้อมูลรายวิชา</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addSubjectForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">รหัสวิชา</label>
                        <input type="text" name="subject_code" class="form-control" placeholder="เช่น ว11101" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อรายวิชา</label>
                        <input type="text" name="subject_name" class="form-control" placeholder="เช่น วิทยาศาสตร์ 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">หน่วยกิต</label>
                        <input type="number" name="credits" class="form-control" step="0.5" value="1.0">
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn-primary-gradient px-4">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-edit me-2"></i>แก้ไขข้อมูลรายวิชา</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editSubjectForm">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">รหัสวิชา</label>
                        <input type="text" name="subject_code" id="edit_code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อรายวิชา</label>
                        <input type="text" name="subject_name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">หน่วยกิต</label>
                        <input type="number" name="credits" id="edit_credits" class="form-control" step="0.5">
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn-primary-gradient px-4">บันทึกการแก้ไข</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let subjectTable = $('#subjectTable').DataTable({
        "pageLength": 10,
        "language": {
            "search": "ค้นหา:",
            "lengthMenu": "แสดง _MENU_ รายการ",
            "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
            "paginate": { "first": "แรก", "last": "สุดท้าย", "next": "ถัดไป", "previous": "ก่อนหน้า" }
        }
    });

    function loadSubjects() {
        $.get('api/subjects_api.php?action=fetch', function(res) {
            if (res.status === 'success') {
                subjectTable.clear().draw();
                res.data.forEach(function(item) {
                    subjectTable.row.add([
                        `<span class="fw-bold text-primary">${item.subject_code}</span>`,
                        `<span class="fw-bold" style="color: #2d3748;">${item.subject_name}</span>`,
                        `<div class="text-center"><span class="badge bg-light text-dark border px-3 py-2 rounded-pill">${parseFloat(item.credits).toFixed(1)}</span></div>`,
                        `<div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-light border text-warning btn-action edit-btn" data-info='${JSON.stringify(item)}'><i class="fas fa-edit"></i></button>
                            <button class="btn btn-light border text-danger btn-action delete-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                         </div>`
                    ]).draw(false);
                });
            }
        });
    }

    loadSubjects();

    $('#addSubjectForm').submit(function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังบันทึก...');

        $.post('api/subjects_api.php?action=add', $(this).serialize(), function(res) {
            btn.prop('disabled', false).html('บันทึกข้อมูล');
            if (res.status === 'success') {
                $('#addSubjectModal').modal('hide');
                $('#addSubjectForm')[0].reset();
                Swal.fire({ icon: 'success', title: 'สำเร็จ', text: res.message, timer: 2000, showConfirmButton: false });
                loadSubjects();
            } else {
                Swal.fire('ข้อผิดพลาด', res.message, 'error');
            }
        });
    });

    $(document).on('click', '.edit-btn', function() {
        const data = $(this).data('info');
        $('#edit_id').val(data.id);
        $('#edit_code').val(data.subject_code);
        $('#edit_name').val(data.subject_name);
        $('#edit_credits').val(data.credits);
        $('#editSubjectModal').modal('show');
    });

    $('#editSubjectForm').submit(function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังอัปเดต...');

        $.post('api/subjects_api.php?action=update', $(this).serialize(), function(res) {
            btn.prop('disabled', false).html('บันทึกการแก้ไข');
            if (res.status === 'success') {
                $('#editSubjectModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'อัปเดตแล้ว', text: res.message, timer: 2000, showConfirmButton: false });
                loadSubjects();
            } else {
                Swal.fire('ข้อผิดพลาด', res.message, 'error');
            }
        });
    });

    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'ยืนยันการลบ?',
            text: "ข้อมูลรายวิชานี้จะถูกลบถาวร!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('api/subjects_api.php?action=delete', { id: id }, function(res) {
                    if (res.status === 'success') {
                        Swal.fire('ลบเสร็จสิ้น!', res.message, 'success');
                        loadSubjects();
                    }
                });
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
