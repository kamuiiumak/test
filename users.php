<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Security: Kick out non-admin users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'ไม่มีสิทธิ์เข้าถึง',
            text: 'หน้านี้สงวนสิทธิ์สำหรับผู้ดูแลระบบ (Admin) เท่านั้น!',
            allowOutsideClick: false
        }).then(() => {
            window.location.href = 'dashboard.php';
        });
    </script>";
    exit;
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Glassmorphism Styles (Theme #FE9EC7) */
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
    animation: fadeInUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    opacity: 0;
}
.delay-1 { animation-delay: 0.1s; }

/* Table Styling */
.users-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
}
.users-table th {
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    padding: 12px 16px;
    border-bottom: 2px solid #edf2f9;
}
.users-table tbody tr {
    background: #ffffff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    border-radius: 8px;
    transition: all 0.2s ease;
}
.users-table tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(254, 158, 199, 0.12);
}
.users-table td {
    padding: 14px 16px;
    vertical-align: middle;
}
.users-table td:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
.users-table td:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }

/* Role Badges */
.role-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.role-admin { background-color: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; }
.role-teacher { background-color: #d1fae5; color: #047857; border: 1px solid #a7f3d0; }
.role-student { background-color: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; }

/* Buttons */
.btn-primary-gradient {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border: none;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(254, 158, 199, 0.3);
}
.btn-primary-gradient:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(254, 158, 199, 0.4);
    color: white;
}

.btn-action {
    width: 34px;
    height: 34px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    transition: all 0.2s;
}
.btn-action:hover { transform: scale(1.1); }

/* Custom Modal */
.modal-content.glass-modal {
    border: none;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}
.modal-header.glass-modal-header {
    border-bottom: 2px solid #f1f5f9;
    background: #fff;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
}
</style>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 fade-in-up">
    <div>
        <h2 class="h3 page-title mb-2"><i class="fas fa-users-cog me-2 text-primary"></i>จัดการสิทธิ์การเข้าถึง (Users)</h2>
        <p class="text-muted mb-0 small"><i class="fas fa-shield-alt me-1 text-success"></i>ส่วนจัดการบัญชีผู้ใช้และรหัสผ่าน สำหรับผู้ดูแลระบบ</p>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn btn-warning text-dark fw-bold shadow-sm" id="btnAutoGenerate">
            <i class="fas fa-magic me-2"></i>เปิดบัญชีอัตโนมัติ
        </button>
        <button class="btn btn-primary-gradient" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-user-plus me-2"></i>เพิ่มผู้ใช้งาน
        </button>
    </div>
</div>

