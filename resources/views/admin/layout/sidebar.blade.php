<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="admin-dashboard.html">
    <div class="sidebar-brand-icon rotate-n-15">
      <i class="fas fa-user-shield"></i>
    </div>
    <div class="sidebar-brand-text mx-3">Admin Portal</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Dashboard -->
  <li class="nav-item active">
    <a class="nav-link" href="admin-dashboard.html">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Management
  </div>

  <!-- Teachers Management -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTeachers"
      aria-expanded="true" aria-controls="collapseTeachers">
      <i class="fas fa-fw fa-chalkboard-teacher"></i>
      <span>Teachers</span>
    </a>
    <div id="collapseTeachers" class="collapse" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <a class="collapse-item" href="add-teacher.html">Add Teacher</a>
        <a class="collapse-item" href="view-teachers.html">View Teachers</a>
      </div>
    </div>
  </li>

  <!-- Students Management -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseStudents"
      aria-expanded="true" aria-controls="collapseStudents">
      <i class="fas fa-fw fa-user-graduate"></i>
      <span>Students</span>
    </a>
    <div id="collapseStudents" class="collapse" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <a class="collapse-item" href="add-student.html">Add Student</a>
        <a class="collapse-item" href="view-students.html">View Students</a>
      </div>
    </div>
  </li>

  <!-- Classes Management -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseClasses"
      aria-expanded="true" aria-controls="collapseClasses">
      <i class="fas fa-fw fa-school"></i>
      <span>Classes</span>
    </a>
    <div id="collapseClasses" class="collapse" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <a class="collapse-item" href="add-class.html">Add Class</a>
        <a class="collapse-item" href="manage-classes.html">Manage Classes</a>
      </div>
    </div>
  </li>

  <!-- Subjects -->
  <li class="nav-item">
    <a class="nav-link" href="subjects.html">
      <i class="fas fa-fw fa-book"></i>
      <span>Subjects</span></a>
  </li>

  <!-- Attendance -->
  <li class="nav-item">
    <a class="nav-link" href="attendance.html">
      <i class="fas fa-fw fa-calendar-check"></i>
      <span>Attendance</span></a>
  </li>

  <!-- Exams & Results -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseExams"
      aria-expanded="true" aria-controls="collapseExams">
      <i class="fas fa-fw fa-file-alt"></i>
      <span>Exams & Results</span>
    </a>
    <div id="collapseExams" class="collapse" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <a class="collapse-item" href="exam-schedule.html">Exam Schedule</a>
        <a class="collapse-item" href="results.html">Results</a>
      </div>
    </div>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Communication
  </div>

  <!-- Notices -->
  <li class="nav-item">
    <a class="nav-link" href="notices.html">
      <i class="fas fa-fw fa-bullhorn"></i>
      <span>Notices</span></a>
  </li>

  <!-- Messages -->
  <li class="nav-item">
    <a class="nav-link" href="messages.html">
      <i class="fas fa-fw fa-envelope"></i>
      <span>Messages</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">
    Reports & Settings
  </div>

  <!-- Reports -->
  <li class="nav-item">
    <a class="nav-link" href="reports.html">
      <i class="fas fa-fw fa-chart-line"></i>
      <span>Reports</span></a>
  </li>

  <!-- Settings -->
  <li class="nav-item">
    <a class="nav-link" href="settings.html">
      <i class="fas fa-fw fa-cogs"></i>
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
