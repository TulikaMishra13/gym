@extends('trainer.layouts.master')
@section('body')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-md-6 mx-auto" style="margin-top: 20px;">
                <h4 class="fw-bold text-dark">Add Trainer Attendance</h4>

                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ url('trainer/attendance/save') }}" method="POST" class="attendance-form">
                            @csrf
                            <div class="row p-3">

                                <!-- Trainer Name -->
                                <div class="col-md-12 mb-4">
                                    <label for="trainer_name" class="form-label">Trainer Name <span class="text-danger">*</span></label>
                                    <input type="text" name="trainer_name" class="form-control" 
                                           placeholder="Enter Trainer Name" value="{{ old('trainer_name') }}">
                                    @error('trainer_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Date -->
                                <div class="col-md-12 mb-4">
                                    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control" value="{{ old('date') }}">
                                    @error('date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Check-in -->
                                <div class="col-md-12 mb-4">
                                    <label for="check_in" class="form-label">Check-in Time</label>
                                    <input type="time" name="check_in" class="form-control" value="{{ old('check_in') }}">
                                    @error('check_in')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Check-out -->
                                <div class="col-md-12 mb-4">
                                    <label for="check_out" class="form-label">Check-out Time</label>
                                    <input type="time" name="check_out" class="form-control" value="{{ old('check_out') }}">
                                    @error('check_out')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="col-md-12 mb-4">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select">
                                        <option value="">-- Select Status --</option>
                                        <option value="Present" {{ old('status')=='Present' ? 'selected' : '' }}>Present</option>
                                        <option value="Absent" {{ old('status')=='Absent' ? 'selected' : '' }}>Absent</option>
                                        <option value="Late" {{ old('status')=='Late' ? 'selected' : '' }}>Late</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Remarks -->
                                <div class="col-md-12 mb-4">
                                    <label for="remarks" class="form-label">Remarks (optional)</label>
                                    <textarea name="remarks" class="form-control" rows="3" placeholder="Enter remarks...">{{ old('remarks') }}</textarea>
                                    @error('remarks')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-end">
                                <button class="bg-color text-white border-0" style="padding: 10px 25px;">
                                    Save Attendance
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
