@extends('member.layouts.master')
@section('body')
<div class="page-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <!-- 🔹 Edit Profile Card -->
            <div class="col-md-6">
                <div class="card shadow rounded-3">
                    <div class="card-body p-4">
                        <h4 class="mb-3 text-center">Edit Profile</h4>
                        <hr>

                        <!-- ✅ Edit Profile Form -->
                        <form action="#" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Profile Image Upload -->
                            <div class="text-center mb-4">
                                <img src="{{asset('assets/member/images/users/avatar-10.jpg')}}" class="rounded-circle border mb-2" id="previewImg" alt="User" height="80px" width="80px">
                                <div>
                                    <input type="file" class="form-control mt-2" name="profile_image" accept="image/*" onchange="previewImage(event)">
                                </div>
                            </div>

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" value="John Doe" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="johndoe@gmail.com" required>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="+91 9876543210" required>
                            </div>

                            <!-- Membership (Readonly) -->
                            <div class="mb-3">
                                <label class="form-label">Membership</label>
                                <input type="text" class="form-control" value="Gold Member" readonly>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between">
                                <a href="{{ url('member/profile') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Preview uploaded image -->
<script>
    function previewImage(event) {
        let reader = new FileReader();
        reader.onload = function(){
            let output = document.getElementById('previewImg');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
