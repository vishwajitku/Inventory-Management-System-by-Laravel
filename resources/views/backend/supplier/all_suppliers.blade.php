@extends('backend.admin.admin_master')
@section('admin')

@push('datatable_css')
       @include('backend.scripts.datatable_css')
@endpush

@push('datatable_script')
       @include('backend.scripts.data-scripts')
@endpush

<div class="content">

      <!-- Start Content-->
      <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row ">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Data Tables</h4>
                            </div>
            
                            <div class="text-end">
                                <ol class="breadcrumb m-0 py-0">
                                    <a href="{{ route('add.supplier') }}" class="btn btn-secondary">Add Supplier</a>
                                </ol>
                            </div>
                        </div>

                                <!-- Datatables  -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">

                                  

                                    <div class="card-body">
                                        <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                            <thead>
                                            <tr>
                                                <th>SI</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>email</th>
                                                <th>Address</th>
                                                <th>Action</th>
                                           </tr>
                                            </thead>
                                            <tbody>
                                              @foreach($suppliers as $key => $item)  
                                                <tr>
                                                    <td>{{ $key + 1}}</td>
                                                    <td>{{ $item->name}}</td>
                                                    <td>{{ $item->phone}}</td>
                                                    <td>{{ $item->email}}</td>
                                                    <td>{{ Str::limit($item->address , 50, '..')}}</td>
                                                    <td>
                                                        <a href="{{ route('edit.supplier' , $item->id ) }}" class="btn btn-primary">Edit</a>
                                                        <a href="{{ route('delete.supplier' , $item->id ) }}" id="delete" class="btn btn-danger">Delete</a>
                                                    </td>
                                                </tr>
                                              @endforeach  
                                          
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>                



        </div>
</div>         




@endsection


