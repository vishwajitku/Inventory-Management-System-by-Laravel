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
                                    <a href="{{ route('add.product') }}" class="btn btn-secondary">Add Product</a>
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
                                                <th>Image</th>
                                                <th>Name</th>
                                                <th>WareHouse</th>
                                                <th>Price</th>
                                                <th>In Stock</th>
                                                <th>Action</th>
                                           </tr>
                                            </thead>
                                            <tbody>
                                              @foreach($products as $key => $item)  
                                                <tr>
                                                    <td>{{ $key + 1}}</td>
                                                    <td>
                                                        <img src="{{ asset($item->images->first()->image ?? '/upload/no_image.jpg') }}" style="height:40px;width:60px;object-fit:object-fit:cover;"  alt="not done">
                                                    </td>
                                                    <td>{{ $item->name}}</td>
                                                    <td>{{ $item->warehouse->name}}</td>
                                                    <td>${{ $item->price	}}</td>
                                                    <td>
                                                            @if($item->product_qty < 4)
                                                               <span class="badge text-bg-danger">{{ $item->product_qty }}</span>
                                                            @else
                                                           <span class="badge text-bg-secondary">{{ $item->product_qty }}</span>
                                                            @endif
                                                         
                                                    </td>
                                                    <td>
                                                        <a title="Details" href="{{ route('details.product' , $item->id ) }}" class="btn-sm btn btn-primary">
                                                          <span class="mdi mdi-eye mdi-18px"></span>

                                                        </a>
                                                        <a title="Edit" href="{{ route('edit.product' , $item->id ) }}" class="btn-sm btn btn-success">
                                                           <span class="mdi mdi-square-edit-outline mdi-18px"></span>
                                                        </a>
                                                        <a title="Delete" href="{{ route('delete.product' , $item->id ) }}" id="delete" class="btn btn-danger btn-sm">
                                                            <span class="mdi mdi-delete mdi-18px"></span>
                                                        </a>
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


