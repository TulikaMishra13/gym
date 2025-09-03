@extends('trainer.layouts.master')
@section('body')
<style>
/* Table responsive column widths */
.schedule-table th,
.schedule-table td {
    white-space: nowrap;
    padding: 10px;
}

/* Pagination Styling */
.pagination>li>a,
.pagination>li>span {
    border-radius: 4px !important;
    margin: 0 2px;
    color: #777;
    border-color: #ddd;
}

ul.pagination {
    display: flex;
    justify-content: center;
    gap: .25rem;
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

.badge {
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 12px;
}
</style>

<div class="container">
    <div class="page-inner">
        <!-- {{-- ✅ Success Message --}}
        <div class="alert alert-success" id="alert"> Schedule updated successfully! </div> -->

        <div class="row">
            <div class="col-md-12">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark"> Schedule & Classes</h3>
                    <p class="text-muted">Manage your upcoming classes and sessions</p>
                </div>

                {{-- 🔹 Action Buttons --}}
                <div class="row align-items-center mb-3">
                    <div class="col-12 col-md-6 d-flex flex-wrap gap-2">
                        <a href="{{ url('trainer/class/add') }}"
                           class="bg-color text-white d-flex align-items-center px-3 py-2 rounded w-100 w-md-auto"
                           style="max-width: 200px;">
                            <i class="fas fa-plus me-1"></i>&nbsp;Add New Class
                        </a>
                        <!-- <a href="{{ url('trainer/schedule/export') }}"
                           class="bg-success text-white d-flex align-items-center px-3 py-2 rounded w-100 w-md-auto"
                           style="max-width: 200px;">
                            <i class="fas fa-download me-1"></i>&nbsp;Export Schedule
                        </a> -->
                    </div>

                    <div class="col-12 col-md-6 d-flex flex-wrap justify-content-md-end gap-2">
                        <form class="d-flex gap-2" action="{{ url('trainer/class') }}" method="GET">
                            <input type="date" name="date" class="form-control" value="{{ request('date') }}"
                                style="max-width: 200px;">
                            <button type="submit" class="btn bg-color text-white">Filter</button>
                        </form>
                    </div>
                </div>

                {{-- 🔹 Schedule Table --}}
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle schedule-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Class Name</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Duration</th>
                                     
                                        <th>Members Enrolled</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Example Row --}}
                                    <tr>
                                        <td>1</td>
                                        <td>Strength Training</td>
                                        <td>2025-09-05</td>
                                        <td>07:00 AM</td>
                                        <td>1 Hour</td>
                                      
                                        <td>10 Members</td>
                                        <td><span class="badge bg-success">Upcoming</span></td>
                                        <td>
                                            <a href="{{ url('trainer/class/view/1') }}" 
                                               class="btn btn-sm btn-info">View</a>
                                            <a href="{{ url('trainer/class/edit/1') }}" 
                                               class="btn btn-sm btn-warning">Edit</a>
                                            <a href="{{ url('trainer/class/delete/1') }}" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure want to cancel this class?')">Cancel</a>
                                        </td>
                                    </tr>

                                 
                                    <tr>
                                        <td colspan="9" class="text-center py-4">No classes scheduled</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                     
                        <div class="mt-3">
                           
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
setTimeout(function() {
    document.getElementById("alert").style.display = "none";
}, 3000);
</script>
@endsection
