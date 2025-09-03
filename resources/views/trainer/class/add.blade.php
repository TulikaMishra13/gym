@extends('trainer.layouts.master')
@section('body')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-md-8 mx-auto" style="margin-top: 20px;">
                <h4 class="fw-bold text-dark">➕ Add New Class / Session</h4>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="#" method="POST" class="class-form" enctype="multipart/form-data">
                           
                            <div class="row p-3">

                                <!-- Class Name -->
                                <div class="col-md-12 mb-3">
                                    <label for="class_name" class="form-label">Class Name <span class="text-danger">*</span></label>
                                    <input type="text" name="class_name" class="form-control"
                                           placeholder="e.g., Strength Training, Yoga">
                                    <span class="text-danger"></span>
                                </div>

                                <!-- Date -->
                                <div class="col-md-6 mb-3">
                                    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control">
                                    <span class="text-danger"></span>
                                </div>

                                <!-- Time -->
                                <div class="col-md-6 mb-3">
                                    <label for="time" class="form-label">Start Time <span class="text-danger">*</span></label>
                                    <input type="time" name="time" class="form-control">
                                    <span class="text-danger"></span>
                                </div>

                                <!-- Duration -->
                                <div class="col-md-6 mb-3">
                                    <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                                    <input type="text" name="duration" class="form-control" placeholder="e.g., 1 Hour">
                                    <span class="text-danger"></span>
                                </div>

                                <!-- Location -->
                                <div class="col-md-6 mb-3">
                                    <label for="member" class="form-label">Members Enrolled <span class="text-danger">*</span></label>
                                    <input type="text" name="member" class="form-control" placeholder="10 Members">
                                    <span class="text-danger"></span>
                                </div>
                                <!-- Notes -->
                                <div class="col-md-12 mb-3">
                                    <label for="notes" class="form-label">Notes / Description</label>
                                    <textarea name="notes" cols="4" rows="4" class="form-control" placeholder="Add instructions, requirements, etc."></textarea>
                                    <span class="text-danger"></span>
                                </div>

                            </div>
                            <div class="card-footer d-flex justify-content-end">
                                <button class="bg-color text-white border-0" style="padding: 10px 25px;">
                                    Save Class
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
