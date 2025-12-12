<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="homepage.php" class="brand-link">
        <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">BOOKNPLAY</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        </div>

        <?php
            // Get current file name (e.g., category.php, ground_list.php)
            $page = basename($_SERVER['PHP_SELF']);
        ?>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="homepage.php" class="nav-link <?= ($page == 'homepage.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Categories -->
                <li class="nav-item">
                    <a href="category.php" class="nav-link <?= ($page == 'category.php') ? 'active' : '' ?>">
                        <i class="nav-icon far fa-image"></i>
                        <p>Categories</p>
                    </a>
                </li>

                <!-- Grounds -->
                <li class="nav-item">
                    <a href="ground_list.php" class="nav-link <?= ($page == 'ground_list.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-futbol"></i>
                        <p>Grounds</p>
                    </a>
                </li>

                <!-- News -->
                <li class="nav-item">
                    <a href="news_list.php" class="nav-link <?= ($page == 'news_list.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>News</p>
                    </a>
                </li>

                <!-- Booking -->
                <li class="nav-item">
                    <a href="booking.php" class="nav-link <?= ($page == 'booking.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Booking</p>
                    </a>
                </li>

                <!-- User -->
                <li class="nav-item">
                    <a href="user.php" class="nav-link <?= ($page == 'user.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user"></i>
                        <p>User</p>
                    </a>
                </li>

                <!-- Feedback -->
                <li class="nav-item">
                    <a href="feedback.php" class="nav-link <?= ($page == 'feedback.php') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>Feedback</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<!-- Optional CSS if highlighting color doesn't show clearly -->
<style>
    .nav-link.active {
        background-color: #007bff !important;
        color: #fff !important;
    }
</style>
