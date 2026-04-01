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
        <h2 class="h3 page-title mb-2"><i class="fas fa-user-graduate me-2 text-primary"></i>จัดการข้อมูลนักเรียน</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-users me-1"></i>ทะเบียนนักเรียนแยกตามชั้นเรียน และข้อมูลผู้ปกครอง</p>
    </div>
    <button class="btn-primary-gradient" data-bs-toggle="modal" data-bs-target="#addStudentModal">
        <i class="fas fa-plus me-2"></i>เพิ่มนักเรียนใหม่
    </button>
</div>

<div class="glass-container mb-4 fade-in-up delay-1">
    <div class="table-responsive">
        <table class="custom-table" id="studentTable" width="100%">
            <thead>
                <tr>
                    <th width="8%">รูป</th>
                    <th width="12%">รหัส</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th width="15%">ระดับชั้น</th>
                    <th width="25%">ผู้ปกครอง / เบอร์ติดต่อ</th>
                    <th width="15%" class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody id="studentListData">
                <!-- Data loaded via AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-user-plus me-2"></i>ลงทะเบียนนักเรียนใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addStudentForm" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">รหัสประจำตัวนักเรียน</label>
                        <input type="text" name="student_id" class="form-control" placeholder="เช่น 66001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" class="form-control" required placeholder="ด.ช. ใจดี รักเรียน">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-muted small">วันเกิด</label>
                            <input type="date" name="birthdate" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-muted small">ระดับชั้นเรียน</label>
                            <select name="class_id" class="form-select class-dropdown" required>
                                <option value="">-- เลือกชั้นเรียน --</option>
                            </select>
                        </div>
                    </div>
                    <hr class="my-4" style="border-top: 2px dashed #e2e8f0;">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อ-นามสกุล ผู้ปกครอง</label>
                        <input type="text" name="parent_name" class="form-control" placeholder="เช่น นาย สมโภชน์ รักเรียน">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">เบอร์โทรศัพท์ผู้ปกครอง</label>
                        <input type="text" name="parent_phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">รูปโปรไฟล์</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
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
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-user-edit me-2"></i>แก้ไขข้อมูลนักเรียน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editStudentForm" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">รหัสประจำตัว (แก้ไขไม่ได้)</label>
                        <input type="text" id="edit_student_id" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" id="edit_fullname" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-muted small">วันเกิด</label>
                            <input type="date" name="birthdate" id="edit_birthdate" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-muted small">ระดับชั้นเรียน</label>
                            <select name="class_id" id="edit_class_id" class="form-select class-dropdown" required>
                                <option value="">-- เลือกชั้นเรียน --</option>
                            </select>
                        </div>
                    </div>
                    <hr class="my-4" style="border-top: 2px dashed #e2e8f0;">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อ-นามสกุล ผู้ปกครอง</label>
                        <input type="text" name="parent_name" id="edit_parent_name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">เบอร์โทรศัพท์ผู้ปกครอง</label>
                        <input type="text" name="parent_phone" id="edit_parent_phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">เปลี่ยนรูปโปรไฟล์</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
                        <div id="current_profile_preview" class="mt-2 text-center"></div>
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
    let studentTable = $('#studentTable').DataTable({
        "pageLength": 10,
        "language": {
            "search": "ค้นหา:",
            "lengthMenu": "แสดง _MENU_ รายการ",
            "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
            "paginate": { "first": "แรก", "last": "สุดท้าย", "next": "ถัดไป", "previous": "ก่อนหน้า" }
        }
    });

    function loadStudents() {
        $.ajax({
            url: 'api/students_api.php?action=fetch',
            type: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    studentTable.clear().draw();
                    response.data.forEach(function(student, index) {
                        let imgHtml = `
                            <div class="d-flex justify-content-center">
                                ${student.profile_picture 
                                    ? `<img src="${student.profile_picture}" class="rounded-circle shadow-sm" width="45" height="45" style="object-fit: cover; border: 2px solid #FE9EC7;">`
                                    : `<div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width:45px; height:45px; background:linear-gradient(135deg,#FE9EC7,#f07ea8); border: 2px solid #fff; font-weight:700;">${student.fullname.charAt(0)}</div>`
                                }
                            </div>`;
                        
                        studentTable.row.add([
                            imgHtml,
                            `<span class="fw-bold text-muted">${student.student_id}</span>`,
                            `<span class="fw-bold" style="color: #2d3748;">${student.fullname}</span>`,
                            `<span class="badge bg-light text-primary border px-3 py-2 rounded-pill">${student.class_name || 'ไม่ระบุ'}</span>`,
                            `<div><i class="fas fa-user-circle me-2 text-muted small"></i>${student.parent_name || '-'}</div>
                             <div class="text-muted small"><i class="fas fa-phone-alt me-2"></i>${student.parent_phone || '-'}</div>`,
                            `<div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-light border text-warning btn-action edit-btn" data-info='${JSON.stringify(student)}'><i class="fas fa-edit"></i></button>
                                <button class="btn btn-light border text-danger btn-action delete-btn" data-id="${student.id}"><i class="fas fa-trash"></i></button>
                             </div>`
                        ]).draw(false);
                    });
                }
            }
        });
    }

    function loadClasses() {
        $.ajax({
            url: 'api/students_api.php?action=fetch_classes',
            type: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    let options = '<option value="">-- เลือกชั้นเรียน --</option>';
                    response.data.forEach(function(cls) {
                        options += `<option value="${cls.id}">${cls.class_name}</option>`;
                    });
                    $('.class-dropdown').html(options);
                }
            }
        });
    }

    loadStudents();
    loadClasses();

    $('#addStudentForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังเซฟ...');

        $.ajax({
            url: 'api/students_api.php?action=add',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                btn.prop('disabled', false).html('บันทึกข้อมูล');
                if (response.status === 'success') {
                    $('#addStudentModal').modal('hide');
                    $('#addStudentForm')[0].reset();
                    Swal.fire({ icon: 'success', title: 'สำเร็จ', text: response.message, timer: 2000, showConfirmButton: false });
                    loadStudents();
                } else {
                    Swal.fire('ข้อผิดพลาด', response.message, 'error');
                }
            }
        });
    });

    $(document).on('click', '.edit-btn', function() {
        const data = $(this).data('info');
        $('#edit_id').val(data.id);
        $('#edit_student_id').val(data.student_id);
        $('#edit_fullname').val(data.fullname);
        $('#edit_birthdate').val(data.birthdate);
        $('#edit_class_id').val(data.class_id);
        $('#edit_parent_name').val(data.parent_name);
        $('#edit_parent_phone').val(data.parent_phone);
        
        if(data.profile_picture) {
            $('#current_profile_preview').html(`<img src="${data.profile_picture}" class="rounded shadow-sm" width="100" style="border: 3px solid #fff;">`);
        } else {
            $('#current_profile_preview').empty();
        }
        $('#editStudentModal').modal('show');
    });

    $('#editStudentForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังอัปเดต...');

        $.ajax({
            url: 'api/students_api.php?action=update',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                btn.prop('disabled', false).html('บันทึกการแก้ไข');
                if (response.status === 'success') {
                    $('#editStudentModal').modal('hide');
                    Swal.fire({ icon: 'success', title: 'สำเร็จ', text: response.message, timer: 2000, showConfirmButton: false });
                    loadStudents();
                } else {
                    Swal.fire('ข้อผิดพลาด', response.message, 'error');
                }
            }
        });
    });

    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'ยืนยันการลบนักเรียน?',
            text: "ข้อมูลและบัญชีของนักเรียนจะถูกลบถาวร!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('api/students_api.php?action=delete', { id: id }, function(response) {
                    if (response.status === 'success') {
                        Swal.fire('ลบเสร็จสิ้น!', response.message, 'success');
                        loadStudents();
                    }
                });
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
