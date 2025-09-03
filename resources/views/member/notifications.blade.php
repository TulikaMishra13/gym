@extends('member.layouts.master')
@section('body')
<div class="page-content">
    <div class="container-fluid">
        <div class="container">

            <!-- 🔹 Success Message -->
            <div class="alert alert-success" id="alert">
                ✅ Notification action completed successfully!
            </div>

            <!-- 🔹 Page Title -->
            <h3 class="mb-3">My Notifications</h3>
            <hr>

            <!-- 🔹 Notification Card 1 -->
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title mb-1">
                        Your payment for Gold Membership was successful 🎉
                    </h6>

                    <p class="mb-1 text-muted">
                        <small>Payment ID: PAY123456789</small>
                    </p>

                    <p class="mb-1">
                        <small class="text-secondary">
                            <i>2 hours ago</i>
                        </small>
                    </p>

                    <span class="badge bg-primary">Payment</span>

                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-sm btn-success">Mark as Read</button>
                        <button class="btn btn-sm btn-primary">Mark All as Read</button>
                    </div>
                </div>
            </div>

            <!-- 🔹 Notification Card 2 -->
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title mb-1">
                        Your Silver Membership has expired ⏳
                    </h6>

                    <p class="mb-1 text-muted">
                        <small>Payment ID: PAY987654321</small>
                    </p>

                    <p class="mb-1">
                        <small class="text-secondary">
                            <i>1 day ago</i>
                        </small>
                    </p>

                    <span class="badge bg-success">Membership</span>

                    <div class="mt-3">
                        <span class="badge bg-success">Read</span>
                    </div>
                </div>
            </div>

            <!-- 🔹 Notification Card 3 -->
            <div class="card mb-3 shadow-sm border-0">
                <div class="card-body">
                    <h6 class="card-title mb-1">
                        Reminder: Your plan will expire in 3 days ⚠️
                    </h6>

                    <p class="mb-1 text-muted">
                        <small>Payment ID: PAY555444333</small>
                    </p>

                    <p class="mb-1">
                        <small class="text-secondary">
                            <i>3 days ago</i>
                        </small>
                    </p>

                    <span class="badge bg-warning text-dark">Reminder</span>

                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-sm btn-success">Mark as Read</button>
                        <button class="btn btn-sm btn-primary">Mark All as Read</button>
                    </div>
                </div>
            </div>

            <!-- 🔹 No Notifications -->
            <div class="alert alert-info">
                No notifications found.
            </div>

        </div>
    </div>
</div>

<!-- ✅ Auto hide success message -->
<script>
    setTimeout(function() {
        let alertBox = document.getElementById("alert");
        if (alertBox) alertBox.style.display = "none";
    }, 3000);
</script>

@endsection
