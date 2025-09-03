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

    .workout-form label {
        font-weight: 600;
        margin-bottom: 4px;
    }

    .workout-form .form-control,
    .workout-form .form-select {
        margin-bottom: 12px;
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
                    <h3 class="fw-bold text-dark"> Workout</h3>
                    <p class="text-muted">Assigned Workout Plans</p>
                </div>

                {{-- 🔹 Action Buttons --}}
                   <!-- Top Controls -->
                <div class="row align-items-center mb-3">
                    <div class="col-12 col-md-6 mb-2 d-flex flex-wrap gap-2">
                        <a href="{{ url('trainer/workout/add') }}"
                            class="bg-color text-white d-flex align-items-center px-3 py-2 rounded"
                            style="max-width: 250px;">
                            <i class="fas fa-plus me-1"></i>&nbsp;Add workout List
                        </a>
                    </div>
                    <div class="col-12 col-md-6 d-flex flex-wrap justify-content-md-end gap-2">
                        <form class="d-flex gap-2" action="#" method="GET">
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Search..." style="max-width: 200px;">
                            <button type="submit" class="btn bg-color text-white">Filter</button>
                        </form>
                    </div>
                </div>
  
                {{-- ✅ Workout Plans List --}}
                <div class="card">
                 
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 clients-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Member</th>
                                        <th>Plan Title</th>
                                        <th>Workout Type</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>John Doe</td>
                                        <td>Weight Loss - Phase 1</td>
                                        <td>Cardio</td>
                                        <td>01-09-2025 → 30-09-2025</td>
                                        <td><span class="badge bg-success">Active</span></td>
                                        <td>01-09-2025</td>
                                        <td>
                                            <a href="{{ url('trainer/workout/edit/1') }}" class="btn btn-info btn-sm">Edit</a>
                                            <a href="{{ url('trainer/workout/delete/1') }}" class="btn btn-danger btn-sm" onclick="return confirm('Delete this plan?')">Delete</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">No workout plans found</td>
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
