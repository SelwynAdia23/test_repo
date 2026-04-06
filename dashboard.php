<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get user information from session
$user_fname = $_SESSION['fname'] ?? 'User';
$user_lname = $_SESSION['lname'] ?? '';
$user_email = $_SESSION['email'] ?? '';

// Database connection
require_once('dbcon.php');
$sql = "SELECT * FROM students ORDER BY lname ASC";
$result = $conn->query($sql);

// Count statistics
$total_students = $result->num_rows;
$male_count = $conn->query("SELECT COUNT(*) as count FROM students WHERE sex = 'Male'")->fetch_assoc()['count'];
$female_count = $conn->query("SELECT COUNT(*) as count FROM students WHERE sex = 'Female'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>EduManage | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="bootstrap.css" rel="stylesheet">
    <script src="jquery-3.7.1.min.js"></script>
    <script src="bootstrap.js"></script>
    <script src="sweetalert.js"></script>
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
            padding-top: 0;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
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
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .main-content {
            margin-left: 250px;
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
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .welcome-panel {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 16px;
            padding: 2rem;
            grid-column: 1 / -1;
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .card-icon.total {
            background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
            color: var(--info-color);
        }
        
        .card-icon.male {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: var(--primary-color);
        }
        
        .card-icon.female {
            background: linear-gradient(135deg, #fce4ec, #f8bbd9);
            color: #e91e63;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
        
        .modal-profile {
            padding: 2rem;
            text-align: center;
        }
        
        .modal-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 600;
            margin: 0 auto 1.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--light-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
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
                <a href="dashboard.php" class="nav-link active">
                    <i class="bi bi-pie-chart"></i>
                    Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="students.php" class="nav-link active">
                    <i class="bi bi-people-fill"></i>
                    Students
                </a>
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
        <!-- Header -->
        <div class="header-bar">
            <button class="menu-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="user-profile" data-bs-toggle="modal" data-bs-target="#profileModal">
                <div class="avatar">
                    <?php echo strtoupper(substr($user_fname, 0, 1)); ?>
                </div>
                <div>
                    <div class="fw-semibold"><?php echo htmlspecialchars($user_fname . ' ' . $user_lname); ?></div>
                    <small class="text-muted"><?php echo htmlspecialchars($user_email); ?></small>
                </div>
                <i class="bi bi-chevron-down"></i>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-grid">
            <!-- Welcome Panel -->
            <div class="welcome-panel">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="display-6 fw-bold">Welcome back, <?php echo htmlspecialchars($user_fname); ?>!</h1>
                        <p class="opacity-90">Manage your students and track performance metrics</p>
                    </div>
                    <div class="avatar" style="width: 80px; height: 80px; font-size: 2rem;">
                        <?php echo strtoupper(substr($user_fname, 0, 1)); ?>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-card">
                <div class="card-icon total">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-number"><?php echo $total_students; ?></div>
                <div class="stat-label">Total Students</div>
                <div class="text-muted mt-2">All registered students in the system</div>
            </div>

            <div class="stats-card">
                <div class="card-icon male">
                    <i class="bi bi-gender-male"></i>
                </div>
                <div class="stat-number"><?php echo $male_count; ?></div>
                <div class="stat-label">Male Students</div>
                <div class="text-muted mt-2">Currently enrolled male students</div>
            </div>

            <div class="stats-card">
                <div class="card-icon female">
                    <i class="bi bi-gender-female"></i>
                </div>
                <div class="stat-number"><?php echo $female_count; ?></div>
                <div class="stat-label">Female Students</div>
                <div class="text-muted mt-2">Currently enrolled female students</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="stats-card">
            <h5 class="fw-semibold mb-3">Quick Actions</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="students.php" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-plus-circle"></i>
                        Add Student
                    </a>
                </div>
                
                <div class="modal-body">
                    <div class="modal-profile">
                        <div class="modal-avatar">
                            <?php echo strtoupper(substr($user_fname, 0, 1)); ?>
                        </div>
                        <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user_fname . ' ' . $user_lname); ?></h4>
                        <p class="text-muted"><?php echo htmlspecialchars($user_email); ?></p>
                        
                        <div class="mt-4">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="text-start">
                                    <small class="text-muted">First Name</small>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($user_fname); ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="text-start">
                                    <small class="text-muted">Last Name</small>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($user_lname); ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="text-start">
                                    <small class="text-muted">Email Address</small>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($user_email); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Edit Profile</button>
                </div>
            </div>
        </div>
    </div>

    <script>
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
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>