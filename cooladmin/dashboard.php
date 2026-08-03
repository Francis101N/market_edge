<?php
// ini_set('display_errors', 0);

session_start();

include('connection/connect.php');
if (!isset($_SESSION['admin_user'])) {
    include('index.php');
    exit;
}
// Count Books
$booksCount = 0;
$booksQuery = mysqli_query($db, "SELECT COUNT(*) AS total FROM books");
if ($booksRow = mysqli_fetch_assoc($booksQuery)) {
    $booksCount = $booksRow['total'];
}

// Count Orders
$ordersCount = 0;
$ordersQuery = mysqli_query($db, "SELECT COUNT(*) AS total FROM orders");
if ($ordersRow = mysqli_fetch_assoc($ordersQuery)) {
    $ordersCount = $ordersRow['total'];
}

// Count Best Selling Books
$systemscount = 0;
$systemscountQuery = mysqli_query($db, "SELECT COUNT(*) AS total FROM systems");
if ($systemscountRow = mysqli_fetch_assoc($systemscountQuery)) {
    $systemscount = $systemscountRow['total'];
}

// Count Total Payments
$paymentsCount = 0;
$paymentsQuery = mysqli_query($db, "SELECT COUNT(*) AS total FROM system_payments");
if ($paymentsRow = mysqli_fetch_assoc($paymentsQuery)) {
    $paymentsCount = $paymentsRow['total'];
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords"
        content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, Ample lite admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, Ample admin lite dashboard bootstrap 5 dashboard template">
    <meta name="description"
        content="Ample Admin Lite is powerful and clean admin dashboard template, inpired from Bootstrap Framework">
    <meta name="robots" content="noindex,nofollow">
    <title>Dashboard</title>
    <!-- -->
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="plugins/images/favicon.png">
    <!-- Custom CSS -->
    <link href="plugins/bower_components/chartist/dist/chartist.min.css" rel="stylesheet">
    <link rel="stylesheet" href="plugins/bower_components/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.css">
    <!-- Custom CSS -->
    <link href="css/style.min.css" rel="stylesheet">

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
                    <a class="navbar-brand" href="dashboard.php">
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

                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav ms-auto d-flex align-items-center">

                        <!-- ============================================================== -->
                        <!-- Search -->
                        <!-- ============================================================== -->
                        <li class=" in">
                            <form role="search" class="app-search d-none d-md-block me-3">
                                <input type="text" placeholder="Search..." class="form-control mt-0">
                                <a href="" class="active">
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

            <div class="page-breadcrumb bg-white">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                        <h2 class="page-title p-2">Dashboard</h2>
                    </div>
                    <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                        <div class="d-md-flex">
                            <ol class="breadcrumb ms-auto">
                                <!-- <li><a href="#" class="fw-normal">Dashboard</a></li> -->
                            </ol>

                        </div>
                    </div>
                </div>

            </div>

            <div class="container-fluid">
                <div class="row justify-content-center">

                    <div class="col-lg-4 col-md-12 mb-4">
                        <a href="#" class="text-decoration-none">
                            <div class="white-box analytics-info d-flex align-items-center justify-content-between">

                                <!-- Left: Icon + Text -->
                                <div class="d-flex align-items-center gap-3">

                                    <!-- Orders Icon -->
                                    <i class="fas fa-cogs fa-2x"></i>
                                    <div>
                                        <h3 class="box-title text-dark mb-0">Total Dashboards</h3>
                                        <small class="text-muted">Books sold</small>
                                    </div>

                                </div>

                                <!-- Right: Number -->
                                <div class="text-end">
                                    <h2 class="mb-0 fw-bold" style="color: #163357;">
                                        <?php echo $systemscount; ?>
                                    </h2>
                                    <small class="text-muted">Total</small>
                                </div>

                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-12 mb-4">
                        <a href="#" class="text-decoration-none">
                            <div class="white-box analytics-info d-flex align-items-center justify-content-between">

                                <!-- Left: Icon + Text -->
                                <div class="d-flex align-items-center gap-3">

                                    <!-- Book Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#1c98d3"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M6 2h11a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm0 2v16h11V4H6zm2 2h7v2H8V6zm0 4h7v2H8v-2z" />
                                    </svg>

                                    <div>
                                        <h3 class="box-title text-dark mb-0">Total Books</h3>
                                        <small class="text-muted">Available Books</small>
                                    </div>

                                </div>

                                <!-- Right: Number -->
                                <div class="text-end">
                                    <h2 class="mb-0 fw-bold" style="color: #163357;">
                                        <?php echo $booksCount; ?>
                                    </h2>
                                    <small class="text-muted">Total</small>
                                </div>

                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-12 mb-4">
                        <a href="#" class="text-decoration-none">
                            <div class="white-box analytics-info d-flex align-items-center justify-content-between">

                                <!-- Left: Icon + Text -->
                                <div class="d-flex align-items-center gap-3">

                                    <!-- Orders Icon -->
                                    <i class="fa fa-shopping-cart fa-2x" aria-hidden="true"></i>

                                    <div>
                                        <h3 class="box-title text-dark mb-0">Total Books Orders</h3>
                                        <small class="text-muted">Orders received</small>
                                    </div>

                                </div>

                                <!-- Right: Number -->
                                <div class="text-end">
                                    <h2 class="mb-0 fw-bold" style="color: #163357;">
                                        <?php echo $ordersCount; ?>
                                    </h2>
                                    <small class="text-muted">Total</small>
                                </div>

                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-12 mb-4">
                        <a href="#" class="text-decoration-none">
                            <div class="white-box analytics-info d-flex align-items-center justify-content-between">

                                <!-- Left: Icon + Text -->
                                <div class="d-flex align-items-center gap-3">

                                    <!-- Orders Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline-block align-middle" aria-hidden="true">
                                        <rect x="2" y="5" width="20" height="14" rx="2" />
                                        <circle cx="12" cy="12" r="2.5" />
                                        <path d="M6 9h.01M18 9h.01M6 15h.01M18 15h.01" />
                                    </svg>

                                    <div>
                                        <h3 class="box-title text-dark mb-0">Total System Payments</h3>
                                        <small class="text-muted">Paypal Payments received</small>
                                    </div>

                                </div>

                                <!-- Right: Number -->
                                <div class="text-end">
                                    <h2 class="mb-0 fw-bold" style="color: #163357;">
                                        <?php echo $paymentsCount; ?>
                                    </h2>
                                    <small class="text-muted">Total</small>
                                </div>

                            </div>
                        </a>
                    </div>

                </div>

            </div>
        </div>
        <?php include('footer.php'); ?>

    </div>
    </div>

    <script src="plugins/bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app-style-switcher.js"></script>
    <script src="plugins/bower_components/jquery-sparkline/jquery.sparkline.min.js"></script>
    <!--Wave Effects -->
    <script src="js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="js/custom.js"></script>
    <!--This page JavaScript -->
    <!--chartis chart-->
    <script src="plugins/bower_components/chartist/dist/chartist.min.js"></script>
    <script src="plugins/bower_components/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>
    <script src="js/pages/dashboards/dashboard1.js"></script>
</body>

</html>