@extends('admin.master_layout.index')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admin Dashboard</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

    <!-- Summary Cards Row -->
    <div class="row">

        <!-- Total Students -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">1,245</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Teachers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">85</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Courses -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Active Courses</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">32</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Leave Requests -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Requests</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">12</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-envelope-open-text fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
     <div class="row"> <!-- Area Chart -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4"> <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Attendance Overview</h6>
                        <div class="dropdown no-arrow"> <a class="dropdown-toggle" href="#" role="button"
                                id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i
                                    class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i> </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Dropdown Header:</div> <a class="dropdown-item"
                                    href="#">Action</a> <a class="dropdown-item" href="#">Another action</a>
                                <div class="dropdown-divider"></div> <a class="dropdown-item" href="#">Something else
                                    here</a>
                            </div>
                        </div>
                    </div> <!-- Card Body -->
                    <div class="card-body">
                        <div class="chart-area"> <canvas id="myAreaChart"></canvas> </div>
                    </div>
                </div>
            </div> <!-- Pie Chart -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4"> <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Course Distribution</h6>
                        <div class="dropdown no-arrow"> <a class="dropdown-toggle" href="#" role="button"
                                id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i
                                    class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i> </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Dropdown Header:</div> <a class="dropdown-item"
                                    href="#">Action</a> <a class="dropdown-item" href="#">Another action</a>
                                <div class="dropdown-divider"></div> <a class="dropdown-item" href="#">Something
                                    else here</a>
                            </div>
                        </div>
                    </div> <!-- Card Body -->
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2"> <canvas id="myPieChart"></canvas> </div>
                            <div class="mt-4 text-center small">
                        <span class="mr-2"><i class="fas fa-circle text-primary"></i> Science</span>
                        <span class="mr-2"><i class="fas fa-circle text-success"></i> Arts</span>
                        <span class="mr-2"><i class="fas fa-circle text-info"></i> Commerce</span>
                    </div>
                    </div>
                </div>
            </div>
        </div>


    <!-- Project Progress Row -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <!-- Recent Activities -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activities</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">New student <strong>Ali Khan</strong> enrolled in “Web Development”.</li>
                        <li class="list-group-item">Teacher <strong>Sarah Ahmed</strong> added new assignment for “Math 101”.</li>
                        <li class="list-group-item">Attendance report generated for October.</li>
                        <li class="list-group-item">New course “AI Basics” created by Admin.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Notices -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Announcements</h6>
                </div>
                <div class="card-body">
                    <p><strong>⚠️ Midterm exams</strong> will start from <b>Nov 1st, 2025</b>.</p>
                    <p><strong>📢 New Attendance Policy:</strong> Students must maintain 75% attendance.</p>
                    <p><strong>🧾 Reminder:</strong> Submit your course reports by end of this week.</p>
                    <p class="mb-0 text-muted">Stay updated with latest announcements.</p>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
