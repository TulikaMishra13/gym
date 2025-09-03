@extends('member.layouts.master')
@section('body')
<style>
    table td {
        white-space: nowrap;
    }
    table th, table td {
        text-align: center;
        vertical-align: middle;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        <!-- ✅ Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Diet Plan Listing</h4>
                </div>
                <!-- <div class="alert alert-success" id="alert">Diet plan loaded successfully</div> -->
            </div>
        </div>
        <!-- End Page Title -->

        <!-- ✅ Diet Plan Listing -->
        <div class="row">
            <div class="col-12 mt-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Your Diet Plans</h4>
                        <form action="{{ url('member/diet-plans') }}" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control form-control-sm p-2 me-2"
                                   placeholder="Search diet..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Plan Name</th>
                                        <th>Meal Type</th>
                                        <th>Food Items</th>
                                        <th>Calories</th>
                                        <th>Protein</th>
                                        <th>Carbs</th>
                                        <th>Fats</th>
                                        <th>Image</th>
                                        <th>Assigned By</th>
                                        <th>Date Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Example row (replace with dynamic data) --}}
                                    <tr>
                                        <td>1</td>
                                        <td>Weight Loss Diet</td>
                                        <td>Breakfast</td>
                                        <td>Oats, Milk, Fruits</td>
                                        <td>350 kcal</td>
                                        <td>15g</td>
                                        <td>45g</td>
                                        <td>10g</td>
                                        <td><img src="https://via.placeholder.com/60" class="img-thumbnail" width="60"></td>
                                        <td>Trainer John</td>
                                        <td>2025-08-28</td>
                                        <td>
                                            <a href="#" class="btn btn-info btn-sm">View</a>
                                            <a href="#" class="btn btn-success btn-sm">Download</a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="12" class="text-center py-4">No diet plans found</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            {{-- Pagination here --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Diet Plan Listing -->

    </div>
</div>

<script>
    setTimeout(function() {
        document.getElementById("alert").style.display = "none";
    }, 3000);
</script>
@endsection
