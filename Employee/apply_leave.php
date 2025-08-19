<?php
include('../inc/topbar.php'); 
if(empty($_SESSION['login_email'])) {   
    header("Location: ../Account/login.php"); 
}

$email = $_SESSION['login_email']; // Get employee email from session

if(isset($_POST["btnapply"])) {
    $leaveID = date("Y").rand(100,509);  

    // Check if leave is still pending 
    $selectquery = "SELECT * FROM tblleave WHERE email = ? ORDER BY leaveID DESC LIMIT 1";
    $stmt = $dbh->prepare($selectquery);
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    
    if ($row && $row['status'] == 'Pending') {
        $_SESSION['error'] = 'Previous Leave Application is still pending';
    } else {
        $sql = 'INSERT INTO tblleave(email, leaveID, start_date, end_date, reason, status) 
                VALUES(:email, :leaveID, :start_date, :end_date, :reason, :status)';
        $statement = $dbh->prepare($sql);
        $statement->execute([
            ':email' => $email,
            ':leaveID' => $leaveID,
            ':start_date' => $_POST['txtstart_date'],
            ':end_date' => $_POST['txtend_date'],
            ':reason' => $_POST['cmdreason'],
            ':status' => 'Pending'
        ]);
        
        if ($statement) {
            $_SESSION['success'] = 'Leave ID: '.$leaveID. '. Leave Application Was successful but pending Approval.';
        } else {
            $_SESSION['error'] = 'Something went Wrong';
        }
    }
}

