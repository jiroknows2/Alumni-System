<?php
// Include alumni data from select.php
include '../CRUD/select.php';

$conn = new mysqli("localhost", "root", "", "alumnidb");

// Check token from URL
if (!isset($_GET['token'])) {
    die("Access denied. Token is missing.");
}

$token = $_GET['token'];

// Check token validity
$tokenStmt = $conn->prepare("SELECT user_id FROM sessions WHERE token = ?");
$tokenStmt->bind_param("s", $token);
$tokenStmt->execute();
$tokenResult = $tokenStmt->get_result();

if (!$tokenRow = $tokenResult->fetch_assoc()) {
    die("Access denied. Invalid token.");
}

$user_id = $tokenRow['user_id'];

// Get user details
$userStmt = $conn->prepare("SELECT first_name, middle_name, last_name, college_department, graduation_year FROM personal_info WHERE personal_id = ?");
$userStmt->bind_param("i", $user_id);
$userStmt->execute();
$userResult = $userStmt->get_result();

if (!$userRow = $userResult->fetch_assoc()) {
    die("User information not found.");
}

$f = $userRow['first_name'];
$m = $userRow['middle_name'];
$l = $userRow['last_name'];
$dep = $userRow['college_department'];
$graduationYear = $userRow['graduation_year'];

echo json_encode([
    'alumni' => $dataAlumni,
    'alumniRegistrations' => $dataAlumniRegistration,
    'forums' => $dataForumPost,
    'forumRequests' => $dataForum,
    'jobs' => $dataJobPost,
    'jobRequests' => $dataJob,
    'events' => $dataEvents,
    'eventRequests' => $dataEvent,
    'tracking' => $dataTrackingForm,
    'trackingRequests' => $dataTracking
]);

// Check if tracking form should be shown
$showForm = false;
$currentYear = date('Y');

if (($currentYear - $graduationYear) >= 2) {
    $trackCheck = $conn->prepare("SELECT * FROM tracking_responses WHERE alumni_id = ? AND year_filled = ?");
    $trackCheck->bind_param("ii", $user_id, $currentYear);
    $trackCheck->execute();
    $trackResult = $trackCheck->get_result();

    if ($trackResult->num_rows === 0) {
        $showForm = true;
    }

    $trackCheck->close();
}

