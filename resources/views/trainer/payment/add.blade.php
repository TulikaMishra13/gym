@extends('admin.layouts.master')
@section('body')
<div class="container">
    <div class="page-inner">
        <div class="row justify-content-center">
            <div class="col-md-6 mx-auto" style="margin-top: 20px;">
                <h4 class="tw-mt-0 fw-bold tw-text-lg tw-text-neutral-700 ">Add New Blog</h4>

                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ url('admin/blogs/save') }}" method="POST" class="client-form" enctype="multipart/form-data">
                            @csrf
                            <div class="row p-3">
                                <div class="col-md-12 mb-4">
                                    <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter Title" value="{{ old('title') }}">
                                    @error('title')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>
                                
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Posted By <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id=""  name="posted_by" value="{{ old('posted_by') }}" placeholder="Enter  Posted By">
                                    @error('posted_by')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id=""  name="date" value="{{ old('date') }}">
                                    @error('date')
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Image <span class="text-danger">*</span></label>
                                    <input type="file"  name="image" min="1" class="form-control" value="{{ old('image') }}">  
                                    @error('image') 
                                        <span class="text-danger">{{ $message  }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="phone" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="5" cols="5"  id=""></textarea>
                                    @error('description')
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