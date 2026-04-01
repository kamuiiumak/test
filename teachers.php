<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireAuth(['admin']);

// Fetch Real Data from Database
try {
    $teacher_count = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
    $student_count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $class_count   = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
    $subject_count = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
} catch (Exception $e) {
    // Fallback to 0 if table not exists yet
    $teacher_count = $student_count = $class_count = $subject_count = 0;
}

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 text-gray-800">จัดการข้อมูลครูผู้สอน</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
        <i class="fas fa-plus me-2"></i> เพิ่มครูผู้สอน
    </button>
</div>

<!-- ตารางรายชื่อครู -->
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="teacherTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>รูปโปรไฟล์</th>
                        <th>รหัสครู</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>เบอร์โทรศัพท์ / Line ID</th>
                        <th>หมวดวิชา</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody id="teacherListData">
                    <!-- ข้อมูลจะถูกโหลดผ่าน AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal เพิ่มครู -->
<div class="modal fade" id="addTeacherModal" tabindex="-1" aria-labelledby="addTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTeacherModalLabel">เพิ่มข้อมูลครูผู้สอน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addTeacherForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">รหัสประจำตัวครู (ใช้เป็น Username)</label>
                        <input type="text" name="teacher_id" class="form-control" placeholder="เช่น T001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Line ID</label>
                        <input type="text" name="line_id" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">รูปโปรไฟล์</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">หมวดวิชาที่สังกัด</label>
                        <select name="department" class="form-select">
                            <option value="วิทยาศาสตร์">วิทยาศาสตร์</option>
                            <option value="คณิตศาสตร์">คณิตศาสตร์</option>
                            <option value="ภาษาไทย">ภาษาไทย</option>
                            <option value="ภาษาอังกฤษ">ภาษาอังกฤษ</option>
                            <option value="สังคมศึกษา">สังคมศึกษา</option>
                        </select>
                    </div>
                    <p class="text-muted small">* รหัสผ่านตั้งต้นคือ 123456</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal แก้ไขครู -->
<div class="modal fade" id="editTeacherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">แก้ไขข้อมูลครูผู้สอน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editTeacherForm">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">รหัสประจำตัว (แก้ไขไม่ได้)</label>
                        <input type="text" id="edit_teacher_id" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" name="fullname" id="edit_fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">เบอร์โทรศัพท์</label>
                        <input type="text" name="phone" id="edit_phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Line ID</label>
                        <input type="text" name="line_id" id="edit_line_id" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">เปลี่ยนรูปโปรไฟล์</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
                        <div id="current_profile_preview" class="mt-2"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">หมวดวิชา</label>
                        <select name="department" id="edit_department" class="form-select">
                            <option value="วิทยาศาสตร์">วิทยาศาสตร์</option>
                            <option value="คณิตศาสตร์">คณิตศาสตร์</option>
                            <option value="ภาษาไทย">ภาษาไทย</option>
                            <option value="ภาษาอังกฤษ">ภาษาอังกฤษ</option>
                            <option value="สังคมศึกษา">สังคมศึกษา</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let teacherTable = $('#teacherTable').DataTable();

    // 1. Fetch Teachers List
    function loadTeachers() {
        $.ajax({
            url: 'api/teachers_api.php?action=fetch',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    teacherTable.clear().draw();
                    response.data.forEach(function(teacher) {
                        let imgHtml = teacher.profile_picture 
                            ? `<img src="${teacher.profile_picture}" class="rounded-circle" width="40" height="40" style="object-fit: cover;">`
                            : `<img src="https://ui-avatars.com/api/?name=${encodeURIComponent(teacher.fullname)}&background=FE9EC7&color=fff" class="rounded-circle" width="40" height="40">`;
                        
                        let lineHtml = teacher.line_id 
                            ? `<a href="https://line.me/R/ti/p/~${teacher.line_id}" target="_blank" class="text-success text-decoration-none small fw-bold"><i class="fab fa-line"></i> ${teacher.line_id}</a>`
                            : `<span class="text-muted small">-</span>`;

                        teacherTable.row.add([
                            imgHtml,
                            `<span class="fw-bold">${teacher.teacher_id}</span>`,
                            `<span class="text-dark">${teacher.fullname}</span>`,
                            `<div><a href="tel:${teacher.phone}" class="text-primary text-decoration-none small"><i class="fas fa-phone-alt me-1"></i> ${teacher.phone || '-'}</a></div>
                             <div>${lineHtml}</div>`,
                            `<span class="badge bg-light text-primary border">${teacher.department || '-'}</span>`,
                            `<div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-warning edit-btn" data-info='${JSON.stringify(teacher)}'><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${teacher.id}"><i class="fas fa-trash"></i></button>
                             </div>`
                        ]).draw(false);
                    });
                }
            }
        });
    }

    loadTeachers();

    // 2. Add Teacher
    $(document).off('submit', '#addTeacherForm').on('submit', '#addTeacherForm', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        let formData = new FormData(this);
        $.ajax({
            url: 'api/teachers_api.php?action=add',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    $('#addTeacherModal').modal('hide');
                    $('#addTeacherForm')[0].reset();
                    Swal.fire('สำเร็จ', response.message, 'success');
                    loadTeachers();
                } else {
                    Swal.fire('ข้อผิดพลาด', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                Swal.fire('ข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', 'error');
            }
        });
        return false;
    });

    // 3. Edit Teacher (Load to Modal)
    $(document).on('click', '.edit-btn', function() {
        const data = $(this).data('info');
        $('#edit_id').val(data.id);
        $('#edit_teacher_id').val(data.teacher_id);
        $('#edit_fullname').val(data.fullname);
        $('#edit_phone').val(data.phone);
        $('#edit_line_id').val(data.line_id);
        $('#edit_department').val(data.department);
        
        if(data.profile_picture) {
            $('#current_profile_preview').html(`<img src="${data.profile_picture}" class="img-thumbnail" width="80">`);
        } else {
            $('#current_profile_preview').empty();
        }
        
        $('#editTeacherModal').modal('show');
    });

    // 4. Update Teacher
    $(document).off('submit', '#editTeacherForm').on('submit', '#editTeacherForm', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        let formData = new FormData(this);
        $.ajax({
            url: 'api/teachers_api.php?action=update',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    $('#editTeacherModal').modal('hide');
                    Swal.fire('สำเร็จ', response.message, 'success');
                    loadTeachers();
                } else {
                    Swal.fire('ข้อผิดพลาด', response.message, 'error');
                }
            }
        });
        return false;
    });

    // 5. Delete Teacher
    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'ยืนยันการลบ?',
            text: "ข้อมูลนี้และบัญชีผู้ใช้งานจะถูกลบถาวร!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'api/teachers_api.php?action=delete',
                    type: 'POST',
                    data: { id: id },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('ถูกลบแล้ว!', response.message, 'success');
                            loadTeachers();
                        }
                    }
                });
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
