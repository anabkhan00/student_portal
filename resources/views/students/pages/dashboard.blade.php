@extends('students.master_layout.index')
@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Student Dashboard</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Download Report
        </a>
    </div>

    <!-- Top Summary Cards -->
    <div class="row">

        <!-- Total Subjects -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Enrolled Subjects</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">6</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Attendance Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">95%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GPA / Average Grade -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Current GPA</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">3.8</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Assignments -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Assignments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">2</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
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
                        <h6 class="m-0 font-weight-bold text-primary">Performance Overview</h6>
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
                        <h6 class="m-0 font-weight-bold text-primary">Subject Progress</h6>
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
                        <span class="mr-2"><i class="fas fa-circle text-primary"></i> Mathematics</span>
                        <span class="mr-2"><i class="fas fa-circle text-success"></i> English</span>
                        <span class="mr-2"><i class="fas fa-circle text-info"></i> Science</span>
                    </div>
                    </div>
                </div>
            </div>
        </div>


    <!-- Announcements & To-Do -->
    <div class="row">

        <!-- Announcements -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Announcements</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item">📢 Mid-term results will be announced next week.</li>
                        <li class="list-group-item">🧾 New assignment uploaded for Computer Science.</li>
                        <li class="list-group-item">🎓 Workshop on Career Counseling on Friday.</li>
                        <li class="list-group-item">📅 Sports Week starts from 25th October.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- To-Do List -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">To-Do List</h6>
                </div>
                <div class="card-body">
                    <h4 class="small font-weight-bold">Complete Math Assignment <span class="float-right">60%</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 60%"></div>
                    </div>
                    <h4 class="small font-weight-bold">Revise Chemistry Notes <span class="float-right">30%</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 30%"></div>
                    </div>
                    <h4 class="small font-weight-bold">Prepare for Physics Quiz <span class="float-right">90%</span></h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 90%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
