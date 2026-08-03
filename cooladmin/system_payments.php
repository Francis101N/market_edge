<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');
include('fns.php');

if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

// 1. JOIN THE PAYMENTS LEDGER AGAINST THE SYSTEMS CATALOG
$query = "
    SELECT 
        p.id,
        p.transaction_id,
        p.system_id,
        p.payer_email,
        p.amount,
        p.currency,
        p.payment_method,
        p.payment_status,
        p.created_at,
        s.title AS system_title
    FROM system_payments p
    LEFT JOIN systems s ON p.system_id = s.id
    ORDER BY p.id DESC
";

$result = mysqli_query($db, $query);
$num = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="noindex,nofollow">
    <title>Paypal System Payments </title>

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="plugins/images/favicon.png">
    <!-- Custom CSS -->
    <link href="css/style.min.css" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->


    <script src="dist/js/jquery-3.6.0.min.js"></script>
    <script src="dist/js/bootstrap.min.js"></script>


</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin6">
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="dashboard">
                        <!-- Logo icon -->
                        <b class="logo-icon">
                            <!-- Dark Logo icon -->
                            <img src="../images/market-edgeLOGO.png" width="200px" height="50px"
                                alt="homepage" />
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text -->
                        <span class="logo-text">
                            <!-- dark Logo text -->
                            <img src="" alt="" />
                        </span>
                    </a>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <a class="nav-toggler waves-effect waves-light text-dark d-block d-md-none"
                        href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    <ul class="navbar-nav d-none d-md-block d-lg-none">
                        <li class="nav-item">
                            <a class="nav-toggler nav-link waves-effect waves-light text-white"
                                href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                        </li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav ms-auto d-flex align-items-center">

                        <!-- ============================================================== -->
                        <!-- Search -->
                        <!-- ============================================================== -->
                        <li class=" in">
                            <form action="" method="get" role="search" class="app-search d-none d-md-block me-3">
                                <input type="text" name="search" placeholder="Search..." class="form-control mt-0">
                                <a href="proc-search" class="active">
                                    <i class="fa fa-search"></i>
                                </a>
                            </form>
                        </li>
                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                        <li>
                            <a class="profile-pic" href="#">
                                <img src="plugins/images/users/varun.jpg" alt="user-img" width="36"
                                    class="img-circle"><span class="text-white font-medium">Admin
                                    <?php echo $_SESSION['admin_user']; ?></span></a>
                        </li>
                        <!-- ============================================================== -->
                        <!-- User profile and search -->
                        <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar" data-sidebarbg="skin6">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <?php include('side-nav.php'); ?>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>

        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb bg-white">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                        <h4 class="page-title p-2">System Payments ( <span class="text-danger"><?= $num; ?></span> )</h4>
                    </div>
                    <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                        <div class="d-md-flex">
                            <ol class="breadcrumb ms-auto">
                                <li><a href="#" class="fw-normal"></a></li>
                            </ol>


                            <!-- <a href="export" class="btn btn-primary  d-none d-md-block pull-right ms-3 hidden-xs hidden-sm waves-effect waves-light text-white">Export All
                                </a>

                                <input name="btn_download" type="submit" class="btn btn-info" value="Download Selected">


                                <input name="btn_mail" type="submit" class="btn btn-success" value="Mail Selected"> -->


                            <br>


                        </div>
                    </div>

                </div>
                <!-- /.col-lg-12 -->
            </div>

            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="white-box">

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>

                            <?php if (!empty($success) || !empty($_GET['success'])): ?>
                                <div class="alert alert-success">
                                    <?php echo htmlspecialchars($success ?? $_GET['success']); ?>
                                </div>
                            <?php endif; ?>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover text-nowrap">

                                    <thead class="table-white">
                                        <tr>
                                            <th>S/N</th>
                                            <th>Transaction ID</th>
                                            <th>Payer Email</th>
                                            <th>System Module Title</th>
                                            <th>Amount Paid</th>
                                            <th>Payment Method</th>
                                            <th>Payment Status</th>
                                            <th>Date Processed</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        $sn = 1;

                                        while ($row = mysqli_fetch_assoc($result)) {
                                            // Determine currency symbols dynamically ($ or ₦)
                                            $currency_symbol = (strtoupper($row['currency']) === 'NGN') ? '₦' : '$';
                                        ?>

                                            <tr>
                                                <td><?php echo $sn++; ?></td>

                                                <td>
                                                    <span class="font-monospace text-xs"><?php echo htmlspecialchars($row['transaction_id']); ?></span>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['payer_email']); ?>
                                                </td>

                                                <td>
                                                    <span class="text-blue-600 font-bold">
                                                        <?php echo htmlspecialchars($row['system_title'] ?? "Archived Core System (ID: " . $row['system_id'] . ")"); ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <strong><?php echo $currency_symbol . number_format($row['amount'], 2); ?></strong>
                                                    <span class="text-muted text-xs font-bold uppercase">(<?php echo htmlspecialchars($row['currency']); ?>)</span>
                                                </td>

                                                <td>
                                                    <span class="text-blue-600 font-bold">
                                                        <?php echo htmlspecialchars($row['payment_method'] ?? 'N/A'); ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="badge <?php echo ($row['payment_status'] === 'COMPLETED' || $row['payment_status'] === 'success') ? 'bg-success' : 'bg-warning'; ?> text-white font-extrabold uppercase tracking-wide text-[10px] px-2.5 py-1 rounded">
                                                        <?php echo htmlspecialchars($row['payment_status']); ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['created_at']); ?>
                                                </td>

                                                <td>
                                                    <a href="javascript:;"
                                                        class="btn btn-info btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#viewPaymentModal<?php echo $row['id']; ?>">
                                                        View
                                                    </a>

                                                    <a href="delete-payment.php?id=<?php echo $row['id']; ?>"
                                                        onclick="return confirm('Are you sure you want to drop this record?');"
                                                        class="btn btn-danger btn-sm">
                                                        Delete
                                                    </a>
                                                </td>
                                            </tr>

                                            <div class="modal fade"
                                                id="viewPaymentModal<?php echo $row['id']; ?>"
                                                tabindex="-1"
                                                aria-hidden="true">

                                                <div class="modal-dialog modal-md modal-dialog-centered">
                                                    <div class="modal-content">

                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title">System Payment Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-12 border-bottom pb-2">
                                                                    <strong class="text-muted small uppercase block">Transaction Identifier Reference</strong><br>
                                                                    <span class="font-monospace text-sm font-bold text-dark"><?php echo htmlspecialchars($row['transaction_id']); ?></span>
                                                                </div>

                                                                <div class="col-12 border-bottom pb-2">
                                                                    <strong class="text-muted small uppercase block">Payer Identity Email</strong><br>
                                                                    <span class="text-dark"><?php echo htmlspecialchars($row['payer_email'] ?? 'N/A'); ?></span>
                                                                </div>

                                                                <div class="col-12 border-bottom pb-2">
                                                                    <strong class="text-muted small uppercase block">Purchased Architecture Component</strong><br>
                                                                    <span class="text-blue-600 font-bold"><?php echo htmlspecialchars($row['system_title'] ?? "Archived Product Node (ID: {$row['system_id']})"); ?></span>
                                                                </div>

                                                                <div class="col-6 border-bottom pb-2">
                                                                    <strong class="text-muted small uppercase block">Settlement Value</strong><br>
                                                                    <span class="text-dark font-bold text-lg"><?php echo $currency_symbol . number_format($row['amount'], 2); ?></span>
                                                                </div>

                                                                <div class="col-6 border-bottom pb-2">
                                                                    <strong class="text-muted small uppercase block">Payment State Status</strong><br>
                                                                    <span class="text-uppercase font-bold text-sm <?php echo ($row['payment_status'] === 'COMPLETED' || $row['payment_status'] === 'success') ? 'text-success' : 'text-warning'; ?>">
                                                                        <?php echo htmlspecialchars($row['payment_status']); ?>
                                                                    </span>
                                                                </div>

                                                                <div class="col-12">
                                                                    <strong class="text-muted small uppercase block">Transaction Timestamp Node</strong><br>
                                                                    <span class="text-dark text-sm"><?php echo htmlspecialchars($row['created_at']); ?></span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Window</button>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        <?php } ?>

                                    </tbody>

                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- End Container fluid  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        <?php include('footer.php'); ?>
        <!-- ============================================================== -->
        <!-- End footer -->
        <!-- ============================================================== -->
    </div>

    <!-- ============================================================== -->
    <!-- End Page wrapper  -->
    <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="plugins/bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app-style-switcher.js"></script>
    <!--Wave Effects -->
    <script src="js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="js/custom.js"></script>
    <!-- Datatables -->
    <script src="dist/datatables/js/dataTables.min.js"></script>
    <script src="dist/datatables/js/dataTables.bootstrap5.min.js"></script>
    <link rel="stylesheet" href="dist/datatables/css/dataTables.bootstrap5.min.css">
    <!-- Datatables -->

    <script>
        $(document).ready(function() {
            $('.table').DataTable();

        });
    </script>
    <!-- smart table -->

    <script>
        $(function() {

            $("#checkAll").click(function() {
                $('input:checkbox').not(this).prop('checked', this.checked);
            });

        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>