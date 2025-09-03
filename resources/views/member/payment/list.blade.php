@extends('member.layouts.master')
@section('body')
<div class="page-content">
    <div class="container-fluid">

        <!-- 🔹 Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Payments & Invoices</h4>
                </div>
            </div>
        </div>

        <!-- 🔹 Payment History Table -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Payment History</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Payment Mode</th>
                                        <th>Invoice</th>
                                        <th>Refund Status</th>
                                        <th>Auto-Renewal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Sample Row -->
                                    <tr>
                                        <td>1</td>
                                        <td>05 Aug 2025</td>
                                        <td>Gold Membership</td>
                                        <td>₹1,200</td>
                                        <td><span class="badge bg-primary">Razorpay</span></td>
                                        <td>
                                            <a href="#" class="btn btn-secondary btn-sm">
                                                Download PDF
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">No Refund</span>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" checked>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Another Row -->
                                    <tr>
                                        <td>2</td>
                                        <td>20 Jul 2025</td>
                                        <td>Silver Membership</td>
                                        <td>₹800</td>
                                        <td><span class="badge bg-info">PayPal</span></td>
                                        <td>
                                            <a href="#" class="btn btn-secondary btn-sm">
                                                Download PDF
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">Refund Requested</span>
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- No Payments -->
                                    <tr>
                                        <td colspan="8" class="text-center py-4">No Payment Records Found</td>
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
@endsection
