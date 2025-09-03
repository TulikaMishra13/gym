@extends('trainer.layouts.master')
@section('body')
<style>
.clients-table th,
.clients-table td {
    white-space: nowrap;
    vertical-align: middle;
}

.badge {
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 12px;
}
</style>

<div class="container">
    <div class="page-inner">

        {{-- ✅ Success Message --}}
        @if(session('success'))
        <div class="alert alert-success" id="alert">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark"> Payments List</h3>
                    <p class="text-muted">View payment history of your assigned members</p>
                </div>

                {{-- 🔹 Filter & Search --}}
                <div class="row align-items-center mb-3">
                    <div class="col-12 col-md-6 mb-2">
                       
                    </div>
                    <div class="col-12 col-md-6 d-flex justify-content-md-end">
                        <form class="d-flex gap-2" action="#" method="GET">
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search Member..." style="max-width: 200px;">
                            <button type="submit" class="btn bg-color text-white">Search</button>
                        </form>
                    </div>

                </div>

                {{-- ✅ Payments List --}}
                <div class="card">
                   
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 clients-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Member</th>
                                        <th>Plan / Session</th>
                                        <th>Amount (₹)</th>
                                        <th>Payment Date</th>
                                        <th>Status</th>
                                        <th>Mode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Rahul Sharma</td>
                                        <td>Personal Training - Sept</td>
                                        <td>₹2,500</td>
                                        <td>01-09-2025</td>
                                        <td><span class="badge bg-success">Paid</span></td>
                                        <td>UPI</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Pooja Singh</td>
                                        <td>Yoga Session Package</td>
                                        <td>₹1,200</td>
                                        <td>28-08-2025</td>
                                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                                        <td>Card</td>
                                    </tr>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">No payment records found...</td>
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

<script>
setTimeout(function() {
    let alertBox = document.getElementById("alert");
    if (alertBox) {
        alertBox.style.display = "none";
    }
}, 3000);
</script>
@endsection