@extends('member.layouts.master')
@section('body')
<div class="page-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <!-- 🔹 Profile Card -->
            <div class="col-md-6">
                <div class="card shadow rounded-3">
                    <div class="card-body text-center p-4">

                        <!-- Profile Image -->
                        <img src="{{asset('assets/member/images/users/avatar-10.jpg')}}" class="rounded-circle border mb-3" alt="User" height="80px" width="80px">

                        <!-- Name -->
                        <h4 class="mb-1">John Doe</h4>

                        <!-- Email -->
                        <p class="text-muted mb-2">johndoe@gmail.com</p>

                        <!-- Membership -->
                        <span class="badge bg-success mb-3">Gold Member</span>

                        <!-- Divider -->
                        <hr>

                        <!-- Profile Details -->
                        <div class="text-start px-3">
                            <p><strong>Phone:</strong> +91 9876543210</p>
                            <p><strong>Joined:</strong> 15 March 2024</p>
                            <p><strong>Expiry:</strong> 15 March 2025</p>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <a href="{{url('member/profile/edit')}}" class="btn btn-primary btn-sm px-4">Edit Profile</a>
                            <a href="{{url('member')}}" class="btn btn-outline-danger btn-sm px-4">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