<!-- Table Section -->
<div class="glass-container mb-4 fade-in-up delay-1">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0 font-weight-bold" style="color: var(--primary-dark);"><i class="fas fa-list me-2"></i>รายการบัญชีผู้ใช้</h5>
    </div>
    <div class="table-responsive">
        <table class="users-table" id="usersTable">
            <thead>
                <tr>
                    <th width="8%">#</th>
                    <th width="20%">ชื่อผู้ใช้ (Username)</th>
                    <th width="30%">ชื่อเชื่อมโยง (Linked Profile)</th>
                    <th width="15%">สิทธิ์การเข้าถึง</th>
                    <th width="12%">วันที่สมัคร</th>
                    <th class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody id="usersListBody">
                <tr><td colspan="6" class="text-center py-4"><i class="fas fa-spinner fa-spin me-2 text-primary"></i>กำลังโหลดข้อมูล...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-user-plus me-2"></i>สร้างบัญชีผู้ใช้งาน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addUserForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อผู้ใช้ (Student ID / Teacher ID)</label>
                        <input type="text" class="form-control" name="username" required placeholder="กรอก Username เช่น T001, 66001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">รหัสผ่านเริ่มต้น</label>
                        <input type="text" class="form-control bg-light text-muted" name="password" value="123456" readonly>
                        <small class="text-danger mt-1 d-block">* รหัสผ่านเริ่มต้นคือ 123456</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">สิทธิ์การเข้าถึง (Role)</label>
                        <select class="form-select" name="role" required>
                            <option value="student">Student (นักเรียน)</option>
                            <option value="teacher">Teacher (คุณครู)</option>
                            <option value="admin">Admin (ผู้ดูแลระบบ)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary-gradient px-4">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header glass-modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="fas fa-user-tag me-2"></i>ปรับเปลี่ยนสิทธิ์ (Role)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editRoleForm">
                <input type="hidden" id="edit_user_id" name="id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control bg-light" id="edit_username" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">สิทธิ์การเข้าถึงใหม่</label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="student">Student (นักเรียน)</option>
                            <option value="teacher">Teacher (คุณครู)</option>
                            <option value="admin">Admin (ผู้ดูแลระบบ)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary-gradient px-4">บังคับใช้สิทธิ์ใหม่</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    
    // Toast Configuration
    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    function getRoleBadge(role) {
        if(role === 'admin') return '<span class="role-badge role-admin"><i class="fas fa-crown me-1"></i> Admin</span>';
        if(role === 'teacher') return '<span class="role-badge role-teacher"><i class="fas fa-chalkboard-teacher me-1"></i> Teacher</span>';
        return '<span class="role-badge role-student"><i class="fas fa-user-graduate me-1"></i> Student</span>';
    }

    // Load Data
    function loadUsers() {
        $.get('api/users_api.php?action=fetch', function(res) {
            if (res.status === 'success') {
                let html = '';
                if(res.data.length === 0) {
                    html = '<tr><td colspan="6" class="text-center text-muted py-4">ไม่พบข้อมูล</td></tr>';
                } else {
                    res.data.forEach((u, i) => {
                        const date = new Date(u.created_at).toLocaleDateString('th-TH');
                        const isMainAdmin = u.id == 1;
                        
                        // Disable actions for main admin #1
                        const actionButtons = isMainAdmin ? 
                            `<span class="badge bg-secondary">System Admin</span>` : 
                            `
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-light border text-primary btn-action edit-role-btn" title="เปลี่ยนสิทธิ์" data-id="${u.id}" data-username="${u.username}" data-role="${u.role}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-light border text-warning btn-action reset-pwd-btn" title="รีเซ็ตรหัสผ่านเป็น 123456" data-id="${u.id}" data-username="${u.username}">
                                    <i class="fas fa-key"></i>
                                </button>
                                <button class="btn btn-light border text-danger btn-action delete-btn" title="ลบบัญชี" data-id="${u.id}" data-username="${u.username}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                            `;

                        html += `
                            <tr style="animation: fadeInUp 0.4s ease forwards; opacity:0; animation-delay: ${i*0.02}s;">
                                <td class="text-muted fw-bold">${i+1}</td>
                                <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-light d-flex justify-content-center align-items-center me-3" style="width:36px; height:36px; border: 2px solid #FE9EC7;">
                                            <i class="fas fa-user-circle text-primary" style="opacity:0.7"></i>
                                        </div>
                                        ${u.username}
                                </div>
                                <td>${u.linked_name ? `<span class="text-dark"><i class="fas fa-link text-success me-1 small"></i>${u.linked_name}</span>` : `<span class="text-muted fst-italic">- ยังไม่ผูกโปรไฟล์ -</span>`}</td>
                                <td>${getRoleBadge(u.role)}</td>
                                <td class="text-muted small"><i class="far fa-calendar-alt me-1"></i>${date}</td>
                                <td class="text-center">${actionButtons}</td>
                            </tr>
                        `;
                    });
                }
                $('#usersListBody').html(html);
            }
        });
    }

    // Initial load
    loadUsers();

    // Auto Generate Users
    $('#btnAutoGenerate').click(function() {
        Swal.fire({
            title: 'สร้างบัญชีอัตโนมัติ?',
            text: "ระบบจะค้นหานักเรียนและคุณครูที่ยังไม่มี User และสร้างบัญชีให้โดยใช้รหัสนักเรียน/ครู เป็น Username และ '123456' เป็นรหัสผ่านเริ่มต้น",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#f07ea8',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: '<i class="fas fa-magic me-1"></i> ยืนยันสร้างบัญชี',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'กำลังประมวลผล...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                $.post('api/users_api.php?action=auto_generate', function(res) {
                    if (res.status === 'success') {
                        Swal.fire('สำเร็จ!', res.message, 'success');
                        loadUsers();
                    } else {
                        Swal.fire('ผิดพลาด', res.message, 'error');
                    }
                });
            }
        });
    });

    // Add User Form
    $('#addUserForm').submit(function(e) {
        e.preventDefault();
        const btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> รอสักครู่...');

        $.post('api/users_api.php?action=create', $(this).serialize(), function(res) {
            btn.prop('disabled', false).text('บันทึก');
            if (res.status === 'success') {
                $('#addUserModal').modal('hide');
                $('#addUserForm')[0].reset();
                Toast.fire({ icon: 'success', title: res.message });
                loadUsers();
            } else {
                Swal.fire('เกิดข้อผิดพลาด', res.message, 'error');
            }
        });
    });

    // Edit Role Click
    $(document).on('click', '.edit-role-btn', function() {
        $('#edit_user_id').val($(this).data('id'));
        $('#edit_username').val($(this).data('username'));
        $('#edit_role').val($(this).data('role'));
        $('#editRoleModal').modal('show');
    });

    // Save Edit Role
    $('#editRoleForm').submit(function(e) {
        e.preventDefault();
        $.post('api/users_api.php?action=update_role', $(this).serialize(), function(res) {
            if (res.status === 'success') {
                $('#editRoleModal').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                loadUsers();
            } else {
                Swal.fire('เกิดข้อผิดพลาด', res.message, 'error');
            }
        });
    });

    // Reset Password Click
    $(document).on('click', '.reset-pwd-btn', function() {
        const id = $(this).data('id');
        const username = $(this).data('username');
        Swal.fire({
            title: `รีเซ็ตรหัสผ่าน ${username}?`,
            html: `คุณกำลังจะรีเซ็ตรหัสผ่านของ <b>${username}</b> <br> รหัสผ่านใหม่จะเป็น <b class="text-danger border px-2 py-1 rounded ms-1 bg-light">123456</b>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: '<i class="fas fa-key me-1"></i> ยืนยันรีเซ็ต'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('api/users_api.php?action=reset_password', { id: id }, function(res) {
                    if (res.status === 'success') {
                        Swal.fire('รีเซ็ตสำเร็จ!', `รหัสผ่านของ ${username} คือ 123456 เรียบร้อย`, 'success');
                    } else {
                        Swal.fire('ผิดพลาด', res.message, 'error');
                    }
                });
            }
        });
    });

    // Delete User Click
    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        const username = $(this).data('username');
        Swal.fire({
            title: 'แน่ใจหรือไม่?',
            text: `ต้องการลบบัญชี ${username} ใช่หรือไม่ การกระทำนี้ไม่สามารถย้อนกลับได้!`,
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#cbd5e1',
            confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> ยืนยันลบข้อมูล'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('api/users_api.php?action=delete', { id: id }, function(res) {
                    if (res.status === 'success') {
                        Toast.fire({ icon: 'success', title: res.message });
                        loadUsers();
                    } else {
                        Swal.fire('ผิดพลาด', res.message, 'error');
                    }
                });
            }
        });
    });

});
</script>

<?php require_once 'includes/footer.php'; ?>
