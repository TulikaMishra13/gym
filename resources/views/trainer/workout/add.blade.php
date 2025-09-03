@extends('trainer.layouts.master')
@section('body')
<style>
    .badge {
        font-size: 12px;
        padding: 6px 10px;
        border-radius: 12px;
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
    }

    .form-section {
        border: 1px solid #e9ecef;
        padding: 16px;
        border-radius: 8px;
        background: #f8f9fa;
        margin-bottom: 20px;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }
</style>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold">💪 Workout Plan Management</h4>
                <a href="#" class="btn btn-primary">+ Add New Plan</a>
            </div>

            {{-- Workout Plan Form --}}
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Create Workout Plan</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Select Member</label>
                                <select class="form-select">
                                    <option>-- Select Member --</option>
                                    <option>John Doe</option>
                                    <option>Jane Smith</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Plan Title</label>
                                <input type="text" class="form-control" placeholder="e.g. Weight Loss - Phase 1">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Workout Type</label>
                                <select class="form-select">
                                    <option>Strength</option>
                                    <option>Cardio</option>
                                    <option>Endurance</option>
                                    <option>Mixed</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Upload File (PDF/Video)</label>
                                <input type="file" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Plan Duration</label>
                                <div class="d-flex gap-2">
                                    <input type="date" class="form-control">
                                    <input type="date" class="form-control">
                                </div>
                            </div>
                        </div>

                        {{-- Daily/Weekly Breakdown --}}
                        <div class="form-section mt-4">
                            <h6 class="fw-bold mb-3">📅 Daily / Weekly Breakdown</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Day</th>
                                            <th>Exercise</th>
                                            <th>Sets</th>
                                            <th>Reps</th>
                                            <th>Duration</th>
                                            <th>Intensity</th>
                                            <th>Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select class="form-select">
                                                    <option>Monday</option>
                                                    <option>Tuesday</option>
                                                    <option>Wednesday</option>
                                                    <option>Thursday</option>
                                                    <option>Friday</option>
                                                    <option>Saturday</option>
                                                    <option>Sunday</option>
                                                </select>
                                            </td>
                                            <td><input type="text" class="form-control" placeholder="Push-ups"></td>
                                            <td><input type="number" class="form-control" placeholder="3"></td>
                                            <td><input type="number" class="form-control" placeholder="12"></td>
                                            <td><input type="text" class="form-control" placeholder="30 min"></td>
                                            <td>
                                                <select class="form-select">
                                                    <option>Low</option>
                                                    <option>Medium</option>
                                                    <option>High</option>
                                                </select>
                                            </td>
                                            <td><input type="text" class="form-control" placeholder="Trainer tips"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-success">💾 Save Workout Plan</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
