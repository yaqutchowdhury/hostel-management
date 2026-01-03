<style>
/* Simple Gorgeous Sidebar */
.sidebar-nav {
    width: 240px;
    background-color: #2c3e50; /* deep blue-gray */
    position: fixed;
    height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow-y: auto;
    transition: width 0.3s;
}

.sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav .sidebar-item {
    margin: 5px 0;
}

.sidebar-nav .sidebar-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: #ecf0f1; /* soft white */
    text-decoration: none;
    font-weight: 500;
    border-radius: 8px;
    transition: background 0.3s, transform 0.2s;
}

.sidebar-nav .sidebar-link i {
    margin-right: 15px;
    font-size: 18px;
    transition: color 0.3s;
}

/* Hover effect */
.sidebar-nav .sidebar-link:hover {
    background-color: #34495e; /* slightly lighter */
    transform: translateX(5px);
}

.sidebar-nav .sidebar-link:hover i {
    color: #1abc9c; /* subtle accent on hover */
}

/* Active link */
.sidebar-nav .sidebar-link.active {
    background-color: #1abc9c;
    color: #fff;
}

/* Divider and small caps */
.sidebar-nav .list-divider {
    height: 1px;
    background: rgba(255,255,255,0.2);
    margin: 15px 0;
}

.sidebar-nav .nav-small-cap {
    color: rgba(255,255,255,0.7);
    font-size: 12px;
    text-transform: uppercase;
    padding: 10px 20px;
}

/* Scrollbar style */
.sidebar-nav::-webkit-scrollbar {
    width: 5px;
}
.sidebar-nav::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 3px;
}

/* Responsive collapse */
@media(max-width: 768px){
    .sidebar-nav {
        width: 60px;
    }
    .sidebar-nav .hide-menu {
        display: none;
    }
    .sidebar-nav:hover {
        width: 240px;
    }
}
</style>



<!-- Optional JS for feather icons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js"></script>
<script>
    feather.replace() // Activate feather icons
</script>



<!-- Sidebar navigation-->
<nav class="sidebar-nav">

    <ul id="sidebarnav">
    
        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="dashboard.php"
        aria-expanded="false"><i data-feather="home" class="feather-icon"></i><span
         class="hide-menu">Dashboard</span></a></li>

        <li class="list-divider"></li>

        <li class="nav-small-cap"><span class="hide-menu">Features</span></li>
                            
        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="register-student.php"
        aria-expanded="false"><i class="fas fa-user-plus"></i><span
        class="hide-menu">Register Student</span></a></li>

        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="view-students-acc.php"
        aria-expanded="false"><i class="fas fa-user-circle"></i><span
        class="hide-menu">Student Details</span></a></li>

        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="bookings.php"
        aria-expanded="false"><i class="fas fa-h-square"></i><span
        class="hide-menu">Book Hostel</span></a></li>

        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="manage-students.php"
        aria-expanded="false"><i class="fas fa-users"></i><span
        class="hide-menu">Hostel Students</span></a></li>

        <li class="sidebar-item"> <a class="sidebar-link sidebar-link" href="manage-rooms.php"
        aria-expanded="false"><i class="fas fa-bed"></i><span
        class="hide-menu">Manage Rooms</span></a></li>
    </ul>
</nav>
<!-- End Sidebar navigation -->