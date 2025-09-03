@extends('member.layouts.master')
@section('body')
<div class="page-content">
    <div class="container-fluid">
        <h4 class="mb-4">⚙️ Account Settings</h4>
        <div class="row">

            <!-- Profile Settings -->
            <div class="col-md-3 col-sm-6 mb-4">
                <a href="{{ url('member/profile') }}" class="text-decoration-none">
                    <div class="card shadow-sm rounded-3 text-center p-3 h-100">
                        <div class="card-body">
                            <div class="mb-2 fs-1">👤</div>
                            <h6 class="mb-0">Profile Settings</h6>
                            <small class="text-muted">Update name, email, phone</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Change Password -->
            <div class="col-md-3 col-sm-6 mb-4">
                <a href="{{ url('member/settings/password') }}" class="text-decoration-none">
                    <div class="card shadow-sm rounded-3 text-center p-3 h-100">
                        <div class="card-body">
                            <div class="mb-2 fs-1">🔑</div>
                            <h6 class="mb-0">Change Password</h6>
                            <small class="text-muted">Secure your account</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Notifications -->
            <div class="col-md-3 col-sm-6 mb-4">
                <a href="{{ url('member/settings/notifications') }}" class="text-decoration-none">
                    <div class="card shadow-sm rounded-3 text-center p-3 h-100">
                        <div class="card-body">
                            <div class="mb-2 fs-1">🔔</div>
                            <h6 class="mb-0">Notifications</h6>
                            <small class="text-muted">Email & SMS alerts</small>
                        </div>
                    </div>
                </a>
            </div>

      

        </div>
    </div>
</div>
@endsection
