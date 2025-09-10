<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Connect - Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .logo-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .logo-text h1 {
            color: #2d3748;
            font-size: 28px;
            font-weight: 700;
        }

        .logo-text p {
            color: #718096;
            font-size: 14px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-success {
            background: linear-gradient(45deg, #48bb78, #38a169);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(45deg, #f56565, #e53e3e);
            color: white;
        }

        .main-content {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 30px;
        }

        .sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            height: fit-content;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-item:hover, .nav-item.active {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            transform: translateX(5px);
        }

        .content-area {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #fff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .stat-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #718096;
            font-size: 14px;
            font-weight: 500;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .table th, .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody tr:hover {
            background: #f8f9ff;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: block;
            object-fit: cover;
            border: 4px solid #667eea;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2d3748;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-pending {
            background: #fef5e7;
            color: #d69e2e;
        }

        .badge-approved {
            background: #f0fff4;
            color: #38a169;
        }

        .badge-admin {
            background: #e6f3ff;
            color: #3182ce;
        }

        .feature-highlight {
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 16px;
        }

        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
        }

        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .logo-section {
                flex-direction: column;
                text-align: center;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            color: white;
            z-index: 1001;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: linear-gradient(45deg, #48bb78, #38a169);
        }

        .notification.error {
            background: linear-gradient(45deg, #f56565, #e53e3e);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo-section">
                <div class="logo">
                    <div class="logo-icon">AC</div>
                    <div class="logo-text">
                        <h1>Alumni Connect</h1>
                        <p>Connecting Generations, Building Futures</p>
                    </div>
                </div>
                <div class="user-info">
                    <div class="user-avatar" id="userAvatar">A</div>
                    <span id="userName">Admin User</span>
                    <button class="btn btn-secondary" onclick="logout()">Logout</button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="nav-item active" onclick="showSection('dashboard')">
                    <span>📊</span> Dashboard
                </div>
                <div class="nav-item" onclick="showSection('alumni')">
                    <span>🎓</span> Alumni
                </div>
                <div class="nav-item" onclick="showSection('forum')">
                    <span>💬</span> Forum
                </div>
                <div class="nav-item" onclick="showSection('jobs')">
                    <span>💼</span> Job Board
                </div>
                <div class="nav-item" onclick="showSection('events')">
                    <span>📅</span> Events
                </div>
                <div class="nav-item" onclick="showSection('tracking')">
                    <span>📈</span> Career Tracking
                </div>
                <div class="nav-item" onclick="showSection('settings')">
                    <span>⚙️</span> Settings
                </div>
            </div>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Dashboard Section -->
                <div id="dashboard" class="section active">
                    <h2>Dashboard</h2>
                    <div class="feature-highlight">
                        <h3>🚀 Smart Alumni Network</h3>
                        <p>AI-powered matching • Real-time notifications • Career insights</p>
                    </div>
                    
                    <div class="dashboard-grid">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #667eea, #764ba2);">👥</div>
                            <div class="stat-number">1,247</div>
                            <div class="stat-label">Total Alumni</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #48bb78, #38a169);">✅</div>
                            <div class="stat-number">23</div>
                            <div class="stat-label">Pending Applications</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #ff6b6b, #feca57);">🎯</div>
                            <div class="stat-number">89</div>
                            <div class="stat-label">Active Jobs</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #9f7aea, #805ad5);">📅</div>
                            <div class="stat-number">12</div>
                            <div class="stat-label">Upcoming Events</div>
                        </div>
                    </div>

                    <h3>Recent Activities</h3>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>User</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>New Alumni Registration</td>
                                    <td>John Smith</td>
                                    <td>2 hours ago</td>
                                    <td><span class="badge badge-pending">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>Job Posting</td>
                                    <td>Tech Department</td>
                                    <td>4 hours ago</td>
                                    <td><span class="badge badge-approved">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>Event Creation</td>
                                    <td>Alumni Association</td>
                                    <td>1 day ago</td>
                                    <td><span class="badge badge-approved">Active</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Alumni Section -->
                <div id="alumni" class="section" style="display: none;">
                    <h2>Alumni Management</h2>
                    
                    <div class="search-box">
                        <input type="text" class="search-input" placeholder="Search alumni by name, department, or year...">
                        <span class="search-icon">🔍</span>
                    </div>

                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Year</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td onclick="viewProfile('John Smith', 'Software Engineer at TechCorp', 'Computer Science', '2020')">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(45deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">JS</div>
                                            John Smith
                                        </div>
                                    </td>
                                    <td>Computer Science</td>
                                    <td>2020</td>
                                    <td><span class="badge badge-pending">Pending</span></td>
                                    <td>
                                        <button class="btn btn-success" onclick="approveAlumni('John Smith')">✅ Approve</button>
                                        <button class="btn btn-danger" onclick="declineAlumni('John Smith')">❌ Decline</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td onclick="viewProfile('Sarah Johnson', 'Marketing Manager at StartupXYZ', 'Business Administration', '2019')">
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(45deg, #ff6b6b, #feca57); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">SJ</div>
                                            Sarah Johnson
                                        </div>
                                    </td>
                                    <td>Business Admin</td>
                                    <td>2019</td>
                                    <td><span class="badge badge-approved">Approved</span></td>
                                    <td>
                                        <button class="btn btn-secondary" onclick="viewProfile('Sarah Johnson', 'Marketing Manager at StartupXYZ', 'Business Administration', '2019')">👁️ View</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Forum Section -->
                <div id="forum" class="section" style="display: none;">
                    <h2>Discussion Forum</h2>
                    <div class="feature-highlight">
                        <h3>🤖 AI-Powered Forum</h3>
                        <p>Smart topic suggestions • Auto-moderation • Trending discussions</p>
                    </div>
                    
                    <button class="btn btn-primary" style="margin-bottom: 20px;">✨ Create New Discussion</button>
                    
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Topic</th>
                                    <th>Author</th>
                                    <th>Replies</th>
                                    <th>Last Activity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>Career Transition Tips</strong><br>
                                        <small>Discussing strategies for changing career paths...</small>
                                    </td>
                                    <td>Mike Chen</td>
                                    <td>23</td>
                                    <td>2 hours ago</td>
                                    <td>
                                        <button class="btn btn-secondary">💬 View</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong>Alumni Meetup 2024</strong><br>
                                        <small>Planning the annual alumni gathering...</small>
                                    </td>
                                    <td>Lisa Wong</td>
                                    <td>67</td>
                                    <td>5 hours ago</td>
                                    <td>
                                        <button class="btn btn-secondary">💬 View</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Jobs Section -->
                <div id="jobs" class="section" style="display: none;">
                    <h2>Job Board</h2>
                    <div class="feature-highlight">
                        <h3>🎯 Smart Job Matching</h3>
                        <p>AI-powered recommendations • Skill-based matching • Career progression insights</p>
                    </div>
                    
                    <button class="btn btn-primary" style="margin-bottom: 20px;">💼 Post New Job</button>
                    
                    <div class="dashboard-grid">
                        <div class="stat-card" style="cursor: pointer;" onclick="viewJob('Senior Software Engineer', 'TechCorp Inc.', '$120,000 - $150,000', 'Full-time', 'San Francisco, CA')">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #667eea, #764ba2);">💻</div>
                            <h4>Senior Software Engineer</h4>
                            <p><strong>TechCorp Inc.</strong></p>
                            <p>$120,000 - $150,000</p>
                            <span class="badge badge-approved">Active</span>
                        </div>
                        <div class="stat-card" style="cursor: pointer;" onclick="viewJob('Marketing Manager', 'StartupXYZ', '$80,000 - $100,000', 'Full-time', 'Remote')">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #48bb78, #38a169);">📈</div>
                            <h4>Marketing Manager</h4>
                            <p><strong>StartupXYZ</strong></p>
                            <p>$80,000 - $100,000</p>
                            <span class="badge badge-approved">Active</span>
                        </div>
                        <div class="stat-card" style="cursor: pointer;" onclick="viewJob('Data Analyst', 'DataCorp', '$70,000 - $90,000', 'Full-time', 'New York, NY')">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #ff6b6b, #feca57);">📊</div>
                            <h4>Data Analyst</h4>
                            <p><strong>DataCorp</strong></p>
                            <p>$70,000 - $90,000</p>
                            <span class="badge badge-pending">Pending</span>
                        </div>
                    </div>
                </div>

                <!-- Events Section -->
                <div id="events" class="section" style="display: none;">
                    <h2>Events & Networking</h2>
                    <div class="feature-highlight">
                        <h3>📅 Smart Event Management</h3>
                        <p>Auto-scheduling • Networking suggestions • Virtual attendance tracking</p>
                    </div>
                    
                    <button class="btn btn-primary" style="margin-bottom: 20px;">🎉 Create Event</button>
                    
                    <div class="dashboard-grid">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #9f7aea, #805ad5);">🎓</div>
                            <h4>Alumni Homecoming 2024</h4>
                            <p><strong>December 15, 2024</strong></p>
                            <p>Main Campus Auditorium</p>
                            <p>👥 245 attending</p>
                            <button class="btn btn-success">✅ Join Event</button>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #48bb78, #38a169);">💼</div>
                            <h4>Career Fair 2024</h4>
                            <p><strong>January 20, 2025</strong></p>
                            <p>Virtual Event</p>
                            <p>👥 189 registered</p>
                            <button class="btn btn-success">✅ Register</button>
                        </div>
                    </div>
                </div>

                <!-- Tracking Section -->
                <div id="tracking" class="section" style="display: none;">
                    <h2>Career Tracking & Analytics</h2>
                    <div class="feature-highlight">
                        <h3>📈 Advanced Analytics</h3>
                        <p>Career progression insights • Salary trends • Success metrics</p>
                    </div>
                    
                    <button class="btn btn-primary" style="margin-bottom: 20px;">📊 Export Report</button>
                    
                    <div class="dashboard-grid">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #48bb78, #38a169);">📈</div>
                            <div class="stat-number">94%</div>
                            <div class="stat-label">Employment Rate</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #667eea, #764ba2);">💰</div>
                            <div class="stat-number">$85K</div>
                            <div class="stat-label">Average Starting Salary</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(45deg, #ff6b6b, #feca57);">⏱️</div>
                            <div class="stat-number">3.2</div>
                            <div class="stat-label">Months to Employment</div>
                        </div>
                    </div>

                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Alumni</th>
                                    <th>Current Position</th>
                                    <th>Company</th>
                                    <th>Salary Range</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>John Smith</td>
                                    <td>Senior Developer</td>
                                    <td>TechCorp</td>
                                    <td>$120K - $140K</td>
                                    <td>Last week</td>
                                </tr>
                                <tr>
                                    <td>Sarah Johnson</td>
                                    <td>Marketing Manager</td>
                                    <td>StartupXYZ</td>
                                    <td>$85K - $95K</td>
                                    <td>2 weeks ago</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Settings Section -->
                <div id="settings" class="section" style="display: none;">
                    <h2>Settings</h2>
                    
                    <div style="max-width: 500px;">
                        <div class="form-group">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" class="form-input" accept="image/*">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-input" value="Admin User">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" value="admin@alumni.edu">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-input" value="System Administrator" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Security Question 1</label>
                            <input type="text" class="form-input" placeholder="What was your first pet's name?">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Security Question 2</label>
                            <input type="text" class="form-input" placeholder="What city were you born in?">
                        </div>
                        
                        <button class="btn btn-primary">💾 Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div id="profileModal" class="modal">
        <div class="modal-content">
            <h3>Alumni Profile</h3>
            <div id="modalContent">
                <!-- Profile content will be inserted here -->
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Job Modal -->
    <div id="jobModal" class="modal">
        <div class="modal-content">
            <h3>Job Details</h3>
            <div id="jobModalContent">
                <!-- Job content will be inserted here -->
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn btn-secondary" onclick="closeJobModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="notification">
        <span id="notificationText"></span>
    </div>

    <script>
        // User session management
        let currentUser = {
            name: 'Admin User',
            role: 'admin',
            avatar: 'A',
            sessionStart: new Date(),
            sessionDuration: 24 * 60 * 60 * 1000 // 24 hours in milliseconds
        };

        // Sample data
        let alumniData = [
            { id: 1, name: 'John Smith', department: 'Computer Science', year: '2020', status: 'pending', position: 'Software Engineer at TechCorp', email: 'john.smith@email.com', phone: '+1-555-0101' },
            { id: 2, name: 'Sarah Johnson', department: 'Business Administration', year: '2019', status: 'approved', position: 'Marketing Manager at StartupXYZ', email: 'sarah.johnson@email.com', phone: '+1-555-0102' },
            { id: 3, name: 'Mike Chen', department: 'Engineering', year: '2021', status: 'approved', position: 'Project Manager at BuildCorp', email: 'mike.chen@email.com', phone: '+1-555-0103' },
            { id: 4, name: 'Lisa Wong', department: 'Education', year: '2018', status: 'approved', position: 'High School Principal', email: 'lisa.wong@email.com', phone: '+1-555-0104' }
        ];

        let jobsData = [
            { id: 1, title: 'Senior Software Engineer', company: 'TechCorp Inc.', salary: '$120,000 - $150,000', type: 'Full-time', location: 'San Francisco, CA', description: 'Looking for experienced software engineer...' },
            { id: 2, title: 'Marketing Manager', company: 'StartupXYZ', salary: '$80,000 - $100,000', type: 'Full-time', location: 'Remote', description: 'Join our growing marketing team...' },
            { id: 3, title: 'Data Analyst', company: 'DataCorp', salary: '$70,000 - $90,000', type: 'Full-time', location: 'New York, NY', description: 'Analyze complex datasets...' }
        ];

        // Initialize the system
        function initSystem() {
            checkSession();
            updateUserInfo();
            showSection('dashboard');
        }

        // Session management
        function checkSession() {
            const now = new Date();
            const sessionAge = now - currentUser.sessionStart;
            
            if (sessionAge > currentUser.sessionDuration) {
                showNotification('Session expired. Please log in again.', 'error');
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
                return false;
            }
            
            // Auto-refresh session every hour
            setTimeout(checkSession, 60 * 60 * 1000);
            return true;
        }

        function updateUserInfo() {
            document.getElementById('userName').textContent = currentUser.name;
            document.getElementById('userAvatar').textContent = currentUser.avatar;
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                showNotification('Logged out successfully!', 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        }

        // Navigation
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Remove active class from nav items
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionName).style.display = 'block';
            
            // Add active class to clicked nav item
            event.currentTarget.classList.add('active');
            
            // Update page title
            document.title = `Alumni Connect - ${sectionName.charAt(0).toUpperCase() + sectionName.slice(1)}`;
        }

        // Alumni management functions
        function viewProfile(name, position, department, year) {
            const alumni = alumniData.find(a => a.name === name);
            if (!alumni) return;
            
            const modalContent = document.getElementById('modalContent');
            modalContent.innerHTML = `
                <div style="text-align: center;">
                    <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(45deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 24px; margin: 0 auto 20px;">${name.split(' ').map(n => n[0]).join('')}</div>
                </div>
                <div class="form-group">
                    <strong>Name:</strong> ${name}
                </div>
                <div class="form-group">
                    <strong>Department:</strong> ${department}
                </div>
                <div class="form-group">
                    <strong>Graduation Year:</strong> ${year}
                </div>
                <div class="form-group">
                    <strong>Current Position:</strong> ${position}
                </div>
                <div class="form-group">
                    <strong>Email:</strong> ${alumni.email}
                </div>
                <div class="form-group">
                    <strong>Phone:</strong> ${alumni.phone}
                </div>
                <div class="form-group">
                    <strong>Status:</strong> <span class="badge ${alumni.status === 'approved' ? 'badge-approved' : 'badge-pending'}">${alumni.status.charAt(0).toUpperCase() + alumni.status.slice(1)}</span>
                </div>
                ${alumni.status === 'pending' ? `
                <div style="margin-top: 20px; text-align: center;">
                    <button class="btn btn-success" onclick="approveAlumni('${name}'); closeModal();">✅ Approve</button>
                    <button class="btn btn-danger" onclick="declineAlumni('${name}'); closeModal();">❌ Decline</button>
                </div>
                ` : ''}
            `;
            
            document.getElementById('profileModal').style.display = 'block';
        }

        function approveAlumni(name) {
            const alumni = alumniData.find(a => a.name === name);
            if (alumni) {
                alumni.status = 'approved';
                showNotification(`${name} has been approved!`, 'success');
                updateAlumniTable();
            }
        }

        function declineAlumni(name) {
            if (confirm(`Are you sure you want to decline ${name}'s application?`)) {
                const index = alumniData.findIndex(a => a.name === name);
                if (index > -1) {
                    alumniData.splice(index, 1);
                    showNotification(`${name}'s application has been declined.`, 'error');
                    updateAlumniTable();
                }
            }
        }

        function updateAlumniTable() {
            // This would typically update the table in the DOM
            // For demo purposes, we'll just refresh the page section
            const currentSection = document.querySelector('.section[style*="block"]').id;
            if (currentSection === 'alumni') {
                // Refresh alumni section data here
            }
        }

        // Job management functions
        function viewJob(title, company, salary, type, location) {
            const job = jobsData.find(j => j.title === title && j.company === company);
            if (!job) return;
            
            const jobModalContent = document.getElementById('jobModalContent');
            jobModalContent.innerHTML = `
                <div class="form-group">
                    <h4>${title}</h4>
                    <p style="color: #667eea; font-weight: 600;">${company}</p>
                </div>
                <div class="form-group">
                    <strong>Salary:</strong> ${salary}
                </div>
                <div class="form-group">
                    <strong>Type:</strong> ${type}
                </div>
                <div class="form-group">
                    <strong>Location:</strong> ${location}
                </div>
                <div class="form-group">
                    <strong>Description:</strong><br>
                    ${job.description}
                </div>
                <div style="margin-top: 20px; text-align: center;">
                    <button class="btn btn-success">📧 Contact Employer</button>
                    <button class="btn btn-primary">💾 Save Job</button>
                </div>
            `;
            
            document.getElementById('jobModal').style.display = 'block';
        }

        // Modal functions
        function closeModal() {
            document.getElementById('profileModal').style.display = 'none';
        }

        function closeJobModal() {
            document.getElementById('jobModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const profileModal = document.getElementById('profileModal');
            const jobModal = document.getElementById('jobModal');
            
            if (event.target === profileModal) {
                closeModal();
            }
            if (event.target === jobModal) {
                closeJobModal();
            }
        }

        // Notification system
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Search functionality
        function setupSearch() {
            const searchInputs = document.querySelectorAll('.search-input');
            searchInputs.forEach(input => {
                input.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    // Implement search logic here
                    console.log('Searching for:', searchTerm);
                });
            });
        }

        // Real-time features simulation
        function simulateRealTimeUpdates() {
            // Simulate new notifications every 30 seconds
            setInterval(() => {
                const notifications = [
                    'New alumni application received',
                    'Job posting approved',
                    'Event reminder: Career Fair tomorrow',
                    'New forum discussion started'
                ];
                const randomNotification = notifications[Math.floor(Math.random() * notifications.length)];
                showNotification(randomNotification, 'success');
            }, 30000);
        }

        // Smart features simulation
        function initSmartFeatures() {
            // AI-powered suggestions
            console.log('🤖 AI Features Initialized:');
            console.log('- Smart alumni matching');
            console.log('- Automated job recommendations');
            console.log('- Predictive career insights');
            console.log('- Intelligent event scheduling');
        }

        // Export functionality
        function exportData(type) {
            let data;
            let filename;
            
            switch(type) {
                case 'alumni':
                    data = alumniData;
                    filename = 'alumni_data.csv';
                    break;
                case 'jobs':
                    data = jobsData;
                    filename = 'jobs_data.csv';
                    break;
                case 'tracking':
                    data = [
                        { name: 'John Smith', position: 'Senior Developer', company: 'TechCorp', salary: '$120K-$140K' },
                        { name: 'Sarah Johnson', position: 'Marketing Manager', company: 'StartupXYZ', salary: '$85K-$95K' }
                    ];
                    filename = 'career_tracking.csv';
                    break;
                default:
                    return;
            }
            
            // Convert to CSV format
            const csv = convertToCSV(data);
            downloadCSV(csv, filename);
            showNotification(`${filename} exported successfully!`, 'success');
        }

        function convertToCSV(data) {
            if (!data.length) return '';
            
            const headers = Object.keys(data[0]);
            const csvRows = [
                headers.join(','),
                ...data.map(row => 
                    headers.map(header => 
                        JSON.stringify(row[header] || '')
                    ).join(',')
                )
            ];
            
            return csvRows.join('\n');
        }

        function downloadCSV(csv, filename) {
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', filename);
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        // Theme switching
        function toggleTheme() {
            const body = document.body;
            const isDark = body.classList.contains('dark-theme');
            
            if (isDark) {
                body.classList.remove('dark-theme');
                localStorage.setItem('theme', 'light');
            } else {
                body.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
            }
        }

        // Initialize the system when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initSystem();
            setupSearch();
            simulateRealTimeUpdates();
            initSmartFeatures();
            
            // Load saved theme
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-theme');
            }
            
            // Welcome message
            setTimeout(() => {
                showNotification('Welcome to Alumni Connect! 🎓', 'success');
            }, 1000);
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case '1':
                        e.preventDefault();
                        showSection('dashboard');
                        break;
                    case '2':
                        e.preventDefault();
                        showSection('alumni');
                        break;
                    case '3':
                        e.preventDefault();
                        showSection('forum');
                        break;
                    case '4':
                        e.preventDefault();
                        showSection('jobs');
                        break;
                    case '5':
                        e.preventDefault();
                        showSection('events');
                        break;
                }
            }
        });
    </script>