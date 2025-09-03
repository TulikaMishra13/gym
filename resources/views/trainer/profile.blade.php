@extends('trainer.layouts.master')
@section('body')
<style>
    .profile-form {
        background: rgba(255, 255, 255, 0.85);
        border-radius: 16px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
        backdrop-filter: blur(7px);
        -webkit-backdrop-filter: blur(7px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #007bff;
    }
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #007bff;
    }
</style>

<div class="container py-5">
<div class="row">
    
    <div class="col-5 mx-auto">
       
        <!-- <div class="alert alert-success" id="alert">success</div>
       
        <div class="alert alert-danger" id="alert">session error</div> -->
      
    </div>
</div>
    <div class="row justify-content-center">
        
        <div class="col-md-8 col-lg-6 mt-4">
            <div class="profile-form p-4">
                <h4 class="text-center fw-bold mb-4">Update Your Profile</h4>

                <!-- Profile Avatar Preview -->
                <div class="text-center mb-4">
                   
                        <!-- <img src="{{ asset('uploads/profile/') }}" alt="Avatar" class="profile-avatar"> -->
                  
                        <img src="{{ asset('assets/staff/img/profile2.jpg') }}" alt="Avatar" class="profile-avatar">
                  
                </div>

                <form action="{{ url('admin/profile/update') }}" method="POST" enctype="multipart/form-data">
                

                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="" placeholder="Your full name">
                       
                            <small class="text-danger">message</small>
                       
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" readonly  value="" placeholder="">
                   
                            <small class="text-danger">message </small>
                     

                    <div class="mb-3">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" name="image" class="form-control">
                        
                            <small class="text-danger">message </small>
                      
                    </div>

                    <div class="d-grid mt-4 mb-4">
                        <button type="submit" class="btn btn-primary btn-block py-2 rounded-pill">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    setTimeout(() => {
        document.getElementById('alert').style.display = 'none';
    }, 3000);
</script>
@endsection