@extends('trainer.layouts.master')
@section('body')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-md-6 mx-auto" style="margin-top: 20px;">
                <h4 class="tw-mt-0 fw-bold tw-text-lg tw-text-neutral-700 ">Add New Course</h4>

                <div class="card shadow">   
                    <div class="card-body">
                        <form action="{{ url('admin/course/save') }}" method="POST" class="client-form" enctype="multipart/form-data">
                           
                            <div class="row p-3">
                                <div class="col-md-12 mb-4">
                                    <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter Title" value="{{ old('title') }}">
                                    
                                        <span class="text-danger">1</span>
                                   
                                </div>
                                
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id=""  name="name" value="{{ old('name') }}" placeholder="Enter Name">
                                   
                                        <span class="text-danger">2</span>
                                  
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id=""  name="designation" value="{{ old('designation') }}">
                                  
                                        <span class="text-danger">4</span>
                                   
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Price <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id=""  name="price" value="{{ old('price') }}">
                                   
                                        <span class="text-danger">3</span>
                                
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="5" cols="5"  id=""></textarea>
                                   
                                        <span class="text-danger">#</span>
                                  
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Teacher Image <span class="text-danger">*</span></label>
                                    <input type="file"  name="teacher_image" min="1" class="form-control" value="{{ old('teacher_image') }}">  
                                   
                                        <span class="text-danger">#</span>
                                   
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Banner<span class="text-danger">*</span></label>
                                    <input type="file"  name="banner" min="1" class="form-control" value="{{ old('banner') }}">  
                                  
                                        <span class="text-danger">#</span>
                                    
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