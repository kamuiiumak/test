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
        <h2 class="h3 page-title mb-2"><i class="fas fa-layer-group me-2 text-primary"></i>จัดการข้อมูลระดับชั้นเรียน</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-info-circle me-1"></i>กำหนดระดับชั้นเรียนทั้งหมดในสถานศึกษา</p>
    </div>
    <button class="btn-primary-gradient" data-bs-toggle="modal" data-bs-target="#addClassModal">
        <i class="fas fa-plus me-2"></i>เพิ่มระดับชั้น
    </button>
</div>

<div class="glass-container mb-4 fade-in-up delay-1">
    <div class="table-responsive">
        <table class="custom-table" id="classTable" width="100%">
            <thead>
                <tr>
                    <th width="10%">ID</th>
                    <th>ชื่อระดับชั้นเรียน (Class Name)</th>
                    <th width="15%" class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody id="classListData">
                <!-- Data loaded via AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-plus-circle me-2"></i>เพิ่มข้อมูลระดับชั้นเรียน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addClassForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อระดับชั้นเรียน</label>
                        <input type="text" name="class_name" class="form-control" placeholder="เช่น ประถมศึกษาปีที่ 1" required>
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
<div class="modal fade" id="editClassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-edit me-2"></i>แก้ไขข้อมูลระดับชั้นเรียน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editClassForm">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อระดับชั้นเรียน</label>
                        <input type="text" name="class_name" id="edit_name" class="form-control" required>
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
    let classTable = $('#classTable').DataTable({
        "pageLength": 10,
        "language": {
            "search": "ค้นหา:",
            "lengthMenu": "แสดง _MENU_ รายการ",
            "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ รายการ",
            "paginate": { "first": "แรก", "last": "สุดท้าย", "next": "ถัดไป", "previous": "ก่อนหน้า" }
        }
    });

    function loadClasses() {
        $.get('api/classes_api.php?action=fetch_classes', function(res) {
            if (res.status === 'success') {
                classTable.clear().draw();
                res.data.forEach(function(item) {
                    classTable.row.add([
                        `<span class="fw-bold text-muted">${item.id}</span>`,
                        `<span class="fw-bold" style="color: #2d3748;">${item.class_name}</span>`,
                        `<div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-light border text-warning btn-action edit-btn" data-id="${item.id}" data-name="${item.class_name}"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-light border text-danger btn-action delete-btn" data-id="${item.id}"><i class="fas fa-trash"></i></button>
                         </div>`
                    ]).draw(false);
                });
            }
        });
    }

    loadClasses();

    $('#addClassForm').submit(function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังบันทึก...');

        $.post('api/classes_api.php?action=add_class', $(this).serialize(), function(res) {
            btn.prop('disabled', false).html('บันทึกข้อมูล');
            if (res.status === 'success') {
                $('#addClassModal').modal('hide');
                $('#addClassForm')[0].reset();
                Swal.fire({ icon: 'success', title: 'สำเร็จ', text: res.message, timer: 2000, showConfirmButton: false });
                loadClasses();
            } else {
                Swal.fire('ข้อผิดพลาด', res.message, 'error');
            }
        });
    });

    $(document).on('click', '.edit-btn', function() {
        $('#edit_id').val($(this).data('id'));
        $('#edit_name').val($(this).data('name'));
        $('#editClassModal').modal('show');
    });

    $('#editClassForm').submit(function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>กำลังอัปเดต...');

        $.post('api/classes_api.php?action=update_class', $(this).serialize(), function(res) {
            btn.prop('disabled', false).html('บันทึกการแก้ไข');
            if (res.status === 'success') {
                $('#editClassModal').modal('hide');
                Swal.fire({ icon: 'success', title: 'อัปเดตแล้ว', text: res.message, timer: 2000, showConfirmButton: false });
                loadClasses();
            } else {
                Swal.fire('ข้อผิดพลาด', res.message, 'error');
            }
        });
    });

    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'ยืนยันการลบ?',
            text: "ข้อมูลระดับชั้นเรียนนี้จะถูกลบถาวร!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('api/classes_api.php?action=delete_class', { id: id }, function(res) {
                    if (res.status === 'success') {
                        Swal.fire('ลบเสร็จสิ้น!', res.message, 'success');
                        loadClasses();
                    }
                });
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
