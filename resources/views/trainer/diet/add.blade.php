@extends('trainer.layouts.master')
@section('body')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-md-8 mx-auto" style="margin-top: 20px;">
                <h4 class="fw-bold text-dark">🥗 Add New Diet Plan</h4>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="#" method="POST" class="diet-form" enctype="multipart/form-data">
                            <div class="row p-3">

                                <!-- Diet Title -->
                                <div class="col-md-12 mb-3">
                                    <label for="diet_title" class="form-label">Diet Plan Title <span class="text-danger">*</span></label>
                                    <input type="text" name="diet_title" class="form-control"
                                           placeholder="e.g., Weight Loss Plan, Muscle Gain Plan">
                                </div>

                                <!-- Member Name -->
                                <div class="col-md-6 mb-3">
                                    <label for="member_name" class="form-label">Member Name <span class="text-danger">*</span></label>
                                    <input type="text" name="member_name" class="form-control" placeholder="John Doe">
                                </div>

                                <!-- Duration -->
                                <div class="col-md-6 mb-3">
                                    <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                                    <input type="text" name="duration" class="form-control" placeholder="e.g., 30 Days">
                                </div>

                                <!-- Meal Type -->
                                <div class="col-md-6 mb-3">
                                    <label for="meal_type" class="form-label">Meal Type <span class="text-danger">*</span></label>
                                    <select name="meal_type" class="form-select">
                                        <option value="">-- Select --</option>
                                        <option value="Breakfast">Breakfast</option>
                                        <option value="Lunch">Lunch</option>
                                        <option value="Dinner">Dinner</option>
                                        <option value="Snacks">Snacks</option>
                                    </select>
                                </div>

                                <!-- Calories -->
                                <div class="col-md-6 mb-3">
                                    <label for="calories" class="form-label">Calories (Approx) <span class="text-danger">*</span></label>
                                    <input type="number" name="calories" class="form-control" placeholder="e.g., 1500">
                                </div>

                                <!-- Description -->
                                <div class="col-md-12 mb-3">
                                    <label for="description" class="form-label">Diet Description / Notes</label>
                                    <textarea name="description" cols="4" rows="4" class="form-control"
                                              placeholder="Add diet instructions, allowed foods, restrictions, etc."></textarea>
                                </div>

                            </div>
                            <div class="card-footer d-flex justify-content-end">
                                <button class="bg-color text-white border-0 px-4 py-2 rounded">
                                    Save Diet Plan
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
