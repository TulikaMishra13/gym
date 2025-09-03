@extends('member.layouts.master')
@section('body')

<style>
.streak-badge {
    font-size: 14px;
    font-weight: bold;
    padding: 5px 12px;
    border-radius: 20px;
}

/* Custom button styles */
.btn-custom {
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s ease;
}

.btn-custom:hover {
    transform: scale(1.05);
}

/* Table look cleaner */
table th,
table td {
    vertical-align: middle;
    white-space: nowrap;
}
</style>

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <!-- <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Attendance Management</h4>
                </div>
                <div class="alert alert-success" id="alert">✔️ Sample success message</div>
            </div>
        </div> -->
        <!-- end page title -->

        <div class="row">
            <div class="col-12 mt-5">
                <div class="card">
                    <div class="card-header d-flex flex-wrap gap-3 justify-content-between align-items-center">

                        <!-- 🔍 Search Box -->
                        <div class="input-group input-group-sm" style="max-width: 330px;">
                            <input type="text" class="form-control form-control-sm" placeholder="Search by Name...">
                            <button class="btn btn-primary btn-sm" type="button">
                                 Search
                            </button>
                           
                        </div>
                       
                        <!-- 📊 Summary Report Filter -->
                        
                            <button class="btn btn-success btn-sm" type="button">
                                 Mark in
                            </button>
                       
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr no</th>
                                        <th>Student Name</th>
                                        <th>Date</th>
                                        <th>Check-In</th>
                                        <th>Check-Out</th>
                                        <th>Status</th>
                                       
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Sample Static Rows -->
                                    <tr>
                                        <td>1</td>
                                        <td>Rahul Sharma</td>
                                        <td>28 Aug, 2025</td>
                                        <td>09:05 AM</td>
                                        <td>05:30 PM</td>
                                        <td><span class="btn btn-success btn-sm ">Present</span></td>
                                       
                                        <td>28 Aug 2025, 09:00 AM</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Priya Mehta</td>
                                        <td>28 Aug, 2025</td>
                                        <td>09:45 AM</td>
                                        <td>05:00 PM</td>
                                        <td><span class="btn btn-warning btn-sm ">Late</span></td>
                                     
                                        <td>28 Aug 2025, 09:30 AM</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Amit Verma</td>
                                        <td>28 Aug, 2025</td>
                                        <td>--</td>
                                        <td>--</td>
                                        <td><span class="btn btn-danger btn-sm "> Absent</span></td>
                                       
                                        <td>28 Aug 2025, 08:50 AM</td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Pagination Placeholder -->
                            <div class="d-flex justify-content-end mt-3">
                                <nav>
                                    <ul class="pagination mb-0">
                                        <li class="page-item disabled"><a class="page-link">Prev</a></li>
                                        <li class="page-item active"><a class="page-link">1</a></li>
                                        <li class="page-item"><a class="page-link">2</a></li>
                                        <li class="page-item"><a class="page-link">3</a></li>
                                        <li class="page-item"><a class="page-link">Next</a></li>
                                    </ul>
                                </nav>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<script>
setTimeout(function() {
    let alertBox = document.getElementById("alert");
    if (alertBox) {
        alertBox.style.display = "none";
    }
}, 3000);
</script>
@endsection