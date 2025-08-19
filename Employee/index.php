<?php
include('../inc/topbar.php');
if (empty($_SESSION['login_email'])) {
    header("Location: ../Account/login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard | <?php echo $sitename; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/employee_akpoly/image/sail_logo.png">
    
    <!-- CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #153a73; /* Dark navy blue for primary */
            --secondary-color: #0b2c5a; /* Darker shade for text and accents */
            --accent-color: #d9534f; /* Red buttons */
            --light-gray: #f8f9fa; /* Light background sections */
            --dark-gray: #7f8c8d; /* Neutral text */
            --success-color: #28a745; /* Green for approved */
            --warning-color: #fd7e14; /* Orange for pending */
            --danger-color: #dc3545; /* Red for declined */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--secondary-color);
            background-color: #f5f7fa;
        }
        
        /* Dashboard Header */
        .dashboard-header {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .welcome-message {
            font-size: 1.5rem;
            font-weight: 300;
        }
        
        /* Stats Cards */
        .stats-card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 20px;
            border: none;
            overflow: hidden;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card .card-body {
            padding: 20px;
            text-align: center;
        }
        
        .stats-card .card-title {
            font-size: 1rem; /* Increased from 0.9rem */
            color: var(--dark-gray);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stats-card .card-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin: 10px 0;
        }
        
        .stats-card .card-icon {
            font-size: 2.5rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        
        /* Status Indicator */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem; /* Increased from 0.85rem */
            font-weight: 600;
        }
        
        .status-pending {
            background-color: rgba(253, 126, 20, 0.1);
            color: var(--warning-color);
        }
        
        .status-approved {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }
        
        .status-declined {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }
        
        /* Dashboard Tiles */
        .dashboard-tiles {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .tile {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 20px;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .tile:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .tile-header {
            font-size: 1.3rem; /* Increased from 1.1rem */
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .tile-header i {
            margin-right: 10px;
            font-size: 1.3rem; /* Increased from 1.2rem */
        }
        
        /* Alert List */
        .alert-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 10px;
            flex-grow: 1;
        }
        
        .alert-item {
            padding: 12px 0;
            border-bottom: 1px dashed #eee;
            display: flex;
            align-items: flex-start;
        }
        
        .alert-item:last-child {
            border-bottom: none;
        }
        
        .alert-icon {
            margin-right: 12px;
            font-size: 1.2rem; /* Increased from 1.1rem */
            color: var(--accent-color);
        }
        
        .alert-content a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            display: block;
            margin-bottom: 5px;
            transition: color 0.2s;
            font-size: 1.1rem; /* Added */
        }
        
        .alert-content a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }
        
        .alert-meta {
            font-size: 0.9rem; /* Increased from 0.8rem */
            color: var(--dark-gray);
        }
        
        /* Calendar Tile */
        .calendar-tile {
            grid-row: span 1; /* Changed from span 2 */
        }
        
        .calendar-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .calendar-controls button {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--dark-gray);
            padding: 0 10px;
        }
        
        .calendar-controls button:hover {
            color: var(--primary-color);
        }
        
        .calendar-month {
            font-weight: 600;
            color: var(--secondary-color);
            font-size: 1.1rem; /* Added */
        }
        
        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem; /* Increased from 0.8rem */
            color: var(--dark-gray);
            margin-bottom: 10px;
        }
        
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            min-height: 150px; /* Reduced height */
        }
        
        .calendar-day {
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .calendar-day:hover {
            background-color: rgba(16, 165, 147, 0.1);
        }
        
        .current-day {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Message Tile */
        .message-list {
            height: 250px;
            overflow-y: auto;
            padding: 10px;
            background-color: #f5f7fa;
            border-radius: 8px;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .message-item {
            margin-bottom: 10px;
            display: flex;
        }
        
        .own-message {
            justify-content: flex-end;
        }
        
        .other-message {
            justify-content: flex-start;
        }
        
        .message-bubble {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            font-size: 0.95rem; /* Increased from 0.9rem */
            line-height: 1.4;
        }
        
        .own-message .message-bubble {
            background-color: #dcf8c6;
            border-bottom-right-radius: 5px;
        }
        
        .other-message .message-bubble {
            background-color: white;
            border-bottom-left-radius: 5px;
            box-shadow: 0 1px 1px rgba(0,0,0,0.1);
        }
        
        .message-time {
            font-size: 0.8rem; /* Increased from 0.7rem */
            color: var(--dark-gray);
            margin-top: 3px;
            text-align: right;
        }
        
        .message-input-area {
            display: flex;
        }
        
        .message-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
            font-size: 0.95rem; /* Increased from 0.9rem */
        }
        
        .send-button {
            margin-left: 10px;
            padding: 0 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .send-button:hover {
            background-color: #0d8a7a;
        }
        
        /* Birthday Tile */
        .birthday-card {
            text-align: center;
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .birthday-card img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 10px;
            border: 3px solid white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        
        .birthday-name {
            font-weight: 600;
            color: var(--secondary-color);
            font-size: 1.1rem; /* Added */
        }
        
        .birthday-designation {
            font-size: 0.9rem; /* Increased from 0.8rem */
            color: var(--dark-gray);
        }
        
        .wish-button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 15px; /* Increased padding */
            margin-top: 15px;
            cursor: pointer;
            font-size: 0.9rem; /* Increased from 0.8rem */
            transition: background-color 0.2s;
            align-self: center;
        }
        
        .wish-button:hover {
            background-color: #0d8a7a;
        }
        
        /* Thought of the Day Tile */
        .thought-tile {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .thought-content {
            padding: 15px;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .thought-content blockquote {
            font-style: italic;
            color: var(--secondary-color);
            font-size: 1.1rem; /* Increased */
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .thought-content .thought-author {
            color: var(--dark-gray);
            margin-top: 10px;
            font-size: 0.95rem; /* Increased */
            font-weight: 600;
        }
        
        /* Demo Notice */
        .demo-notice {
            text-align: center;
            padding: 20px;
            background-color: #f1f5f9;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px dashed #b3c7e0;
        }
        
        .demo-notice p {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .demo-notice .demo-description {
            font-size: 1.1rem;
            color: var(--secondary-color);
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .dashboard-tiles {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-tiles {
                grid-template-columns: 1fr;
            }
            
            .welcome-message {
                font-size: 1.2rem;
            }
            
            .tile-header {
                font-size: 1.2rem;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animated-tile {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        /* Delay animations for staggered effect */
        .tile:nth-child(1) { animation-delay: 0.1s; }
        .tile:nth-child(2) { animation-delay: 0.2s; }
        .tile:nth-child(3) { animation-delay: 0.3s; }
        .tile:nth-child(4) { animation-delay: 0.4s; }
        .tile:nth-child(5) { animation-delay: 0.5s; }
        .tile:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>

<body>
    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar-default navbar-static-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav metismenu" id="side-menu">
                    <li class="nav-header">
                        <div class="dropdown profile-element">
                            <span>
                                <img src="../<?php echo $photo; ?>" alt="Profile" width="142" height="153" class="img-circle" />
                            </span>
                            <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                <span class="clear">
                                    <span class="text-muted text-xs block">
                                        <?php echo $email; ?> <b class="caret"></b>
                                    </span>
                                </span>
                            </a>
                            <ul class="dropdown-menu animated fadeInRight m-t-xs">
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                        <?php include('sidebar.php'); ?>
                    </li>
                </ul>
            </div>
        </nav>

        <div id="page-wrapper" class="gray-bg">
            <!-- Top Navigation -->
            <div class="row border-bottom">
                <nav class="navbar navbar-static-top white-bg" role="navigation" style="margin-bottom: 0">
                    <div class="navbar-header">
                        <a class="navbar-minimalize minimalize-styl-2 btn btn-primary" href="#">
                            <i class="fa fa-bars"></i>
                        </a>
                    </div>
                    <ul class="nav navbar-top-links navbar-right">
                        <li>
                            <span class="m-r-sm text-muted welcome-message">
                                Welcome to <?php echo $sitename; ?>
                            </span>
                        </li>
                        <li>
                            <a href="logout.php">
                                <i class="fa fa-sign-out"></i> Log out
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="container-fluid">
                    <div class="row">
                       <div class="col-lg-12">
    <h2>Steel Authority of India limited ,Ranchi <span style="color: var(--accent-color);"></span></h2>
    <p>Welcome back, <?php echo $employee_name ?? 'Employee'; ?>!</p>
    <p style="font-style: italic; color: var(--dark-gray);">
        "Together we drive progress — every task, every day, every success counts!"
    </p>
</div>

                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="wrapper wrapper-content animated fadeIn">
                <div class="container-fluid">
                    <!-- Stats Row -->
                    <div class="row">
                        <!-- Employee ID -->
                        <div class="col-lg-3 col-md-6">
                            <div class="stats-card">
                                <div class="card-body">
                                    <i class="fa fa-id-card card-icon"></i>
                                    <h5 class="card-title">Employee ID</h5>
                                    <div class="card-value"><?php echo $employeeID; ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Basic Salary -->
                        <div class="col-lg-3 col-md-6">
                            <div class="stats-card">
                                <div class="card-body">
                                    <i class="fa fa-money card-icon"></i>
                                    <h5 class="card-title">Basic Salary</h5>
                                    <div class="card-value">N<?php echo number_format((float)$basic_salary, 2); ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gross Pay -->
                        <div class="col-lg-3 col-md-6">
                            <div class="stats-card">
                                <div class="card-body">
                                    <i class="fa fa-line-chart card-icon"></i>
                                    <h5 class="card-title">Gross Pay</h5>
                                    <div class="card-value">N<?php echo number_format((float)$gross_pay, 2); ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Leave Status -->
                        <div class="col-lg-3 col-md-6">
                            <div class="stats-card">
                                <div class="card-body">
                                    <i class="fa fa-calendar-check-o card-icon"></i>
                                    <h5 class="card-title">Leave Status</h5>
                                    <?php 
                                    // Fetch latest leave status
                                    $stmt = $dbh->prepare("SELECT status FROM tblleave WHERE email = ? ORDER BY leaveID DESC LIMIT 1");
                                    $stmt->execute([$_SESSION['login_email']]);
                                    $leave = $stmt->fetch();
                                    $leave_status = $leave ? $leave['status'] : "Not Available";
                                    
                                    $status_class = '';
                                    if ($leave_status == "Approved") {
                                        $status_class = 'status-approved';
                                    } elseif ($leave_status == "Pending") {
                                        $status_class = 'status-pending';
                                    } elseif ($leave_status == "Declined") {
                                        $status_class = 'status-declined';
                                    }
                                    ?>
                                    <div class="status-indicator <?php echo $status_class; ?>">
                                        <i class="fa fa-<?php 
                                            echo $leave_status == "Approved" ? 'check-circle' : 
                                                 ($leave_status == "Pending" ? 'clock-o' : 
                                                 ($leave_status == "Declined" ? 'times-circle' : 'question-circle')); 
                                        ?>"></i>
                                        <span><?php echo $leave_status; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Demo Notice -->
                    <div class="demo-notice">
                        <p>Demo Preview</p>
                        <div class="demo-description">Full Functionality Coming Soon</div>
                    </div>
                    
                    <!-- Dashboard Tiles -->
                    <div class="dashboard-tiles">
                        <!-- Alerts & Reports Tile -->
                        <div class="tile animated-tile">
                            <div class="tile-header" style="color: #d9534f; font-size: 1.4rem; font-weight: 700; text-align: center;">
    </i> ALERTS & REPORTS
</div>

                            <div class="alert-list">
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-bell"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">Quarterly Financial Report 2023 Published</a>
                                        <div class="alert-meta">Finance Dept | 2023-10-15</div>
                                    </div>
                                </div>
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-exclamation-triangle"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">Safety Audit Findings - Immediate Action Required</a>
                                        <div class="alert-meta">Safety Committee | 2023-10-12</div>
                                    </div>
                                </div>
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-file-text"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">New HR Policy Document Released</a>
                                        <div class="alert-meta">HR Department | 2023-10-10</div>
                                    </div>
                                </div>
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-wrench"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">IT Maintenance Scheduled for Oct 20</a>
                                        <div class="alert-meta">IT Support | 2023-10-05</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Notices & Circulars Tile -->
                        <div class="tile animated-tile">
                            <div class="tile-header" style="color: #d8a816ff; font-size: 1.4rem; font-weight: 700; text-align: center;">
    </i> ALERTS & REPORTS
</div>

                            <div class="alert-list">
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-calendar"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">Diwali Celebration Schedule</a>
                                        <div class="alert-meta">Admin Dept | 2023-10-14</div>
                                    </div>
                                </div>
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-car"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">Revised Parking Rules Effective Nov 1</a>
                                        <div class="alert-meta">Facility Management | 2023-10-11</div>
                                    </div>
                                </div>
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-heartbeat"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">Annual Health Checkup Camp Announcement</a>
                                        <div class="alert-meta">Medical Wing | 2023-10-08</div>
                                    </div>
                                </div>
                                <div class="alert-item">
                                    <div class="alert-icon"><i class="fa fa-trophy"></i></div>
                                    <div class="alert-content">
                                        <a href="#" target="_blank">Submission Deadline for Innovation Awards</a>
                                        <div class="alert-meta">R&D Department | 2023-10-03</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Calendar Tile -->
                        <div class="tile calendar-tile animated-tile">
                            <div class="tile-header" style="color: #28a745; font-size: 1.4rem; font-weight: 700; text-align: center;">
    <i class="fa fa-calendar"></i> CALENDAR
</div>

                            <div class="calendar-controls">
                                <button onclick="goToPrevMonth()"><i class="fa fa-chevron-left"></i></button>
                                <span class="calendar-month" id="tile-month-year">October 2023</span>
                                <button onclick="goToNextMonth()"><i class="fa fa-chevron-right"></i></button>
                            </div>
                            <div class="calendar-weekdays">
                                <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div>
                                <div>Thu</div><div>Fri</div><div>Sat</div>
                            </div>
                            <div class="calendar-days" id="tile-calendar-days">
                                <!-- Calendar days will be populated by JavaScript -->
                            </div>
                        </div>
                        
                        <!-- Group Messages Tile -->
                        <div class="tile animated-tile">
                          <div class="tile-header" style="color: #6f42c1; font-size: 1.4rem; font-weight: 700; text-align: center;">
    <i class="fa fa-comments"></i> GROUP MESSAGES
</div>

                            <div class="message-list">
                                <div class="message-item own-message">
                                    <div class="message-bubble">
                                        <div class="message-text">Has everyone submitted their monthly reports?</div>
                                        <div class="message-time">10:30 AM</div>
                                    </div>
                                </div>
                                <div class="message-item other-message">
                                    <div class="message-bubble">
                                        <div class="message-sender">Sharma Ji</div>
                                        <div class="message-text">Yes, I submitted mine yesterday</div>
                                        <div class="message-time">10:32 AM</div>
                                    </div>
                                </div>
                                <div class="message-item other-message">
                                    <div class="message-bubble">
                                        <div class="message-sender">Amit Sharma</div>
                                        <div class="message-text">Working on it, will submit by EOD</div>
                                        <div class="message-time">10:35 AM</div>
                                    </div>
                                </div>
                            </div>
                            <div class="message-input-area">
                                <input type="text" class="message-input" placeholder="Type a message...">
                                <button class="send-button">Send</button>
                            </div>
                        </div>
                        
                        <!-- Birthday Tile -->
                        <div class="tile animated-tile">
                           <div class="tile-header" style="color: #e83e8c; font-size: 1.4rem; font-weight: 700; text-align: center;">
    <i class="fa fa-birthday-cake"></i> BIRTHDAYS TODAY
</div>

                            <div class="birthday-card">
                                <img src="default-user.png" alt="Birthday Person">
                                <div class="birthday-name">RAJESH KUMAR</div>
                                <div class="birthday-designation">SENIOR ENGINEER</div>
                                <div style="color: var(--primary-color); margin: 5px 0;">CET WISHES YOU A HAPPY BIRTHDAY!</div>
                                <button class="wish-button">Send Wishes</button>
                            </div>
                        </div>
                        
                        <!-- Thought of the Day Tile -->
                        <div class="tile animated-tile thought-tile">
                           <div class="tile-header" style="color: #17a2b8; font-size: 1.4rem; font-weight: 700; text-align: center;">
    <i class="fa fa-lightbulb-o"></i> THOUGHT OF THE DAY
</div>

                            <div class="thought-content">
                                <blockquote>
                                    "Success is not final, failure is not fatal: It is the courage to continue that counts."
                                </blockquote>
                                <div class="thought-author">- Winston Churchill</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer">
                <div>
                    <?php include('../inc/footer.php'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="js/jquery-2.1.1.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
    <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="js/inspinia.js"></script>
    <script src="js/plugins/pace/pace.min.js"></script>
    
    <script>
        // Calendar functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tile calendar
            const tileMonthYear = document.getElementById('tile-month-year');
            const tileDays = document.getElementById('tile-calendar-days');
            
            let currentDate = new Date();
            
            function updateTileCalendar() {
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();
                
                // Set month and year header
                tileMonthYear.textContent = new Intl.DateTimeFormat('en-US', { 
                    month: 'long', 
                    year: 'numeric' 
                }).format(currentDate);
                
                // Get first day of month and total days in month
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                
                // Get days from previous month
                const prevMonthDays = new Date(year, month, 0).getDate();
                
                // Clear current days
                tileDays.innerHTML = '';
                
                // Add days from previous month
                for (let i = firstDay - 1; i >= 0; i--) {
                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = prevMonthDays - i;
                    dayElement.style.color = '#ccc';
                    tileDays.appendChild(dayElement);
                }
                
                // Add days from current month
                const today = new Date();
                for (let i = 1; i <= daysInMonth; i++) {
                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = i;
                    
                    // Highlight current day
                    if (i === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                        dayElement.classList.add('current-day');
                    }
                    
                    tileDays.appendChild(dayElement);
                }
                
                // Calculate total cells so far
                const totalCells = firstDay + daysInMonth;
                const remainingCells = totalCells <= 35 ? 35 - totalCells : 42 - totalCells;
                
                // Add days from next month
                for (let i = 1; i <= remainingCells; i++) {
                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    dayElement.textContent = i;
                    dayElement.style.color = '#ccc';
                    tileDays.appendChild(dayElement);
                }
            }
            
            // Navigation functions
            window.goToPrevMonth = function() {
                currentDate.setMonth(currentDate.getMonth() - 1);
                updateTileCalendar();
            };
            
            window.goToNextMonth = function() {
                currentDate.setMonth(currentDate.getMonth() + 1);
                updateTileCalendar();
            };
            
            // Initialize calendar
            updateTileCalendar();
            
            // Smooth scrolling for message list
            const messageList = document.querySelector('.message-list');
            if (messageList) {
                messageList.scrollTop = messageList.scrollHeight;
            }
            
            // Send message functionality
            const messageInput = document.querySelector('.message-input');
            const sendButton = document.querySelector('.send-button');
            
            if (sendButton && messageInput) {
                sendButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    const messageText = messageInput.value.trim();
                    
                    if (messageText) {
                        // Create new message element
                        const newMessage = document.createElement('div');
                        newMessage.className = 'message-item own-message';
                        newMessage.innerHTML = `
                            <div class="message-bubble">
                                <div class="message-text">${messageText}</div>
                                <div class="message-time">${new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                            </div>
                        `;
                        
                        // Add to message list
                        document.querySelector('.message-list').appendChild(newMessage);
                        
                        // Clear input
                        messageInput.value = '';
                        
                        // Scroll to bottom
                        messageList.scrollTop = messageList.scrollHeight;
                    }
                });
                
                // Allow sending with Enter key
                messageInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        sendButton.click();
                    }
                });
            }
        });
    </script>
</body>
</html>