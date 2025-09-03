@extends('admin.layouts.master')
@section('body')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-md-6 mx-auto" style="margin-top: 20px;">
                <h4 class="tw-mt-0 fw-bold tw-text-lg tw-text-neutral-700 ">Update Testimonials</h4>

                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ url('admin/testimonials/update') }}" method="POST" class="client-form" enctype="multipart/form-data">
                            @csrf
                            <div class="row p-3">
                                <!-- Name -->
                                <div class="col-md-12 mb-3">
                                    <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Name" value="{{ $testimonials->name }}"> 
                                    <input type="hidden" name="id"  value="{{ $testimonials->id }}"> 
                                    @error('name')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>

                                
                                <div class="col-md-12 mb-3">
                                    <label for="email" class="form-label"> Designation <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="" name="designation" placeholder="Enter Designation" value="{{ $testimonials->designation }}"> 
                                    @error('designation')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="" class="form-label">Description<span class="text-danger">*</span></label>
                                    <textarea name="description" cols="4" rows="5" class="form-control" id="">{{ $testimonials->description }}</textarea>
                                    @error('description')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div> 
                                
                                <div class="col-md-12 mb-3">
                                    <label for="" class="form-label">Image <span class="text-danger">*</span> <a href="{{ asset('uploads/testimonials/'.$testimonials->image) }}" class="text-danger fw-bold" target="_blank">(View Old Testimonials)</a></label>
                                    <input type="file"  name="image" class="form-control" >
                                    @error('image')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div> 
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Status<span class="text-danger">*</span></label>
                                    <select name="status" class="form-control" id="">
                                        <option value="1" <?= $testimonials->status == '1' ? 'selected' : ''; ?>>Active</option>
                                        <option value="0" <?= $testimonials->status == '0' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                    @error('banner') 
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>                             
                                
                                
                            </div>
                            <div class="card-footer d-flex justify-content-end">
                                <button class="bg-color text-white border-0" style="padding: 10px 25px;">
                                    Save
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