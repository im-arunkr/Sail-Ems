<?php
include('../inc/topbar.php');
if(empty($_SESSION['admin-username']))
{
    header("Location: login.php");
}

// Handle leave approval
if(isset($_GET['id'])) {
    $leaveID = $_GET['id'];
    $sql = "UPDATE tblleave SET status='Approved' WHERE leaveID=?";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$leaveID]);
    header("Location: leave_record.php");
    exit();
}

// Handle leave decline
if(isset($_GET['did'])) {
    $leaveID = $_GET['did'];
    $sql = "UPDATE tblleave SET status='Declined' WHERE leaveID=?";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$leaveID]);
    header("Location: leave_record.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Leave Record|<?php echo $sitename; ?></title>
  <link rel="icon" type="image/png" href="/employee_akpoly/image/sail_logo.png">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">

  <script type="text/javascript">
    function approve(fullname){
      if(confirm("ARE YOU SURE YOU WISH TO APPROVE THIS LEAVE APPLICATION" + " FOR " + fullname + "?")) {
        return true;
      } else {
        return false;
      }
    }

    function decline(fullname){
      if(confirm("ARE YOU SURE YOU WISH TO DECLINE THIS LEAVE APPLICATION ?")) {
        return true;
      } else {
        return false;
      }
    }

    function deldata(fullname){
      if(confirm("ARE YOU SURE YOU WISH TO DELETE THIS LEAVE FROM THE DATABASE?")) {
        return true;
      } else {
        return false;
      }
    }
  </script>
  <style type="text/css">
    .style7 {
      vertical-align:middle; 
      cursor:pointer; 
      -webkit-user-select:none;
      -moz-user-select:none;
      -ms-user-select:none;
      user-select:none; 
      border:1px solid transparent; 
      padding:.375rem .75rem; 
      line-height:1.5; 
      border-radius:.25rem;
      transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out; 
      display: inline-block; 
      color: #212529; 
      text-align: center;
    }
    
    .action-buttons {
      display: flex;
      gap: 8px;
      justify-content: center;
      align-items: center;
    }
    
    .btn-approve {
      color: green;
      font-weight: bold;
    }
    
    .btn-decline {
      color: red;
      font-weight: bold;
    }
    
    .btn-delete {
      color: #d9534f;
    }
    
    .disabled-btn {
      color: grey;
      cursor: not-allowed;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Home</a>
      </li>
    </ul>

    <!-- SEARCH FORM -->
    <form class="form-inline ml-3">
      <div class="input-group input-group-sm">
        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-navbar" type="submit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </form>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-secondary elevation-4"> <!-- Light gray -->
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
       <img src="../image/sail_logo.png"  alt="Logo" width="150" height="130" style="opacity: .8">
      <span class="brand-text font-weight-light"></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../<?php echo $row_admin['photo']; ?>" alt="User Image" width="140" height="141" class="img-circle elevation-2">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $row_admin['fullname']; ?></a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <?php include('sidebar.php'); ?>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Leave Management</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Leave Record</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Employee Leave Applications</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Photo</th>
                      <th>Staff Name</th>
                      <th>Leave ID</th>
                      <th>Start Date</th>
                      <th>End Date</th>
                      <th>Reason</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $data = $dbh->query("SELECT * 
                      FROM tblemployee, tblleave 
                      WHERE tblemployee.email = tblleave.email 
                      ORDER BY tblleave.start_date DESC")->fetchAll();

                    $cnt = 1;
                    foreach ($data as $row) {
                    ?>
                    <tr>
                      <td><?php echo $cnt; ?></td>
                      <td>
                        <img src="../<?php echo $row['photo']; ?>" width="50" height="43" border="2" class="img-circle"/>
                      </td>
                      <td><?php echo $row['fullname']; ?></td>
                      <td><?php echo $row['leaveID']; ?></td>
                      <td><?php echo $row['start_date']; ?></td>
                      <td><?php echo $row['end_date']; ?></td>
                      <td><?php echo $row['reason']; ?></td>
                      <td>
                        <?php 
                        $statusClass = '';
                        if ($row['status'] == "Pending") {
                          $statusClass = 'badge-warning';
                        } elseif ($row['status'] == "Approved") {
                          $statusClass = 'badge-success';
                        } elseif ($row['status'] == "Declined") {
                          $statusClass = 'badge-danger';
                        }
                        ?>
                        <span class="badge <?php echo $statusClass; ?>"><?php echo $row['status']; ?></span>
                      </td>
                      <td>
                                <div class="action-buttons">
                          <?php if ($row['status'] == "Pending") { ?>
                            <!-- For Pending status - Show only Approve/Decline buttons -->
                            <a href="leave_record.php?id=<?php echo $row['leaveID']; ?>"
                               onClick="return approve('<?php echo $row['fullname']; ?>');"
                               title="Approve Leave"
                               class="btn-approve">
                               <i class="fa fa-check"></i> Approve
                            </a>
                            
                            <a href="leave_record.php?did=<?php echo $row['leaveID']; ?>"
                               onClick="return decline('<?php echo $row['fullname']; ?>');"
                               title="Decline Leave"
                               class="btn-decline">
                               <i class="fa fa-times"></i> Decline
                            </a>
                          <?php } else { ?>
                            <!-- For Approved/Declined status - Show only Delete button -->
                            <a href="delete-leave.php?id=<?php echo $row['leaveID']; ?>"
                               onClick="return deldata('<?php echo $row['fullname']; ?>');"
                               title="Delete Leave"
                               class="btn-delete">
                               <i class="fa fa-trash"></i> Delete
                            </a>
                          <?php } ?>
                        </div>
                      </td>
                    </tr>
                    <?php 
                    $cnt++;
                    }
                    ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <?php include('../inc/footer.php'); ?>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
  });
</script>
</body>
</html>