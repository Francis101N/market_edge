<br>
<nav class="sidebar-nav">
    <ul id="sidebarnav">

        <!-- Dashboard -->
        <li class="sidebar-item pt-2">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="dashboard" aria-expanded="false">
                <i class="fas fa-chart-line" aria-hidden="true"></i>
                <span class="hide-menu">Dashboard</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="systems.php" aria-expanded="false">
                <i class="fas fa-cogs"></i>
                <span class="hide-menu">Business Systems</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="books.php" aria-expanded="false">
                <i class="fa fa-book" aria-hidden="true"></i>
                <span class="hide-menu">Books</span>
            </a>
        </li>
        <li class="sidebar-item ms-2">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="orders.php" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline-block align-middle me-2" aria-hidden="true">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg>
                <span class="hide-menu">Book Payments</span>
            </a>
        </li>

        <li class="sidebar-item ms-2">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="system_payments.php" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.2em" height="1.2em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline-block align-middle me-2" aria-hidden="true">
                    <rect x="2" y="5" width="20" height="14" rx="2" />
                    <circle cx="12" cy="12" r="2.5" />
                    <path d="M6 9h.01M18 9h.01M6 15h.01M18 15h.01" />
                </svg>
                <span class="hide-menu">System Payments</span>
            </a>
        </li>
        <!-- Change Password -->
        <li class="sidebar-item">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="change-password" aria-expanded="false">
                <i class="fas fa-key" aria-hidden="true"></i>
                <span class="hide-menu">Change password</span>
            </a>
        </li>

        <!-- Logout -->
        <li class="sidebar-item">
            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="logout" aria-expanded="false"
                onclick="return confirm('Are you sure you want to log out?');">

                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                <span class="hide-menu">Logout</span>
            </a>
        </li>

    </ul>
</nav>