// Fetch all leaves for this employee
$leaves = $dbh->query("SELECT * FROM tblleave WHERE email = '$email' ORDER BY start_date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application | <?php echo $sitename; ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet">
    <!-- Morris -->
    <link href="css/plugins/morris/morris-0.4.3.min.css" rel="stylesheet">
    <!-- Gritter -->
    <link href="js/plugins/gritter/jquery.gritter.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="/employee_akpoly/image/sail_logo.png">
    <style>
        :root {
            --primary-color: #153a73;
            --secondary-color: #0b2c5a;
            --accent-color: #d9534f;
            --light-gray: #f8f9fa;
            --dark-gray: #7f8c8d;
            --success-color: #28A745;
            --warning-color: #FFC107;
            --danger-color: #DC3545;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--secondary-color);
            background-color: #f5f7fa;
        }
        
        .ibox {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .ibox-title {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            border-radius: 8px 8px 0 0;
            padding: 15px 20px;
        }
        
        .ibox-title h5 {
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .ibox-content {
            border-radius: 0 0 8px 8px;
            padding: 20px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .form-control {
            border-radius: 4px;
            padding: 10px 15px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(21, 58, 115, 0.25);
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
            display: inline-block;
            min-width: 80px;
            text-align: center;
        }
        
        .status-pending {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--warning-color);
        }
        
        .status-approved {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success-color);
        }
        
        .status-declined {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger-color);
        }
        
        .leave-history {
            margin-top: 30px;
        }
        
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table th {
            background-color: var(--light-gray);
            color: var(--secondary-color);
            font-weight: 600;
            padding: 12px 15px;
        }
        
        .table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        .table tr:hover td {
            background-color: rgba(21, 58, 115, 0.05);
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 992px) {
            .ibox {
                margin-bottom: 20px;
            }
            
            .wrapper.wrapper-content {
                padding: 15px;
            }
            
            .row.wrapper.border-bottom.white-bg.page-heading {
                padding: 15px;
            }
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .table {
                min-width: 600px;
            }
            
            .ibox-title h5 {
                font-size: 1.1rem;
            }
            
            .form-control {
                padding: 8px 12px;
            }
            
            .btn {
                padding: 8px 15px;
                font-size: 14px;
            }
        }
        
        /* Popup Styles */
        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        
        .popup--visible {
            opacity: 1;
            pointer-events: auto;
        }
        
        .popup__background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .popup__content {
            position: relative;
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            text-align: center;
        }
        
        .popup__content__title {
            margin-top: 0;
            color: var(--primary-color);
        }
        
        .button {
            padding: 8px 20px;
            border-radius: 4px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .button--success {
            background-color: var(--success-color);
            color: white;
        }
        
        .button--error {
            background-color: var(--danger-color);
            color: white;
        }
        
        .button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div id="wrapper">
    <nav class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header">
                    <div class="dropdown profile-element"> 
                        <span>
                            <img src="../<?php echo $rowaccess['photo']; ?>" alt="image" width="142" height="153" class="img-circle" />
                        </span>
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <span class="clear"><span class="text-muted text-xs block"><?php echo $rowaccess['email']; ?> <b class="caret"></b></span> </span> 
                        </a>
                        <ul class="dropdown-menu animated fadeInRight m-t-xs">
                            <li><a href="logout.php">Logout</a></li>
                        </ul>
                    </div>	
                </li>
                <?php include('sidebar.php'); ?>
            </ul>
        </div>
    </nav>

    <div id="page-wrapper" class="gray-bg">
        <div class="row border-bottom">
            <nav class="navbar navbar-static-top white-bg" role="navigation" style="margin-bottom: 0">
                <div class="navbar-header">
                    <a class="navbar-minimalize minimalize-styl-2 btn btn-primary" href="#"><i class="fa fa-bars"></i> </a>
                </div>
                <ul class="nav navbar-top-links navbar-right">
                    <li>
                        <span class="m-r-sm text-muted welcome-message">Welcome to <?php echo $sitename; ?></span>
                    </li>
                    <li>
                        <a href="logout.php">
                            <i class="fa fa-sign-out"></i> Log out
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        
        <div class="row wrapper border-bottom white-bg page-heading">
            <div class="col-lg-10">
                <h2>Leave Application</h2>
                <ol class="breadcrumb">
                    <li>
                        <a href="index.php">Home</a>
                    </li>
                    <li class="active"><strong>Leave Application</strong></li>
                </ol>
            </div>
            <div class="col-lg-2"></div>
        </div>
        
        <div class="wrapper wrapper-content animated fadeInRight">
            <div class="row">
                <div class="col-lg-8">
                    <div class="ibox float-e-margins">
                        <div class="ibox-title">
                            <h5>New Leave Application</h5>
                            <div class="ibox-tools">
                                <a class="collapse-link">
                                    <i class="fa fa-chevron-up"></i>
                                </a>
                                <a class="close-link">
                                    <i class="fa fa-times"></i>
                                </a>
                            </div>
                        </div>
                        <div class="ibox-content">
                            <div class="row">
                                <div class="col-sm-12">
                                    <form role="form" method="POST">
                                        <div class="form-group">
                                            <strong><label>Start Date</label></strong>
                                            <input type="date" name="txtstart_date" value="<?php echo isset($_POST['txtstart_date']) ? $_POST['txtstart_date'] : ''; ?>" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <strong><label>End Date</label></strong>
                                            <input type="date" name="txtend_date" value="<?php echo isset($_POST['txtend_date']) ? $_POST['txtend_date'] : ''; ?>" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <strong><label>Reason</label></strong>
                                            <select class="form-control" id="cmdreason" name="cmdreason" required>
                                                <option value="">Select Reason</option>
                                                <option value="Sick Leave">Sick Leave</option>
                                                <option value="Study Leave">Study Leave</option>
                                                <option value="Monthly Leave">Monthly Leave</option>
                                                <option value="Maternity Leave">Maternity Leave</option>
                                            </select>                                   
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit" name="btnapply"><strong>Apply</strong></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Leave History Section -->
                    <div class="ibox float-e-margins leave-history">
                        <div class="ibox-title">
                            <h5>Leave History</h5>
                        </div>
                        <div class="ibox-content">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Leave ID</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Reason</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($leaves as $leave): ?>
                                        <tr>
                                            <td><?php echo $leave['leaveID']; ?></td>
                                            <td><?php echo date('d M Y', strtotime($leave['start_date'])); ?></td>
                                            <td><?php echo date('d M Y', strtotime($leave['end_date'])); ?></td>
                                            <td><?php echo $leave['reason']; ?></td>
                                            <td>
                                                <?php 
                                                $statusClass = '';
                                                if ($leave['status'] == "Pending") {
                                                    $statusClass = 'status-pending';
                                                } elseif ($leave['status'] == "Approved") {
                                                    $statusClass = 'status-approved';
                                                } elseif ($leave['status'] == "Declined") {
                                                    $statusClass = 'status-declined';
                                                }
                                                ?>
                                                <span class="status-badge <?php echo $statusClass; ?>">
                                                    <?php echo $leave['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="ibox float-e-margins">
                        <div class="ibox-title">
                            <h5>Leave Policy</h5>
                        </div>
                        <div class="ibox-content">
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i> Please review our leave policies before applying
                            </div>
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <strong>Sick Leave:</strong> Up to 15 days per year with medical certificate
                                </li>
                                <li class="list-group-item">
                                    <strong>Study Leave:</strong> Maximum 10 days per year for approved courses
                                </li>
                                <li class="list-group-item">
                                    <strong>Monthly Leave:</strong> 1.5 days per month (accumulative)
                                </li>
                                <li class="list-group-item">
                                    <strong>Maternity Leave:</strong> 90 days for female employees
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <div class="pull-right"></div>
            <div><?php include('../inc/footer.php'); ?></div>
        </div>
    </div>
</div>

<!-- Mainly scripts -->
<script src="js/jquery-2.1.1.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/plugins/metisMenu/jquery.metisMenu.js"></script>
<script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>

<!-- Custom and plugin javascript -->
<script src="js/inspinia.js"></script>
<script src="js/plugins/pace/pace.min.js"></script>

<!-- iCheck -->
<script src="js/plugins/iCheck/icheck.min.js"></script>
<script>
    $(document).ready(function () {
        $('.i-checks').iCheck({
            checkboxClass: 'icheckbox_square-green',
            radioClass: 'iradio_square-green',
        });
    });
</script>
<?php if(!empty($_SESSION['success'])) {  ?>
<div class="popup popup--icon -success js_success-popup popup--visible">
    <div class="popup__background"></div>
    <div class="popup__content">
        <h3 class="popup__content__title">
            <strong>Success</strong> 
        </h3>
        <p><?php echo $_SESSION['success']; ?></p>
        <p>
            <button class="button button--success" data-for="js_success-popup">Close</button>
        </p>
    </div>
</div>
<?php unset($_SESSION["success"]); } ?>
<?php if(!empty($_SESSION['error'])) {  ?>
<div class="popup popup--icon -error js_error-popup popup--visible">
    <div class="popup__background"></div>
    <div class="popup__content">
        <h3 class="popup__content__title">
            <strong>Error</strong> 
        </h3>
        <p><?php echo $_SESSION['error']; ?></p>
        <p>
            <button class="button button--error" data-for="js_error-popup">Close</button>
        </p>
    </div>
</div>
<?php unset($_SESSION["error"]); } ?>
<script>
    var addButtonTrigger = function addButtonTrigger(el) {
        el.addEventListener('click', function () {
            var popupEl = document.querySelector('.' + el.dataset.for);
            popupEl.classList.toggle('popup--visible');
        });
    };
    Array.from(document.querySelectorAll('button[data-for]')).forEach(addButtonTrigger);
</script>
</body>
</html>