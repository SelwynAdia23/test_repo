<?php
require_once('dbcon.php');
$sql = "SELECT * FROM students ORDER BY lname ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link href="bootstrap.css" rel="stylesheet">
    <script src="bootstrap.js"></script>
    <script src="sweetalert.js"></script>
    <script src="jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="sweetalert.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --light-bg: #f8f9fa;
            --dark-bg: #212529;
            --success-color: #06d6a0;
            --warning-color: #ffd166;
            --info-color: #118ab2;
        }
        
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 200px;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .nav-menu {
            padding: 1.5rem 0;
        }
        
        .nav-item {
            margin: 0.25rem 1rem;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .main-content {
            margin-left: 200px;
            padding: 1.5rem;
            min-height: 100vh;
        }
        
        .header-bar {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            margin: 0;
            color: var(--dark-bg);
            font-weight: 600;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: background 0.3s ease;
        }
        
        .user-profile:hover {
            background: var(--light-bg);
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: none;
            overflow: hidden;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #eef2f7;
            padding: 1.25rem 1.5rem;
        }
        
        .card-title {
            margin: 0;
            color: var(--dark-bg);
            font-weight: 600;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.3s ease;
            width: 100%;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.2);
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block !important;
            }
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-color);
            cursor: pointer;
        }
        
        /* Table Styles */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            padding: 1rem;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(67, 97, 238, 0.05);
            transform: translateY(-2px);
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #eef2f7;
        }
        
        .btn-add {
            background: var(--success-color);
            border: none;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-add:hover {
            background: #05c18e;
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background: var(--warning-color);
            border: none;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            color: #000;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover {
            background: #ffc750;
            transform: translateY(-2px);
        }
        
        .btn-delete {
            background: #ef476f;
            border: none;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-delete:hover {
            background: #e93c66;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="logo">
                <i class="bi bi-mortarboard-fill"></i>
                EduManage
            </a>
        </div>
        <div class="nav-menu">
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="bi bi-house-fill"></i>
                    Dashboard
                </a>
            </div>
            <div class="nav-item mt">
                <button class="logout-btn w-100" id="logoutBtn">
                    <i class="bi bi-people-fill"></i>
                    Students
                </button>
            </div>
            <div class="nav-item mt-4">
                <button class="logout-btn w-100" id="logoutBtn">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </div>
        </div>
        
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header-bar">
            <h4 class="page-title">Student Management</h4>
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Student List</h5>
                <button id="btn_new" class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalStudent">
                    <i class="bi bi-plus"></i> Add Student
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="studentTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Last Name</th>
                                <th>First Name</th>
                                <th>Middle Name</th>
                                <th>Sex</th>
                                <th>Age</th>
                                <th>Date of Birth</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['lname']; ?></td>
                                <td><?= $row['fname']; ?></td>
                                <td><?= $row['mname']; ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['sex'] == 'Male' ? 'primary' : 'danger'; ?>">
                                        <?= $row['sex']; ?>
                                    </span>
                                </td>
                                <td><?= $row['age']; ?></td>
                                <td><?= date('F j, Y', strtotime($row['birthdate'])) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-edit btn-edit"
                                            data-id="<?= $row['id']; ?>"
                                            data-fname="<?= $row['fname']; ?>"
                                            data-mname="<?= $row['mname']; ?>"
                                            data-lname="<?= $row['lname']; ?>"
                                            data-sex="<?= $row['sex']; ?>"
                                            data-age="<?= $row['age']; ?>"
                                            data-birthdate="<?= $row['birthdate']; ?>"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Edit Student">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button onclick="confirmDelete(<?= $row['id']; ?>)"
                                            class="btn btn-delete"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Delete Student">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php } 
                            } else { ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-people display-4 mb-3"></i>
                                        <p class="mb-0">No students found</p>
                                        <small>Click "Add Student" to add new records</small>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalStudent" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <form id="studentForm" class="was-validated">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">New Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="fname" name="fname" placeholder="First Name" required>
                            <label for="fname">First Name</label>
                            <div class="invalid-feedback">Please fill out this field.</div>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="mname" name="mname" placeholder="Middle Name">
                            <label for="mname">Middle Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="lname" name="lname" placeholder="Last Name" required>
                            <label for="lname">Last Name</label>
                        </div>

                        <label class="form-label d-block mb-1">Sex</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sex" id="male" value="Male" required>
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sex" id="female" value="Female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                        <div class="form-floating mb-3 mt-3">
                            <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                            <label for="birthdate">Date of Birth</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="age" name="age" placeholder="Age" required readonly>
                            <label for="age">Age</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btnSave">Save</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Your existing JavaScript code remains the same
        $('#studentForm').on('submit', function(e) {
            e.preventDefault();
            const formData = $(this).serialize();
            $.ajax({
                url: 'save_student.php',
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.trim() === "created") {
                        $('#modalStudent').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Created!', text: 'New student was added successfully.', timer: 1500, showConfirmButton: false });
                    } else if (response.trim() === "updated") {
                        $('#modalStudent').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Updated!', text: 'Student record was updated successfully.', timer: 1500, showConfirmButton: false });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Operation failed. Please try again.' });
                    }
                    $('#studentTable').load(location.href + " #studentTable>*", "");
                }
            });
        });

        $(document).on('click', '.btn-edit', function() {
            $('#modalTitle').text('Edit Student');
            $('#btnSave').text('Update');
            $('#id').val($(this).data('id'));
            $('#fname').val($(this).data('fname'));
            $('#mname').val($(this).data('mname'));
            $('#lname').val($(this).data('lname'));
            $('input[name="sex"][value="' + $(this).data('sex') + '"]').prop('checked', true);
            $('#age').val($(this).data('age'));
            $('#birthdate').val($(this).data('birthdate'));
            $('#modalStudent').modal('show');
        });

        $('#btn_new').on('click', function() {
            $('#modalTitle').text('New Student');
            $('#btnSave').text('Save');
            $('#studentForm')[0].reset();
            $('#id').val('');
        });

        $('#birthdate').change(function() {
            let today = new Date();
            let bdate = new Date($('#birthdate').val());
            let age = today.getFullYear() - bdate.getFullYear();
            let m = today.getMonth() - bdate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < bdate.getDate())) {
                age--;
            }
            $('#age').val(age);
        });

        function confirmDelete(id) {
            Swal.fire({
                title: "Are you sure to delete this record?",
                text: "This record will be permanently deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "delete.php",
                        method: "GET",
                        data: { id: id },
                        success: function(data) {
                            Swal.fire({
                                icon: "success",
                                title: "Deleted!",
                                text: "Student record has been deleted.",
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#studentTable').load(location.href + " #studentTable>*", "");
                        }
                    });
                }
            });
        }

        $(document).ready(function() {
            // Toggle sidebar on mobile
            $('#menuToggle').on('click', function() {
                $('#sidebar').toggleClass('show');
            });
            
            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(event) {
                if ($(window).width() <= 992) {
                    if (!$(event.target).closest('#sidebar').length && 
                        !$(event.target).closest('#menuToggle').length && 
                        $('#sidebar').hasClass('show')) {
                        $('#sidebar').removeClass('show');
                    }
                }
            });
            
            // Logout functionality
            $("#logoutBtn").on("click", function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Confirm Logout',
                    text: "Are you sure you want to sign out?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4361ee',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, logout',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "logout.php",
                            type: "POST",
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Signed Out',
                                    text: 'You have been successfully logged out',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: '#4361ee',
                                    color: 'white'
                                }).then(() => {
                                    window.location = "index.php";
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Unable to logout. Please try again.'
                                });
                            }
                        });
                    }
                });
            });
            
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>