<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>trainer Panel</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="../assets/images/order 2.2.png" type="image/x-icon" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.1/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.1/dist/sweetalert2.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('assets/staff/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="master.style.css">
    <link rel="stylesheet" href="{{ asset('assets/staff/css/plugins.min.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/staff/css/kaiadmin.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/staff/css/demo.css')}}">

    <link rel="stylesheet" href="{{ asset('assets/staff/css/all.min.css') }}">

    <link rel="stylesheet" href="{{asset('assets/staff/css/demo.css') }}" />


    </script>

    <script>
        $(document).ready(function () {
            $('#example').DataTable();
        });
    </script>
    <style>
        .bg-color {
            background-color: rgb(53, 79, 142) !important;
            color: white !important;
            border-radius: .5rem;
            font-size: 13.45px;
            font-weight: 500;
            line-height: 20px;
            padding: 10px;
            border: none;
        }

        a:hover {
            color: white !important;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" data-background-color="white">
            <div class="sidebar-logo">
                <!-- Logo Header -->
                <div class="logo-header" data-background-color="white">

                    <a href="{{ url('/trainer/dashboard') }}" class="logo">
                        <img src="{{ asset('assets/staff/img/Generated_img.png') }}" alt="Admin logo" class="navbar-brand" height="100"
                            width="150">
                        <!-- <span class="fw-bold" style="font-size: 25px;font-weight:300px;">Clinic</span>  -->
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar">
                            <i class="gg-menu-right"></i>
                        </button>
                        <button class="btn btn-toggle sidenav-toggler">
                            <i class="gg-menu-left"></i>
                        </button>
                    </div>
                    <button class="topbar-toggler more">
                        <i class="gg-more-vertical-alt"></i>
                    </button>
                </div>
            </div>
            <div class="sidebar-wrapper scrollbar scrollbar-inner mt-3">
                <div class="card d-flex align-items-center flex-row p-1 border shadow-sm"
                    style="max-width:200px;margin-left:30px;border-radius:10px;">
                  
                         <img src="{{asset('assets/staff/img/chadengle.jpg') }}" alt="..." class="rounded-circle m-2"
                            width="30" height="30">
                           
                    <div class="p-1">
                        <span
                            class="mb-0 fw-bold text-dark">Trainer</span>
                        <small class="text-muted">Trainer@gamil.com</small>
                    </div>
                </div>

                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('/trainer/dashboard') }}" class="menuhover">
                                    <i class="fas fa-home"></i>
                                    <p>Dashboard</p>
                                </a>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/memberlist') }}" class="menuhover">
                                    <i class="fas fa-users"></i>
                                      <p>Members list</p>
                                </a>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/class') }}" class="menuhover">
                                    <i class="fas fa-user-tie"></i>
                                    <p>classes & schedule</p>
                                </a>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/workout') }}" class="menuhover">
                                    <i class="fas fa-dumbbell"></i>
                                    <p>Workout </p>
                                </a>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/diet') }}" class="menuhover">
                                  <i class="fas fa-utensils"></i>
                                    <p>Diet Plan</p>
                                </a>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/attendence/member') }}" class="menuhover">
                                    <i class="fas fa-calendar-check"></i>
                                    <p> Member Attendance </p>
                                </a>
                            </a>
                        </li>
                         <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/attendence') }}" class="menuhover">
                                   <i class="fas fa-calendar-check"></i>
                                    <p>Trainer Attendance </p>
                                </a>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/payment') }}" class="menuhover">
                                   <i class="fas fa-money-bill-wave"></i>
                                    <p>Payment & Sessions</p>
                                </a>
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('/admin/event') }}" class="menuhover">
                                    <i class="fas fa-calendar-alt"></i>
                                    <p>Upcoming Events</p>
                                </a>
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('/admin/contact') }}" class="menuhover">
                                    <i class="fas fa-comment-dots"></i>
                                    <p>Contacts</p>
                                </a>
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('admin/session') }}" class="menuhover">
                                    <i class="fas fa-credit-card"></i>
                                    <p>Session and Payment</p>
                                </a>
                            </a>
                        </li> -->
                        <!-- <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('/trainer/change-password') }}" class="menuhover">
                                    <i class="fas fa-eye"></i>
                                    <p>Change Password</p>
                                </a>
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('/trainer/profile') }}" class="menuhover">
                                    <i class="fas fa-user-edit"></i>
                                    <p>Update Profile</p>
                                </a>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <a href="{{ url('trainer/login') }}" class="menuhover">
                                    <i class="fas fa-power-off"></i>
                                    <p>Logout</p>
                                </a>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Sidebar -->
        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <!-- Logo Header -->
                    <div class="logo-header" data-background-color="white">

                        <a href="{{ url('/trainer/dashboard') }}" class="logo">
                            <img src="{{ asset('assets/images/new_logo2.png') }}" height="50" alt="Admin Logo"
                                class="navbar-brand" height="35">
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar">
                                <i class="gg-menu-right"></i>
                            </button>
                            <button class="btn btn-toggle sidenav-toggler">
                                <i class="gg-menu-left"></i>
                            </button>
                        </div>
                        <button class="topbar-toggler more">
                            <i class="gg-more-vertical-alt"></i>
                        </button>
                    </div>
                </div>
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <nav
                            class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                            <!-- <div class="input-group"> 
                                <div class="input-group-prepend">
                                    <button type="submit" class="btn btn-search pe-1"> 
                                        <i class="fa fa-search search-icon"></i>
                                    </button>
                                </div> 
                                <input type="text" placeholder="Search ..." class="form-control">
                            </div> -->
                        </nav>

                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                                    aria-expanded="false" aria-haspopup="true">
                                    <i class="fa fa-search"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-search animated fadeIn">
                                    <form class="navbar-left navbar-form nav-search">
                                        <div class="input-group">
                                            <input type="text" placeholder="Search ..." class="form-control">
                                        </div>
                                    </form>
                                </ul>
                            </li>
                           <li class="nav-item topbar-icon dropdown hidden-caret">
                                <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-bell"></i>
                                    <span class="notification"></span>
                                </a>
                                <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                                    <li>
                                        <div class="dropdown-title">
                                            new notification
                                        </div>
                                    </li>

                                    <li>
                                        <div class="notif-scroll scrollbar-outer">
                                            <div class="notif-center">
                                              
                                                    <a href="#">
                                                        <div class="notif-icon notif-primary">
                                                            <i class="fa fa-user-plus"></i>
                                                        </div>
                                                        <div class="notif-content">
                                                            <span class="block"></span>
                                                            <small style="font-size:10px;color:red;">
                                                                <i>1</i>
                                                            </small>
                                                        </div>
                                                    </a>
                                               
                                                    <p class="text-center">No notifications found.</p>
                                               ]
                                            </div>
                                        </div>
                                    </li>

                                    <li>
                                        <a class="see-all" href="{{ url('admin/notification') }}">
                                            See all notifications <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </li>




                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#"
                                    aria-expanded="false">
                                    <div class="avatar-sm">                                    
                                            <img src="{{asset('assets/staff/img/user.jpg') }}" alt="..."
                                                class="avatar-img rounded-circle">
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7"></span> <span class="fw-bold">

                                        </span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">      
                                                        <img src="{{asset('assets/staff/img/chadengle.jpg') }}"
                                                            alt="..." class="avatar-img rounded-circle">
                                                   
                                                </div>
                                                <div class="u-text">
                                                    <h4>Admin</h4>
                                                    <p class="text-muted">
                                                      trainer@gmail.com
                                                    </p>
                                                    <a href="{{ url('/trainer/login') }}"
                                                        class="btn btn-xs btn-secondary text-light btn-sm ">Logout</a>
                                                        <a href="{{ url('/trainer/login') }}"
                                                        class="btn btn-xs btn-secondary text-light btn-sm ">Edit</a>
                                                </div>
                                            </div>
                                        </li>

                                    </div>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!---------------------------------------End Navbar----------------------------------------->
            </div>