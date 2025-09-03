@extends('trainer.layouts.master')
@section('body')
<style>
    .attendance-table th,
    .attendance-table td {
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
                    <h3 class="fw-bold text-dark">Trainer Attendance</h3>
                    <p class="text-muted">Manage and track trainer attendance records</p>
                </div>

                {{-- 🔹 Action Buttons --}}
                <div class="row align-items-center mb-3">
                    <div class="col-12 col-md-6 mb-2 d-flex flex-wrap gap-2">
                        <a href="{{ url('trainer/attendence/add') }}"
                            class="bg-color text-white d-flex align-items-center px-3 py-2 rounded"
                            style="max-width: 250px;">
                            <i class="fas fa-plus me-1"></i>&nbsp;Add Attendance
                        </a>
                    </div>
                    <div class="col-12 col-md-6 d-flex flex-wrap justify-content-md-end gap-2">
                        <form class="d-flex gap-2" action="#" method="#">
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search Trainer..." style="max-width: 200px;">
                            <button type="submit" class="btn bg-color text-white">Filter</button>
                        </form>
                    </div>
                </div>

                {{-- ✅ Attendance List --}}
                <div class="card">
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 attendance-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Trainer Name</th>
                                        <th>Date</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Amit Sharma</td>
                                        <td>02-09-2025</td>
                                        <td>08:00 AM</td>
                                        <td>05:00 PM</td>
                                        <td><span class="badge bg-success">Present</span></td>
                                        <td>
                                            <a href="#" class="btn btn-info btn-sm">Edit</a>
                                            <a href="#" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Neha Verma</td>
                                        <td>02-09-2025</td>
                                        <td>—</td>
                                        <td>—</td>
                                        <td><span class="badge bg-danger">Absent</span></td>
                                        <td>
                                            <a href="#" class="btn btn-info btn-sm">Edit</a>
                                            <a href="#" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">No more attendance records found...</td>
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
setTimeout(function () {
    document.getElementById("alert").style.display = "none";
}, 3000);
</script>
@endsection
