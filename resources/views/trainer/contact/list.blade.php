@extends('admin.layouts.master')
@section('body')
<style>
    .clients-table td:nth-child(2),
    .clients-table td:nth-child(5),
    .clients-table td:nth-child(6),
    .clients-table th:nth-child(6) {
        width: 200px;
        white-space: nowrap;
    }
      .pagination>li:first-child>a, .pagination>li:first-child>span, .pagination>li:last-child>a, .pagination>li:last-child>span, .pagination>li>a, .pagination>li>span {
        border-radius: 4px !important;
        margin: 0 2px;
        color: #777;
        border-color: #ddd;
    }
    ul.pagination{
        display:flex;           
        flex-wrap:nowrap;       
        justify-content:center; 
        gap: .25rem;            
        margin-left: 50px !important;
    }
    
    ul.pagination .page-link{
        padding: .375rem .75rem;
        font-size: .875rem;
        border: 1px solid #dde2e6;
    }
    
    
    ul.pagination svg{
        width: 16px !important;
        height: 16px !important;
    }
    
    
    ul.pagination .active > .page-link{
        background:rgb(53, 79, 142) !important;     
        border-color:rgb(53, 79, 142) !important; 
        color:#fff;
    }
</style>
<div class="container">
    <div class="page-inner"> 
        @if (session('success'))
            <div class="alert alert-success" id="alert">{{ session('success') }}</div>
        @endif
        <div class="row">
            <div class="col-md-12">

                <div class="tw-mb-6 mb-5">
                    <div class="tw-mb-3">
                        <h3 class="tw-my-0 fw-bold tw-text-xl">
                            Contacts
                        </h3>
                       
                    </div>                  

                </div>
                <div class="row align-items-center mb-3">
                    <!-- New Customer Button -->
                    <div class="col-12 col-md-6 mb-2 d-flex flex-wrap gap-2">
                        <!-- <a href="{{ url('admin/driver/add') }}" class="bg-color text-white d-flex align-items-center px-3 py-2 rounded" style="max-width: 150px;"> 
                            <i class="fas fa-plus me-1"></i>&nbsp;Add New Driver
                        </a>&nbsp;&nbsp;&nbsp; -->
                        <!-- <a href="#" class="bg-color text-white d-flex align-items-center px-3 py-2 rounded" style="max-width: 150px;"> 
                            <i class="fas fa-download me-1"></i>&nbsp;Export Contacts</a> -->
                    </div>

                    <!-- Search + Filter aligned to right -->
                    <div class="col-12 col-md-6 d-flex flex-wrap justify-content-md-end gap-2">
                        <form class="d-flex gap-2" action="#" method="GET">
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search..." style="max-width: 200px;"> 
                            <button type="submit" class="btn bg-color text-white">Filter</button>
                        </form>
                    </div>
                </div>


               <div class="card">
                <div class="card-body mt-2">
                     <div class="panel_s tw-mt-2">
                    <div class="panel-body"> 
                        <div class="card clients-table-section">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 clients-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">Sr no</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Phone</th>
                                                <th scope="col">Message</th> 
                                                <th scope="col">Date Created</th> 
                                                <th scope="col">Action</th> 
                                            </tr>   
                                        </thead>  
                                        <tbody>
                                          @if ($contacts->count() > 0)
                                          <?php $i=1; ?> 
                                            @foreach ($contacts as $contact)
                                                <tr> 
                                                    <td>{{ $i }}</td>
                                                    <td>{{ $contact->name ?? 'NA' }}</td> 
                                                    <td>{{ $contact->email ?? 'NA' }}</td>
                                                    <td>{{ $contact->phone ?? 'NA' }}</td>
                                                    <td>{{ $contact->message ?? 'NA' }}</td>
                                                    <td>{{ $contact->created_at ?? 'NA' }}</td>
                                                    <td>
                                                        <!-- <a href="{{ url('admin/contacts/edit/'.$contact->id) }}"><button class="btn btn-info btn-sm">Edit</button></a> -->
                                                        <a href="{{ url('admin/contact/delete/'.$contact->id) }}"><button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure want to delete this contact?')">Delete</button></a>
                                                    </td>
                                                </tr>
                                                <?php $i++; ?>
                                            @endforeach
                                          
                                          @else
                                            <tr>
                                                <td colspan="9" class="text-center py-4">No entries found</td>
                                            </tr>
                                          @endif
                                        </tbody>
                                    </table>
                                    <div class="d-flex mt-3" style="margin-left:10px;">
                                        {{ $contacts->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>

                                <!-- Table Footer Controls -->
                                <!-- <div class="d-flex flex-wrap justify-content-between align-items-center p-3">
                                    <div class="client-pagination d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <select class="form-select form-select-sm w-auto">



                                    </div>
                                </div> -->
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
setTimeout(function() {
  document.getElementById("alert").style.display = "none";
}, 3000);
</script>
@endsection