// Close prepared statements
$tokenStmt->close();
$userStmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEUST Gabaldon Campus - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="try.css">
</head>
<body>
   
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="../icon/NEUST.png" alt="NEUST Logo" class="sidebar-logo">
                <div class="logo-text">NEUST Gabaldon</div>
            </div>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="admin-name">Administrator</div>
        </div>

        <ul class="nav-list">
            <li class="nav-item">
                <a href="#" class="nav-link active" data-section="dashboard">
                    <div class="nav-icon"><i class="fas fa-home"></i></div>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="alumni">
                    <div class="nav-icon"><i class="fas fa-user-graduate"></i></div>
                    <span class="nav-text">Alumni Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="forum">
                    <div class="nav-icon"><i class="fas fa-comments"></i></div>
                    <span class="nav-text">Forum Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="jobs">
                    <div class="nav-icon"><i class="fas fa-briefcase"></i></div>
                    <span class="nav-text">Job Listings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="events">
                    <div class="nav-icon"><i class="fas fa-calendar-alt"></i></div>
                    <span class="nav-text">Events</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="tracking">
                    <div class="nav-icon"><i class="fas fa-chart-line"></i></div>
                    <span class="nav-text">Alumni Tracking</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="settings">
                    <div class="nav-icon"><i class="fas fa-cog"></i></div>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-section="logout">
                    <div class="nav-icon"><i class="fas fa-sign-out-alt"></i></div>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Toggle Button -->
    <button class="toggle-btn" id="toggleBtn">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Header -->
        <header class="header">
            <h1 class="page-title" id="pageTitle">Dashboard</h1>
            <div class="header-right">
                <span id="currentDateTime"></span>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-area" id="contentArea">
            <!-- Dashboard Section -->
            <div id="dashboard-section" class="section-content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Total Alumni</div>
                            <div class="stat-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo count($dataAlumni); ?></div>
                        <div class="stat-description">Registered alumni in system</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Pending Registrations</div>
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo count($dataAlumniRegistration); ?></div>
                        <div class="stat-description">Awaiting approval</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Active Job Posts</div>
                            <div class="stat-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo count($dataJobPost); ?></div>
                        <div class="stat-description">Current job opportunities</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-title">Upcoming Events</div>
                            <div class="stat-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                        <div class="stat-number"><?php echo count($dataEvents); ?></div>
                        <div class="stat-description">This month</div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">Recent Activity</h2>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>User</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($dataAlumniRegistration, 0, 5) as $row): ?>
                                <tr>
                                    <td>New alumni registration</td>
                                    <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                    <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                                    <td><span class="status-badge status-pending">Pending</span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Alumni Section -->
            <div id="alumni-section" class="section-content hidden">
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">Alumni Management</h2>
                        <div class="section-actions">
                            <button class="btn btn-outline" onclick="showAlumniView('list')">
                                <i class="fas fa-list"></i> View Alumni
                            </button>
                            <button class="btn btn-secondary" onclick="showAlumniView('registrations')">
                                <i class="fas fa-clock"></i> Pending Registrations
                            </button>
                            <button class="btn btn-primary" onclick="showAlumniView('add')">
                                <i class="fas fa-plus"></i> Add Alumni
                            </button>
                        </div>
                    </div>

                    <!-- Alumni List View -->
                    <div id="alumni-list" class="view-content">
                        <div class="controls">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" class="search-input" placeholder="Search alumni..." data-table="alumni-table">
                            </div>
                        </div>
                        <div class="table-container">
                            <table class="data-table alumni-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Graduation Year</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataAlumni as $row): ?>
                                    <tr data-id="<?php echo $row['id']; ?>" data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                        <td><?php echo $row['college_department']; ?></td>
                                        <td><?php echo $row['graduation_year']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td>
                                            <button class="btn btn-primary" onclick="viewAlumniProfile('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pending Registrations View -->
                    <div id="alumni-registrations" class="view-content hidden">
                        <div class="controls">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" class="search-input" placeholder="Search registrations..." data-table="registrations-table">
                            </div>
                        </div>
                        <div class="table-container">
                            <table class="data-table registrations-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Graduation Year</th>
                                        <th>Email</th>
                                        <th>Submitted Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataAlumniRegistration as $row): 
                                        // Convert blob to base64 for profile & ID pictures
                                        $row['profile_picture'] = !empty($row['profile_picture'])
                                        ? 'data:image/jpeg;base64,' . base64_encode($row['profile_picture'])
                                        : '../icon/NEUST.png';

                                        $row['id_picture'] = !empty($row['id_picture'])
                                        ? 'data:image/jpeg;base64,' . base64_encode($row['id_picture'])
                                        : '../icon/NEUST.png';
                                    ?>
                                    <tr data-id="<?php echo $row['id']; ?>" data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['first_name'] . ' ' . $row['last_name']; ?></td>
                                        <td><?php echo $row['college_department']; ?></td>
                                        <td><?php echo $row['graduation_year']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <button class="btn btn-primary" onclick="viewRegistrationProfile('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Add Alumni Form View -->
                    <div id="alumni-add" class="view-content hidden">
                        <div class="form-container">
                            <form id="addAlumniForm">
                                <div class="form-grid">
                                    <div class="form-group">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-input capitalize" name="profile-first-name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Middle Name</label>
                                        <input type="text" class="form-input capitalize" name="profile-middle-name">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-input capitalize" name="profile-last-name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Gender</label>
                                        <select class="form-input" name="profile-gender" required>
                                            <option value="">Select</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-input" name="profile-email" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Department</label>
                                        <input type="text" class="form-input capitalize" name="profile-department" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Course Program</label>
                                        <input type="text" class="form-input" name="profile-course" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Graduation Year</label>
                                        <input type="number" class="form-input" name="profile-grad-year" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="tel" class="form-input" name="profile-mobile" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Profile Picture</label>
                                        <input type="file" class="form-input" name="profilePicture" accept="image/*" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Add Alumni
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Forum Section -->
            <div id="forum-section" class="section-content hidden">
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">Forum Management</h2>
                        <div class="section-actions">
                            <button class="btn btn-outline" onclick="showForumView('list')">
                                <i class="fas fa-list"></i> View Forums
                            </button>
                            <button class="btn btn-secondary" onclick="showForumView('requests')">
                                <i class="fas fa-clock"></i> Forum Requests
                            </button>
                            <button class="btn btn-primary" onclick="showForumView('add')">
                                <i class="fas fa-plus"></i> Add Forum
                            </button>
                        </div>
                    </div>

                    <!-- Forum List View -->
                    <div id="forum-list" class="view-content">
                        <div class="controls">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" class="search-input" placeholder="Search forums..." data-table="forum-table">
                            </div>
                        </div>
                        <div class="table-container">
                            <table class="data-table forum-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Author</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataForumPost as $row): ?>
                                    <tr forum-data-id="<?php echo $row['id']; ?>" forum-data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['title']; ?></td>
                                        <td><?php echo substr($row['description'], 0, 100) . '...'; ?></td>
                                        <td><?php echo $row['category']; ?></td>
                                        <td><?php echo $row['first_name']; ?></td>
                                        <td>
                                            <button class="btn btn-primary" onclick="viewForumProfile('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Forum Requests View -->
                    <div id="forum-requests" class="view-content hidden">
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Author</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataForum as $row): ?>
                                    <tr forum-data-id="<?php echo $row['id']; ?>" forum-data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['title']; ?></td>
                                        <td><?php echo substr($row['description'], 0, 100) . '...'; ?></td>
                                        <td><?php echo $row['category']; ?></td>
                                        <td><?php echo $row['first_name']; ?></td>
                                        <td>
                                            <button class="btn btn-success" onclick="approveForumPost('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jobs Section -->
            <div id="jobs-section" class="section-content hidden">
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">Job Listings Management</h2>
                        <div class="section-actions">
                            <button class="btn btn-outline" onclick="showJobView('list')">
                                <i class="fas fa-list"></i> View Jobs
                            </button>
                            <button class="btn btn-secondary" onclick="showJobView('requests')">
                                <i class="fas fa-clock"></i> Job Requests
                            </button>
                            <button class="btn btn-primary" onclick="showJobView('add')">
                                <i class="fas fa-plus"></i> Add Job
                            </button>
                        </div>
                    </div>

                    <!-- Job List View -->
                    <div id="job-list" class="view-content">
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Company</th>
                                        <th>Position</th>
                                        <th>Location</th>
                                        <th>Posted By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataJobPost as $row): ?>
                                    <tr job-data-id="<?php echo $row['id']; ?>" job-data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['company_name']; ?></td>
                                        <td><?php echo $row['position']; ?></td>
                                        <td><?php echo $row['company_address']; ?></td>
                                        <td><?php echo $row['first_name']; ?></td>
                                        <td>
                                            <button class="btn btn-primary" onclick="viewJobProfile('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Events Section -->
            <div id="events-section" class="section-content hidden">
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">Events Management</h2>
                        <div class="section-actions">
                            <button class="btn btn-outline" onclick="showEventView('list')">
                                <i class="fas fa-list"></i> View Events
                            </button>
                            <button class="btn btn-primary" onclick="showEventView('add')">
                                <i class="fas fa-plus"></i> Add Event
                            </button>
                        </div>
                    </div>

                    <!-- Event List View -->
                    <div id="event-list" class="view-content">
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Location</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataEvents as $row): ?>
                                    <tr event-data-id="<?php echo $row['id']; ?>" event-data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['event_name']; ?></td>
                                        <td><?php echo $row['location']; ?></td>
                                        <td><?php echo $row['date']; ?></td>
                                        <td><?php echo $row['time']; ?></td>
                                        <td>
                                            <button class="btn btn-primary" onclick="viewEventProfile('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tracking Section -->
            <div id="tracking-section" class="section-content hidden">
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">Alumni Tracking</h2>
                        <div class="section-actions">
                            <button class="btn btn-outline" onclick="showTrackingView('list')">
                                <i class="fas fa-list"></i> View Tracking Forms
                            </button>
                            <button class="btn btn-secondary" onclick="showTrackingView('new')">
                                <i class="fas fa-clock"></i> New Submissions
                            </button>
                        </div>
                    </div>

                    <!-- Tracking List View -->
                    <div id="tracking-list" class="view-content">
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Alumni Name</th>
                                        <th>Employment Status</th>
                                        <th>Job Title</th>
                                        <th>Employer</th>
                                        <th>Location</th>
                                        <th>Year Filled</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dataTrackingForm as $row): ?>
                                    <tr tracking-data-id="<?php echo $row['id']; ?>" tracking-data-profile='<?php echo json_encode($row); ?>'>
                                        <td><?php echo $row['alumni_name']; ?></td>
                                        <td><?php echo $row['employment_status']; ?></td>
                                        <td><?php echo $row['job_title']; ?></td>
                                        <td><?php echo $row['employer_name']; ?></td>
                                        <td><?php echo $row['location']; ?></td>
                                        <td><?php echo $row['year_filled']; ?></td>
                                        <td>
                                            <button class="btn btn-primary" onclick="viewTrackingProfile('<?php echo $row['id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div id="settings-section" class="section-content hidden">
                <div class="section-container">
                    <div class="section-header">
                        <h2 class="section-title">System Settings</h2>
                    </div>
                    <div class="loading">
                        <div class="spinner"></div>
                        Settings panel coming soon...
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Enhanced Profile Modal for Alumni -->
    <div id="profileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Alumni Profile</h3>
                <button class="modal-close" onclick="closeModal('profileModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="profile-picture-section" style="text-align: center; margin-bottom: 20px;">
                    <img id="modalProfilePicture" style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 2px solid #ccc;" alt="Profile Picture">
                </div>
                <div class="form-container">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-input" id="modalName" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" id="modalEmail" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <input type="text" class="form-input" id="modalGender" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <input type="text" class="form-input" id="modalDepartment" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Course Program</label>
                            <input type="text" class="form-input" id="modalCourse" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Graduation Year</label>
                            <input type="text" class="form-input" id="modalGradYear" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" class="form-input" id="modalMobile" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <textarea class="form-input" id="modalAddress" readonly rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Birth Date</label>
                            <input type="text" class="form-input" id="modalBirthDate" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Birth Place</label>
                            <input type="text" class="form-input" id="modalBirthPlace" readonly>
                        </div>
                    </div>
                    
                    <!-- Student ID Section (for registrations) -->
                    <div id="studentIdSection" style="text-align: center; margin: 20px 0; display: none;">
                        <label style="display: block; font-weight: bold; margin-bottom: 8px;">Student ID</label>
                        <img id="modalStudentId" style="max-width: 300px; height: auto; cursor: pointer; border: 2px solid #444; border-radius: 8px;" 
                             onclick="expandImage(this)" alt="Student ID">
                    </div>
                    
                    <div class="section-actions">
                        <button class="btn btn-success" id="approveBtn" style="display: none;">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn btn-outline">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden forms for approvals -->
    <form id="approveAlumniForm" style="display: none;">
        <input type="hidden" name="profile-id" id="save-profile-id">
        <input type="hidden" name="profile-first-name" id="save-profile-first-name">
        <input type="hidden" name="profile-middle-name" id="save-profile-middle-name">
        <input type="hidden" name="profile-last-name" id="save-profile-last-name">
        <input type="hidden" name="profile-gender" id="save-profile-gender">
        <input type="hidden" name="profile-nationality" id="save-profile-nationality">
        <input type="hidden" name="profile-civil-status" id="save-profile-civil-status">
        <input type="hidden" name="profile-mobile" id="save-profile-mobile">
        <input type="hidden" name="profile-address" id="save-profile-address">
        <input type="hidden" name="profile-department" id="save-profile-department">
        <input type="hidden" name="profile-course" id="save-profile-course">
        <input type="hidden" name="profile-grad-year" id="save-profile-grad-year">
        <input type="hidden" name="profile-semester" id="save-profile-semester">
        <input type="hidden" name="profile-student-number" id="save-profile-student-number">
        <input type="hidden" name="profile-email" id="save-profile-email">
        <input type="hidden" name="profile-password" id="save-profile-password">
        <input type="hidden" name="profile-birthdate" id="save-profile-birthdate">
        <input type="hidden" name="profile-birthplace" id="save-profile-birthplace">
        <input type="hidden" name="profile-picture" id="save-profile-picture">
        <input type="hidden" name="security-question-1" id="save-security-question-1">
        <input type="hidden" name="security-answer-1" id="save-security-answer-1">
        <input type="hidden" name="security-question-2" id="save-security-question-2">
        <input type="hidden" name="security-answer-2" id="save-security-answer-2">
    </form>

    <script>
        // Application State
        const AppState = {
            currentSection: 'dashboard',
            currentView: null,
            sidebarCollapsed: false,
            currentProfileData: null,
            data: {
                alumni: <?php echo json_encode($dataAlumni); ?>,
                alumniRegistrations: <?php echo json_encode($dataAlumniRegistration); ?>,
                forums: <?php echo json_encode($dataForumPost); ?>,
                forumRequests: <?php echo json_encode($dataForum); ?>,
                jobs: <?php echo json_encode($dataJobPost); ?>,
                jobRequests: <?php echo json_encode($dataJob); ?>,
                events: <?php echo json_encode($dataEvents); ?>,
                eventRequests: <?php echo json_encode($dataEvent); ?>,
                tracking: <?php echo json_encode($dataTrackingForm); ?>,
                trackingRequests: <?php echo json_encode($dataTracking); ?>
            }
        };

        // DOM Elements
        const elements = {
            sidebar: document.getElementById('sidebar'),
            mainContent: document.getElementById('mainContent'),
            toggleBtn: document.getElementById('toggleBtn'),
            pageTitle: document.getElementById('pageTitle'),
            contentArea: document.getElementById('contentArea'),
            currentDateTime: document.getElementById('currentDateTime'),
            sidebarBackdrop: document.getElementById('sidebarBackdrop')
        };

        // Initialize Application
        document.addEventListener('DOMContentLoaded', function() {
            initializeApp();
            setupRowClickHandlers();
        });

        function initializeApp() {
            setupEventListeners();
            updateDateTime();
            setInterval(updateDateTime, 1000);
            showSection('dashboard');
            handleResize();
            setupCapitalization();
            setupSearchHandlers();
        }

        // Setup row click handlers for profile viewing
        function setupRowClickHandlers() {
            // Alumni rows
            document.querySelectorAll('#alumni-list tr[data-id]').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const data = JSON.parse(this.getAttribute('data-profile'));
                    viewAlumniProfile(id, data);
                });
            });

            // Registration rows
            document.querySelectorAll('#alumni-registrations tr[data-id]').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const data = JSON.parse(this.getAttribute('data-profile'));
                    viewRegistrationProfile(id, data);
                });
            });

            // Forum rows
            document.querySelectorAll('.forum-table tr[forum-data-id]').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('forum-data-id');
                    const data = JSON.parse(this.getAttribute('forum-data-profile'));
                    viewForumProfile(id, data);
                });
            });

            // Job rows
            document.querySelectorAll('tr[job-data-id]').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('job-data-id');
                    const data = JSON.parse(this.getAttribute('job-data-profile'));
                    viewJobProfile(id, data);
                });
            });

            // Event rows
            document.querySelectorAll('tr[event-data-id]').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('event-data-id');
                    const data = JSON.parse(this.getAttribute('event-data-profile'));
                    viewEventProfile(id, data);
                });
            });

            // Tracking rows
            document.querySelectorAll('tr[tracking-data-id]').forEach(row => {
                row.addEventListener('click', function() {
                    const id = this.getAttribute('tracking-data-id');
                    const data = JSON.parse(this.getAttribute('tracking-data-profile'));
                    viewTrackingProfile(id, data);
                });
            });
        }

        // Profile viewing functions
        function viewAlumniProfile(id, data = null) {
            if (!data) {
                const row = document.querySelector(`#alumni-list tr[data-id="${id}"]`);
                data = JSON.parse(row.getAttribute('data-profile'));
            }
            
            populateProfileModal(data, false);
            showModal('profileModal');
        }

        function viewRegistrationProfile(id, data = null) {
            if (!data) {
                const row = document.querySelector(`#alumni-registrations tr[data-id="${id}"]`);
                data = JSON.parse(row.getAttribute('data-profile'));
            }
            
            populateProfileModal(data, true);
            showModal('profileModal');
        }

        function populateProfileModal(data, isRegistration = false) {
            AppState.currentProfileData = data;
            
            // Basic info
            document.getElementById('modalName').value = `${data.first_name} ${data.middle_name || ''} ${data.last_name}`.trim();
            document.getElementById('modalEmail').value = data.email || '';
            document.getElementById('modalGender').value = data.gender || '';
            document.getElementById('modalDepartment').value = data.college_department || '';
            document.getElementById('modalCourse').value = data.course_program || '';
            document.getElementById('modalGradYear').value = data.graduation_year || '';
            document.getElementById('modalMobile').value = data.mobile_number || '';
            document.getElementById('modalAddress').value = data.current_address || '';
            document.getElementById('modalBirthDate').value = data.birth_date || '';
            document.getElementById('modalBirthPlace').value = data.birth_place || '';

            // Profile picture
            const profilePicture = document.getElementById('modalProfilePicture');
            profilePicture.src = data.profile_picture || '../icon/NEUST.png';

            // Student ID section (only for registrations)
            const studentIdSection = document.getElementById('studentIdSection');
            const approveBtn = document.getElementById('approveBtn');
            
            if (isRegistration) {
                studentIdSection.style.display = 'block';
                approveBtn.style.display = 'inline-block';
                
                const studentIdImg = document.getElementById('modalStudentId');
                studentIdImg.src = data.id_picture || '../icon/NEUST.png';
                
                // Setup approval form
                setupApprovalForm(data);
            } else {
                studentIdSection.style.display = 'none';
                approveBtn.style.display = 'none';
            }
        }

        function setupApprovalForm(data) {
            // Populate hidden form fields
            document.getElementById('save-profile-id').value = data.id;
            document.getElementById('save-profile-first-name').value = data.first_name;
            document.getElementById('save-profile-middle-name').value = data.middle_name || '';
            document.getElementById('save-profile-last-name').value = data.last_name;
            document.getElementById('save-profile-gender').value = data.gender;
            document.getElementById('save-profile-nationality').value = data.nationality;
            document.getElementById('save-profile-civil-status').value = data.civil_status;
            document.getElementById('save-profile-mobile').value = data.mobile_number;
            document.getElementById('save-profile-address').value = data.current_address;
            document.getElementById('save-profile-department').value = data.college_department;
            document.getElementById('save-profile-course').value = data.course_program;
            document.getElementById('save-profile-grad-year').value = data.graduation_year;
            document.getElementById('save-profile-semester').value = data.semester;
            document.getElementById('save-profile-student-number').value = data.student_id;
            document.getElementById('save-profile-email').value = data.email;
            document.getElementById('save-profile-password').value = data.password;
            document.getElementById('save-profile-birthdate').value = data.birth_date;
            document.getElementById('save-profile-birthplace').value = data.birth_place;
            document.getElementById('save-profile-picture').value = data.profile_picture;
            document.getElementById('save-security-question-1').value = data.security_question1 || '';
            document.getElementById('save-security-answer-1').value = data.security_answer1 || '';
            document.getElementById('save-security-question-2').value = data.security_question2 || '';
            document.getElementById('save-security-answer-2').value = data.security_answer2 || '';

            // Setup approve button click handler
            const approveBtn = document.getElementById('approveBtn');
            approveBtn.onclick = function() {
                handleApproveAlumni();
            };
        }

        function handleApproveAlumni() {
            if (confirm('Are you sure you want to approve this alumni registration?')) {
                const form = document.getElementById('approveAlumniForm');
                const formData = new FormData(form);

                fetch('add_alumni.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    alert(result);
                    if (result.includes("successfully")) {
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("An error occurred while approving the alumni.");
                });
            }
        }

        // Expand image function
        function expandImage(img) {
            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.9);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 3000;
                cursor: pointer;
            `;
            
            const expandedImg = document.createElement('img');
            expandedImg.src = img.src;
            expandedImg.style.cssText = `
                max-width: 90%;
                max-height: 90%;
                object-fit: contain;
            `;
            
            modal.appendChild(expandedImg);
            document.body.appendChild(modal);
            
            modal.onclick = function() {
                document.body.removeChild(modal);
            };
        }

        // Event Listeners
        function setupEventListeners() {
            // Toggle sidebar
            elements.toggleBtn.addEventListener('click', toggleSidebar);

            // Backdrop click to close sidebar
            elements.sidebarBackdrop.addEventListener('click', closeSidebar);

            // Navigation links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const section = this.dataset.section;
                    
                    if (section === 'logout') {
                        handleLogout();
                        return;
                    }
                    
                    showSection(section);
                    updateActiveNav(this);
                    
                    if (window.innerWidth <= 1024) {
                        closeSidebar();
                    }
                });
            });

            // Close modal when clicking outside
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal')) {
                    closeModal(e.target.id);
                }
            });

            // Form submissions
            setupFormHandlers();

            // Responsive behavior
            window.addEventListener('resize', handleResize);
        }

        // Search functionality
        function setupSearchHandlers() {
            document.querySelectorAll('.search-input').forEach(input => {
                input.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    const tableClass = this.getAttribute('data-table');
                    const rows = document.querySelectorAll(`.${tableClass} tbody tr`);

                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(filter) ? '' : 'none';
                    });
                });
            });
        }

        // Capitalization setup
        function setupCapitalization() {
            document.querySelectorAll('.capitalize').forEach(input => {
                input.addEventListener('input', function() {
                    this.value = this.value.replace(/\b\w/g, c => c.toUpperCase());
                });
            });
        }

        // Sidebar Management (keeping existing functions)
        function toggleSidebar() {
            const isMobile = window.innerWidth <= 1024;
            
            if (isMobile) {
                const isOpen = elements.sidebar.classList.contains('mobile-show');
                
                if (isOpen) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            } else {
                AppState.sidebarCollapsed = !AppState.sidebarCollapsed;
                elements.sidebar.classList.toggle('collapsed');
                elements.mainContent.classList.toggle('expanded');

                const icon = elements.toggleBtn.querySelector('i');
                icon.className = AppState.sidebarCollapsed ? 'fas fa-bars' : 'fas fa-times';
            }
        }

        function openSidebar() {
            elements.sidebar.classList.remove('mobile-hidden');
            elements.sidebar.classList.add('mobile-show');
            elements.sidebarBackdrop.classList.add('show');
            
            const icon = elements.toggleBtn.querySelector('i');
            icon.className = 'fas fa-times';
        }

        function closeSidebar() {
            elements.sidebar.classList.remove('mobile-show');
            elements.sidebar.classList.add('mobile-hidden');
            elements.sidebarBackdrop.classList.remove('show');
            
            const icon = elements.toggleBtn.querySelector('i');
            icon.className = 'fas fa-bars';
        }

        // Section Navigation
        function showSection(sectionName) {
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.add('hidden');
            });

            const targetSection = document.getElementById(`${sectionName}-section`);
            if (targetSection) {
                targetSection.classList.remove('hidden');
                targetSection.classList.add('fade-in');
                
                elements.pageTitle.textContent = getSectionTitle(sectionName);
                AppState.currentSection = sectionName;

                // Show default views for sections
                if (sectionName === 'alumni') {
                    showAlumniView('list');
                } else if (sectionName === 'forum') {
                    showForumView('list');
                } else if (sectionName === 'jobs') {
                    showJobView('list');
                } else if (sectionName === 'events') {
                    showEventView('list');
                } else if (sectionName === 'tracking') {
                    showTrackingView('list');
                }
            }
        }

        function getSectionTitle(sectionName) {
            const titles = {
                'dashboard': 'Dashboard',
                'alumni': 'Alumni Management',
                'forum': 'Forum Management',
                'jobs': 'Job Listings',
                'events': 'Events',
                'tracking': 'Alumni Tracking',
                'settings': 'System Settings'
            };
            return titles[sectionName] || 'Dashboard';
        }

        function updateActiveNav(activeLink) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            activeLink.classList.add('active');
        }

        // View Management Functions
        function showAlumniView(viewType) {
            document.querySelectorAll('#alumni-section .view-content').forEach(view => {
                view.classList.add('hidden');
            });

            const targetView = document.getElementById(`alumni-${viewType}`);
            if (targetView) {
                targetView.classList.remove('hidden');
                targetView.classList.add('slide-up');
                AppState.currentView = viewType;
            }
        }

        function showForumView(viewType) {
            document.querySelectorAll('#forum-section .view-content').forEach(view => {
                view.classList.add('hidden');
            });

            const targetView = document.getElementById(`forum-${viewType}`);
            if (targetView) {
                targetView.classList.remove('hidden');
                AppState.currentView = viewType;
            }
        }

        function showJobView(viewType) {
            document.querySelectorAll('#jobs-section .view-content').forEach(view => {
                view.classList.add('hidden');
            });

            const targetView = document.getElementById(`job-${viewType}`);
            if (targetView) {
                targetView.classList.remove('hidden');
                AppState.currentView = viewType;
            }
        }

        function showEventView(viewType) {
            document.querySelectorAll('#events-section .view-content').forEach(view => {
                view.classList.add('hidden');
            });

            const targetView = document.getElementById(`event-${viewType}`);
            if (targetView) {
                targetView.classList.remove('hidden');
                AppState.currentView = viewType;
            }
        }

        function showTrackingView(viewType) {
            document.querySelectorAll('#tracking-section .view-content').forEach(view => {
                view.classList.add('hidden');
            });

            const targetView = document.getElementById(`tracking-${viewType}`);
            if (targetView) {
                targetView.classList.remove('hidden');
                AppState.currentView = viewType;
            }
        }

        // Modal Management
        function showModal(modalId, data = {}) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        }

        // Form Handlers
        function setupFormHandlers() {
            // Add Alumni Form
            const addAlumniForm = document.getElementById('addAlumniForm');
            if (addAlumniForm) {
                addAlumniForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    handleAddAlumni(new FormData(this));
                });
            }
        }

        function handleAddAlumni(formData) {
            const submitBtn = document.querySelector('#addAlumniForm button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<div class="spinner" style="width: 20px; height: 20px; margin-right: 10px;"></div> Adding...';
            submitBtn.disabled = true;

            fetch('add_alumni.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(result => {
                alert(result);
                if (result.includes("successfully")) {
                    document.getElementById('addAlumniForm').reset();
                    showAlumniView('list');
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("An error occurred while adding the alumni.");
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        }

        // Utility Functions
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            elements.currentDateTime.textContent = now.toLocaleDateString('en-US', options);
        }

        function handleResize() {
            const isMobile = window.innerWidth <= 1024;
            
            if (isMobile) {
                elements.sidebar.classList.remove('collapsed');
                elements.mainContent.classList.remove('expanded');
                
                if (!elements.sidebar.classList.contains('mobile-show')) {
                    elements.sidebar.classList.add('mobile-hidden');
                    elements.sidebarBackdrop.classList.remove('show');
                }
                
                if (!elements.sidebar.classList.contains('mobile-show')) {
                    const icon = elements.toggleBtn.querySelector('i');
                    icon.className = 'fas fa-bars';
                }
            } else {
                elements.sidebar.classList.remove('mobile-hidden', 'mobile-show');
                elements.sidebarBackdrop.classList.remove('show');
                
                if (AppState.sidebarCollapsed) {
                    elements.sidebar.classList.add('collapsed');
                    elements.mainContent.classList.add('expanded');
                    const icon = elements.toggleBtn.querySelector('i');
                    icon.className = 'fas fa-bars';
                } else {
                    const icon = elements.toggleBtn.querySelector('i');
                    icon.className = 'fas fa-times';
                }
            }
        }

        function handleLogout() {
            const token = new URLSearchParams(window.location.search).get('token');
            
            if (!token) {
                alert('No active session found.');
                window.location.href = "../login/logme.php";
                return;
            }

            if (confirm('Are you sure you want to logout?')) {
                fetch(`../login/logout.php?token=${token}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        localStorage.removeItem('token');
                        localStorage.removeItem('adminSession');
                        sessionStorage.clear();
                        alert('Logout successful!');
                        window.location.href = "../login/logme.php";
                    } else {
                        alert('Logout failed: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Logout error:', error);
                    alert('An error occurred while logging out.');
                });
            }
        }

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas fa-${getNotificationIcon(type)}"></i>
                    <span>${message}</span>
                </div>
                <button class="notification-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${getNotificationColor(type)};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                z-index: 3000;
                display: flex;
                align-items: center;
                gap: 15px;
                max-width: 400px;
                animation: slideInRight 0.3s ease-out;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        function getNotificationIcon(type) {
            const icons = {
                success: 'check-circle',
                error: 'exclamation-circle',
                warning: 'exclamation-triangle',
                info: 'info-circle'
            };
            return icons[type] || 'info-circle';
        }

        function getNotificationColor(type) {
            const colors = {
                success: 'var(--success-color)',
                error: 'var(--error-color)',
                warning: 'var(--warning-color)',
                info: 'var(--primary-color)'
            };
            return colors[type] || 'var(--primary-color)';
        }
    </script>
</body>
</html>