<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('student.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Student Portal</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('student.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

  <!-- Profile Section -->
  <div class="sidebar-heading">Profile & Settings</div>

  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProfile"
      aria-expanded="true" aria-controls="collapseProfile">
      <i class="fas fa-fw fa-user"></i>
      <span>Profile</span>
    </a>
    <div id="collapseProfile" class="collapse" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <a class="collapse-item" href="profile.html">View Profile</a>
        <a class="collapse-item" href="edit-profile.html">Edit Profile</a>
        <a class="collapse-item" href="change-password.html">Change Password</a>
      </div>
    </div>
  </li>
      <!-- Divider -->
    <hr class="sidebar-divider">
    <!-- Heading -->
    <div class="sidebar-heading">
        Academic
    </div>

    <!-- Classes -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-chalkboard"></i>
            <span>My Classes</span></a>
    </li>

    <!-- Attendance -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Attendance</span></a>
    </li>

    <!-- Assignments -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-book"></i>
            <span>Assignments</span></a>
    </li>

    <!-- Exams -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Exams & Results</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Communication
    </div>

    <!-- Messages -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-envelope"></i>
            <span>Messages</span></a>
    </li>

    <!-- Notices -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-bullhorn"></i>
            <span>Notices</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Other
    </div>

 

    <!-- Settings -->
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-cog"></i>
            <span>Settings</span></a>
    </li>



    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
