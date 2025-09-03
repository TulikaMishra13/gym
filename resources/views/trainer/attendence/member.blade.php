@extends('trainer.layouts.master')
@section('body')
<style>
/* Table column widths for larger screens */
@media (min-width: 992px) {

    .attendance-table td:nth-child(2),
    .attendance-table td:nth-child(3),
    .attendance-table td:nth-child(4),
    .attendance-table td:nth-child(5) {
        width: 150px;
        white-space: nowrap;
    }
}

/* Mobile stacked table */
@media (max-width: 768px) {
    .attendance-table thead {
        display: none;
    }

    .attendance-table tbody tr {
        display: block;
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
        border-radius: .5rem;
        padding: .75rem;
    }

    .attendance-table tbody td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .5rem .75rem;
        border: none;
        border-bottom: 1px dashed #eee;
    }

    .attendance-table tbody td:last-child {
        border-bottom: none;
    }

    .attendance-table tbody td::before {
        content: attr(data-label);
        font-weight: 600;
        color: #354f8e;
    }
}

/* Pagination styling */
.pagination>li>a,
.pagination>li>span {
    border-radius: 4px !important;
    margin: 0 2px;
    color: #777;
    border-color: #ddd;
}

ul.pagination {
    display: flex;
    flex-wrap: nowrap;
    justify-content: center;
    gap: .25rem;
    margin-left: 50px !important;
}

ul.pagination .page-link {
    padding: .375rem .75rem;
    font-size: .875rem;
    border: 1px solid #dde2e6;
}

ul.pagination .active>.page-link {
    background: rgb(53, 79, 142) !important;
    border-color: rgb(53, 79, 142) !important;
    color: #fff;
}
</style>

<div class="container">
    <div class="page-inner">

        {{-- ✅ Success Message --}}
        @if (session('success'))
        <div class="alert alert-success" id="alert">{{ session('success') }}</div>
        @endif

        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1"> Attendance Records</h3>
                <p class="text-muted mb-0">Member-wise attendance details</p>
            </div>
            <div class="col-12 col-md-6 d-flex justify-content-md-end">
                <form class="d-flex gap-2" action="#" method="GET">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Search Member..." style="max-width: 200px;">
                    <button type="submit" class="btn bg-color text-white">Search</button>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 attendance-table">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Member Name</th>
                                <th>Date</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="ID">1</td>
                                <td data-label="Member Name">John Doe</td>
                                <td data-label="Date">02/09/2025</td>
                                <td data-label="Check-in">07:30 AM</td>
                                <td data-label="Check-out">09:00 AM</td>
                                <td data-label="Status">
                                    <span class="badge bg-success">Present</span>
                                </td>
                            </tr>
                            <tr>
                                <td data-label="ID">2</td>
                                <td data-label="Member Name">Jane Smith</td>
                                <td data-label="Date">02/09/2025</td>
                                <td data-label="Check-in">—</td>
                                <td data-label="Check-out">—</td>
                                <td data-label="Status">
                                    <span class="badge bg-danger">Absent</span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No attendance records found</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
setTimeout(function() {
    let alertBox = document.getElementById("alert");
    if (alertBox) alertBox.style.display = "none";
}, 3000);
</script>
@endsection