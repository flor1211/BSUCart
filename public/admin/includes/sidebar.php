    <aside class="sidebar">     
        <!--Sidebar Header-->
        <header class="sidebar-header">
            <a href="" class="header-logo">
                <img src="../assets/images/admin/jpcslogo.png" alt="">
            </a>
            <button class="sidebar-toggler">
                <span class="material-symbols-rounded">chevron_left</span>
            </button>
        </header>

        <nav class="sidebar-nav">
            <!-- Primary Top Nav -->
            <ul class="nav-list primary-nav">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="material-symbols-rounded">dashboard</span>
                        <span class="nav-label">Dashboard</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Dashboard</a>
                        </li>
                    </ul>
                </li>
                <!-- Dropdown-->
                <li class="nav-item dropdown-container">
                    <a href="#" class="nav-link sidebar-dropdown-toggle">
                        <span class="material-symbols-rounded">inventory_2</span>
                        <span class="nav-label">Products</span>
                        <span class="dropdown-icon material-symbols-rounded">keyboard_arrow_down</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Product</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/products.php" class="nav-link dropdown-link">Products</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/categories.php" class="nav-link dropdown-link">Categories</a>
                        </li>
                    </ul>
                </li>
                <!-- Dropdown-->
                <li class="nav-item dropdown-container">
                    <a href="#" class="nav-link sidebar-dropdown-toggle">
                        <span class="material-symbols-rounded">star</span>
                        <span class="nav-label">Order</span>
                        <span class="dropdown-icon material-symbols-rounded">keyboard_arrow_down</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a href="../admin/orders.php" class="nav-link dropdown-title">Order</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/orderlogging.php" class="nav-link dropdown-link">Order Logging</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-link">View Orders</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-link">Transactions</a>
                        </li>
                    </ul>
                </li>
                <!-- Dropdown-->
                <li class="nav-item dropdown-container">
                    <a href="#" class="nav-link sidebar-dropdown-toggle">
                        <span class="material-symbols-rounded">star</span>
                        <span class="nav-label">Users</span>
                        <span class="dropdown-icon material-symbols-rounded">keyboard_arrow_down</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Users</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/students.php" class="nav-link dropdown-link">Student</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/staff.php" class="nav-link dropdown-link">Staff</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-link">Admin</a>
                        </li>
                    </ul>
                </li>
                <!-- Dropdown-->
                <li class="nav-item dropdown-container">
                    <a href="#" class="nav-link sidebar-dropdown-toggle">
                        <span class="material-symbols-rounded">star</span>
                        <span class="nav-label">Logs</span>
                        <span class="dropdown-icon material-symbols-rounded">keyboard_arrow_down</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Logs</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/logs.php" class="nav-link dropdown-link">SMS</a>
                        </li>
                        <li class="nav-item">
                            <a href="../admin/staff.php" class="nav-link dropdown-link">Staff</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link dropdown-link">Admin</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="material-symbols-rounded">notifications</span>
                        <span class="nav-label">Analytics</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Analytics</a>
                        </li>
                    </ul>
                </li>
                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="material-symbols-rounded">extension</span>
                        <span class="nav-label">Order</span>
                    </a>
                    <Dropdown Menu
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Order</a>
                        </li>
                    </ul>
                </li> -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="material-symbols-rounded">settings</span>
                        <span class="nav-label">Settings</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Settings</a>
                        </li>
                    </ul>
                </li>

            </ul>

            <!-- Secondary Bottom Nav -->
            <ul class="nav-list secondary-nav">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="material-symbols-rounded">help</span>
                        <span class="nav-label">Support</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Support</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="../../api/auth/logout.php" class="nav-link">
                        <span class="material-symbols-rounded">logout</span>
                        <span class="nav-label">Sign Out</span>
                    </a>
                    <!-- Dropdown Menu-->
                    <ul class="sidebar-dropdown">
                        <li class="nav-item">
                            <a class="nav-link dropdown-title">Sign Out</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </aside>