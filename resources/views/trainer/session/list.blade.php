@extends('admin.layouts.master')
@section('body')
    <style>
        .table th:nth-child(1),
        .table td:nth-child(2),
        .table th:nth-child(3),
        .table td:nth-child(3),
        .table td:nth-child(4),
        .table th:nth-child(4),
        .table td:nth-child(6),
        .table td:nth-child(7),
        .table th:nth-child(7),
        .table td:nth-child(8),
        .table th:nth-child(8),
        .table td:nth-child(9),
        .table td:nth-child(11) {
            width: 150px;
            white-space: nowrap;
        }

        .pagination>li:first-child>a,
        .pagination>li:first-child>span,
        .pagination>li:last-child>a,
        .pagination>li:last-child>span,
        .pagination>li>a,
        .pagination>li>span {
            border-radius: 4px !important;
            margin: 0 2px;
            color: #777;
            border-color: #ddd;
        }

        ul.pagination {
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
            gap: .25rem;
            margin-left: 50px !important;
        }

        ul.pagination .page-link {
            padding: .375rem .75rem;
            font-size: .875rem;
            border: 1px solid #dde2e6;
        }


        ul.pagination svg {
            width: 16px !important;
            height: 16px !important;
        }


        ul.pagination .active>.page-link {
            background: rgb(53, 79, 142) !important;
            border-color: rgb(53, 79, 142) !important;
            color: #fff;
        }
    </style>
    <div class="container">
        <div class="page-inner">
            @if (session('success'))
                <div class="alert alert-success" id="alert">{{ session('success') }}</div>
            @endif
            <h3>Session and Payment Manage</h3>
            <div class="row">  
                <div class="container-fluid py-4 mt-5">
                    <div class="col-lg-12">
                        <div class="row tab-content">
                            <div id="list-view" class="tab-pane fade active show col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex flex-column flex-md-row justify-content-end align-items-center w-100">

                                            <form action="{{ url('admin/session') }}" method="GET" class="d-flex">
                                                <input type="text" name="search" class="form-control me-2"
                                                    placeholder="Search session..." value="{{ request('search') }}"
                                                    style="max-width: 220px;">
                                                <button type="submit" class="btn btn-primary">Search</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="studentTable" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Sr no</th>
                                                        <th>Order Id</th>
                                                        <th>Student Name</th>
                                                        <th>Tutor Name</th>
                                                        <th>Subject</th>
                                                        <th>Date</th>
                                                        <th>Start Time</th>
                                                        <th>End Time</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Created Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($sessions->count() > 0)
                                                        <?php    $i = 1; ?>
                                                        @foreach ($sessions as $session)
                                                            <tr>
                                                                <td>{{ $i }}</td>
                                                                <td>{{ $session->order_id ?? 'NA' }}</td>
                                                                <td>{{ $session->student_name ?? 'NA' }}</td>
                                                                <td>{{ $session->tutor_name ?? 'NA' }}</td>
                                                                <td>{{ $session->subject ?? 'NA' }}</td>
                                                                <td>{{ $session->date ?? 'NA' }}</td>
                                                                <td>{{ $session->start_time ?? 'NA' }}</td>
                                                                <td>{{ $session->end_time ?? 'NA' }}</td>
                                                                <td>{{ $session->amount ?? 'NA' }}</td>
                                                                <td>
                                                                    @if ($session->status == 'Pending')
                                                                        <button
                                                                            class="btn btn-warning">{{ $session->status ?? 'NA' }}</button>
                                                                    @elseif ($session->status == 'Success')
                                                                        <button
                                                                            class="btn btn-success">{{ $session->status ?? 'NA' }}</button>
                                                                    @else
                                                                        <button
                                                                            class="btn btn-danger">{{ $session->status ?? 'NA' }}</button>
                                                                    @endif
                                                                </td>
                                                                <td>{{ $session->created_at ?? 'NA' }}</td>
                                                            </tr>
                                                            <?php        $i++; ?>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="11" class="text-center py-4">No entries found</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                            <div class="d-flex justify-content-end mt-3">
												{!! $sessions->withQueryString()->links('vendor.pagination.custom') !!}
											</div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        setTimeout(function () {
            document.getElementById("alert").style.display = "none";
        }, 3000);
    </script>
@endsection