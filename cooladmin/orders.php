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

// 1. SELECT EXACT COHESIVE COLUMNS FROM THE UPDATED SCHEMA
$query = "
    SELECT 
        id,
        fullname,
        email,
        phone,
        book_id,
        quantity,
        price,
        total,
        payment_reference,
        payment_method,
        payment_status,
        created_at
    FROM orders
    ORDER BY id DESC
";

$result = mysqli_query($db, $query);
$num = mysqli_num_rows($result);

function parseOrderItems($db, $book_ids_str, $quantities_str, $prices_str)
{
    $book_ids   = explode(',', $book_ids_str);
    $quantities = explode(',', $quantities_str);
    $prices     = explode(',', $prices_str);

    $items = [];

    foreach ($book_ids as $index => $b_id) {
        $b_id = intval(trim($b_id));
        if ($b_id <= 0) continue;

        // Dynamic prepare statement to find original catalog title
        $stmt = $db->prepare("SELECT name FROM books WHERE id = ?");
        $stmt->bind_param("i", $b_id);
        $stmt->execute();
        $book_row = $stmt->get_result()->fetch_assoc();

        // Preserves the raw string/numeric value directly out of the database mapping arrays
        $raw_price = isset($prices[$index]) ? trim($prices[$index]) : '0';

        $items[] = [
            'name'     => $book_row['name'] ?? "Archived Product (ID: {$b_id})",
            'quantity' => $quantities[$index] ?? 1,
            'price'    => $raw_price
        ];
    }
    return $items;
}
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="robots" content="noindex,nofollow">
    <title>Book Payments</title>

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
                        <h4 class="page-title p-2">Book Payments ( <span class="text-danger"><?= $num; ?></span> )</h4>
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
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>

                            <?php if (!empty($success) || !empty($_GET['success'])): ?>
                                <div class="alert alert-success">
                                    <?php echo $success ?? $_GET['success']; ?>
                                </div>
                            <?php endif; ?>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover text-nowrap">

                                    <thead class="table-white">
                                        <tr>
                                            <th>S/N</th>
                                            <th>Fullname</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <!-- <th>Address</th> -->
                                            <th>Book Name</th>
                                            <th>Quantity</th>
                                            <!-- <th>Price</th> -->
                                            <th>Total Amount</th>
                                            <th>Payment Reference</th>
                                            <th>Payment Method</th>
                                            <th>Payment Status</th>
                                            <th>Date Ordered</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        $sn = 1;

                                        while ($row = mysqli_fetch_assoc($result)) {
                                            // DYNAMIC CURRENCY CONDITION ENGINE
                                            $is_paypal = (strtolower(trim($row['payment_method'])) === 'paypal');
                                            $currency_symbol = $is_paypal ? '$' : '₦';

                                            // Format prices: PayPal displays raw float values as stored, Paystack uses standard currency formatting
                                            $display_total = $is_paypal ? $row['total'] : number_format($row['total']);
                                            $display_row_price = $is_paypal ? $row['price'] : number_format($row['price']);
                                        ?>

                                            <tr>

                                                <td><?php echo $sn++; ?></td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['fullname']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['email']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['phone']); ?>
                                                </td>
                                                <td>
                                                    <div class="space-y-1.5">
                                                        <?php
                                                        // 1. Pass the row data into our decoder function
                                                        $purchased_items = parseOrderItems($db, $row['book_id'], $row['quantity'], $row['price']);

                                                        // 2. Loop through each item and output the name safely alongside its distinct price
                                                        foreach ($purchased_items as $item):
                                                            $item_price = $is_paypal ? $item['price'] : number_format(floatval($item['price']));
                                                        ?>
                                                            <div class="text-xs bg-slate-950/60 px-2.5 py-1 font-medium">
                                                                <span class="text-blue-400 font-semibold"><?= htmlspecialchars($item['name']) ?></span>
                                                                <span class="text-gray-400 ml-1">(<?= $currency_symbol . $item_price ?>)</span>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </td>

                                                <td>
                                                    <?php echo intval($row['quantity']); ?>
                                                </td>



                                                <td>
                                                    <?php echo $currency_symbol . $display_total; ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['payment_reference']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['payment_method']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['payment_status']); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($row['created_at']); ?>
                                                </td>

                                                <td>
                                                    <!-- VIEW BUTTON -->
                                                    <a href="javascript:;"
                                                        class="btn btn-info btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#viewOrderModal<?php echo $row['id']; ?>">
                                                        View
                                                    </a>

                                                    <!-- DELETE BUTTON -->
                                                    <a href="delete-order.php?id=<?php echo base64_encode($row['id']); ?>"
                                                        onclick="return confirm('Are you sure you want to delete this order?');"
                                                        class="btn btn-danger btn-sm">
                                                        Delete
                                                    </a>
                                                </td>

                                            </tr>

                                            <!-- VIEW ORDER MODAL -->
                                            <div class="modal fade"
                                                id="viewOrderModal<?php echo $row['id']; ?>"
                                                tabindex="-1"
                                                aria-hidden="true">

                                                <div class="modal-dialog modal-lg modal-dialog-centered">

                                                    <div class="modal-content">

                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title">Order Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">

                                                            <div class="row">

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Customer Name:</strong><br>
                                                                    <?php echo htmlspecialchars($row['fullname']); ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Email:</strong><br>
                                                                    <?php echo htmlspecialchars($row['email']); ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Phone:</strong><br>
                                                                    <?php echo htmlspecialchars($row['phone']); ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Book Name:</strong><br>
                                                                    <div class="space-y-1.5">
                                                                        <?php
                                                                        foreach ($purchased_items as $item):
                                                                            $item_price = $is_paypal ? $item['price'] : number_format(floatval($item['price']));
                                                                        ?>
                                                                            <div class="text-xs bg-slate-950/60 px-2.5 py-1 font-medium">
                                                                                <span class="text-blue-400 font-semibold"><?= htmlspecialchars($item['name']) ?></span>
                                                                                <span class="text-gray-400 ml-1">(<?= $currency_symbol . $item_price ?>)</span>
                                                                            </div>
                                                                        <?php endforeach; ?>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Quantity:</strong><br>
                                                                    <?php echo intval($row['quantity']); ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Price String (Database Record):</strong><br>
                                                                    <?php echo $currency_symbol . $display_row_price; ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Total Amount:</strong><br>
                                                                    <?php echo $currency_symbol . $display_total; ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Order Date:</strong><br>
                                                                    <?php echo htmlspecialchars($row['created_at']); ?>
                                                                </div>

                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Payment Reference:</strong><br>
                                                                    <?php echo htmlspecialchars($row['payment_reference']); ?>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Payment Method:</strong><br>
                                                                    <?php echo htmlspecialchars($row['payment_method']); ?>
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <strong>Payment Status:</strong><br>
                                                                    <?php echo htmlspecialchars($row['payment_status']); ?>
                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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