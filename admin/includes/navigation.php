<nav class="navbar top-navbar navbar-expand-md" style="background-color: #34495e; box-shadow: 0 2px 10px rgba(0,0,0,0.15);">
    <div class="navbar-header" data-logobg="skin6">
        <!-- Sidebar toggle for mobile -->
        <a class="nav-toggler d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close" style="color: #ecf0f1;"></i></a>

        <!-- Logo -->
        <div class="navbar-brand">
            <a href="dashboard.php" class="d-flex align-items-center">
                <b class="logo-icon">
                    <img src="../assets/images/hotel.png" alt="logo" class="dark-logo" style="height:35px;"/>
                    <img src="../assets/images/hotel.png" alt="logo" class="light-logo" style="height:35px;"/>
                </b>
                <span class="logo-text ml-2">
                    <img src="../assets/images/hostel1.png" alt="logo" class="dark-logo" style="height:35px;"/>
                    <img src="../assets/images/logo-light-text.png" alt="logo" class="light-logo" style="height:25px;"/>
                </span>
            </a>
        </div>

        <!-- Mobile toggle -->
        <a class="topbartoggler d-block d-md-none" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more" style="color: #ecf0f1;"></i></a>
    </div>

    <div class="navbar-collapse collapse" id="navbarSupportedContent">
        <!-- Left nav items -->
        <ul class="navbar-nav mr-auto ml-3">
            <!-- Optional additional links -->
        </ul>

        <!-- Right nav items -->
        <ul class="navbar-nav ml-auto align-items-center">
            <!-- User profile -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="javascript:void(0)" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="../assets/images/users/15.png" alt="user" class="rounded-circle" width="40" style="border:2px solid #1abc9c;">
                    <?php
                        $aid=$_SESSION['id'];
                        $ret="SELECT * from admin where id=?";
                        $stmt= $mysqli->prepare($ret);
                        $stmt->bind_param('i',$aid);
                        $stmt->execute();
                        $res=$stmt->get_result();
                        while($row=$res->fetch_object())
                        {
                    ?>
                    <span class="ml-2 d-none d-lg-inline-block text-light">
                        Hello, <strong><?php echo $row->username; }?></strong>
                        <i data-feather="chevron-down" class="svg-icon ml-1" style="color:#ecf0f1;"></i>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right animated fadeInDown" style="min-width:200px;">
                    <a class="dropdown-item d-flex align-items-center" href="profile.php"><i data-feather="user" class="svg-icon mr-2"></i> My Profile</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item d-flex align-items-center" href="acc-setting.php"><i data-feather="settings" class="svg-icon mr-2"></i> Account Setting</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item d-flex align-items-center" href="logout.php"><i data-feather="power" class="svg-icon mr-2"></i> Logout</a>
                </div>
            </li>
        </ul>
    </div>
</nav>

<!-- Required CSS for nicer look -->
<style>
.navbar .nav-link:hover {
    background-color: rgba(26, 188, 156, 0.1);
    border-radius: 8px;
    transition: all 0.3s;
}

.navbar .dropdown-menu a.dropdown-item:hover {
    background-color: #1abc9c;
    color: #fff;
}

.navbar .dropdown-menu {
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.navbar .svg-icon {
    vertical-align: middle;
}
</style>

<!-- Feather JS for icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js"></script>
<script>
    feather.replace();
</script>
