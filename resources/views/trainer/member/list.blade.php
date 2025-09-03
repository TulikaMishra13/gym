@extends('trainer.layouts.master')
@section('body')
<style>
    /* Table column widths for larger screens */
    @media (min-width: 992px) {
        .clients-table td:nth-child(2),
        .clients-table td:nth-child(3),
        .clients-table td:nth-child(4),
        .clients-table td:nth-child(5) {
            width: 150px;
            white-space: nowrap;
        }
    }

    /* Mobile stacked table */
    @media (max-width: 768px) {
        .clients-table thead {
            display: none;
        }

        .clients-table tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: .5rem;
            padding: .75rem;
        }

        .clients-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .5rem .75rem;
            border: none;
            border-bottom: 1px dashed #eee;
        }

        .clients-table tbody td:last-child {
            border-bottom: none;
        }

        .clients-table tbody td::before {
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
                <h3 class="fw-bold mb-1">Members</h3>
                <p class="text-muted mb-0">List of Members</p>
            </div>
            <form class="d-flex gap-2" action="#" method="GET">
                <input type="text" name="search" class="form-control form-control-sm"
                    value="{{ request('search') }}" placeholder="🔍 Search..."
                    style="max-width: 220px;">
                <button type="submit" class="btn bg-color text-white btn-sm px-3">Filter</button>
            </form>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 clients-table">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age / Gender</th>
                                <th>Contact No.</th>
                                <th>Membership Plan</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="ID">1</td>
                                <td data-label="Name">John Doe</td>
                                <td data-label="Age / Gender">25 / Male</td>
                                <td data-label="Contact No.">1239843894</td>
                                <td data-label="Membership Plan">Gold</td>
                                <td data-label="Start Date">01/09/2025</td>
                                <td data-label="End Date">01/12/2025</td>
                                <td data-label="Status">
                                    <span class="badge bg-success">Active</span>
                                </td>
                                <td data-label="Actions" class="text-center">
                                    <div class="d-flex justify-content-center flex-wrap gap-2">
                                        <a href="{{ url('trainer/course/edit/') }}"
                                            class="btn btn-info btn-sm">Edit</a>
                                        <a href="{{ url('trainer/course/delete/') }}"
                                            onclick="return confirm('Are you sure want to delete this course?')"
                                            class="btn btn-danger btn-sm">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No entries found</td>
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
