@extends('member.layouts.master')
@section('body')
<div class="page-content">
        <div class="container-fluid">

            <!-- ✅ Success Message -->
            <!-- <div class="alert alert-success" id="alert">✅ Membership renewed successfully!</div> -->

            <!-- 🔹 Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18"> Membership Plan</h4>
                    </div>
                </div>
            </div>

            <!-- 🔹 Current Membership Plan (Highlight Box) -->
            <!-- <div class="row mt-4">
                <div class="col-12">
                    <div class="alert alert-info d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Current Plan: <strong>Gold Membership</strong></h5>
                            <p class="mb-0">
                                Start Date: <strong>01 Aug 2025</strong> |
                                Expiry Date: <strong>31 Aug 2025</strong>
                            </p>
                        </div>
                        <div>
                            <a href="#" class="btn btn-success btn-sm">Renew</a>
                            <a href="#" class="btn btn-primary btn-sm">Upgrade</a>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- 🔹 Payment Reminder Notifications -->
            <!-- <div class="alert alert-warning">
                ⚠️ Your plan <strong>Gold Membership</strong> is expiring on <strong>31 Aug 2025</strong>.
                Please renew to continue uninterrupted services.
            </div>

            <div class="alert alert-danger">
                💳 Payment for <strong>Silver Membership</strong> is still <strong>Pending</strong>.
                Please complete your payment to activate membership.
            </div> -->

            <!-- 🔹 Membership Listing Table -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Membership Details</h5>
                            <!-- <a href="#" class="btn btn-success">Renew / Upgrade</a> -->
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Plan Name</th>
                                            <th>Start Date</th>
                                            <th>Expiry Date</th>
                                            <th>Status</th>
                                            <th>Payment Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Sample Row -->
                                        <tr>
                                            <td>1</td>
                                            <td>Gold Membership</td>
                                            <td>01 Aug 2025</td>
                                            <td>31 Aug 2025</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td><span class="badge bg-success">Paid</span></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        Renew
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#">1 Month</a></li>
                                                        <li><a class="dropdown-item" href="#">3 Months</a></li>
                                                        <li><a class="dropdown-item" href="#">6 Months</a></li>
                                                        <li><a class="dropdown-item" href="#">12 Months</a></li>
                                                    </ul>
                                                </div>
                                                <a href="#" class="btn btn-info btn-sm">Upgrade</a>
                                                <a href="#" class="btn btn-secondary btn-sm">Invoice</a>
                                            </td>
                                        </tr>

                                        <!-- Another Row -->
                                        <tr>
                                            <td>2</td>
                                            <td>Silver Membership</td>
                                            <td>01 May 2025</td>
                                            <td>31 Jul 2025</td>
                                            <td><span class="badge bg-danger">Expired</span></td>
                                            <td><span class="badge bg-danger">Pending</span></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                                        data-bs-toggle="dropdown">
                                                        Renew
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#">1 Month</a></li>
                                                        <li><a class="dropdown-item" href="#">3 Months</a></li>
                                                        <li><a class="dropdown-item" href="#">6 Months</a></li>
                                                        <li><a class="dropdown-item" href="#">12 Months</a></li>
                                                    </ul>
                                                </div>
                                                <a href="#" class="btn btn-info btn-sm">Upgrade</a>
                                                <a href="#" class="btn btn-secondary btn-sm">Invoice</a>
                                            </td>
                                        </tr>

                                        <!-- No Membership -->
                                        <tr>
                                            <td colspan="7" class="text-center py-4">No Membership Found</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Auto-hide success alerts -->
    <script>
        setTimeout(function () {
            let alertBox = document.getElementById("alert");
            if (alertBox) alertBox.style.display = "none";
        }, 3000);
    </script>
    @endsection