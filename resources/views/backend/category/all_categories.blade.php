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
                                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#categoryModalgrid">Add category</button>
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
                                                <th>Category name</th>
                                                <th>Category slug</th>                                            
                                                <th>Action</th>
                                           </tr>
                                            </thead>
                                            <tbody>
                                              @foreach($categories as $key => $item)  
                                                <tr>
                                                    <td>{{ $key + 1}}</td>
                                                    <td>{{ $item->category_name}}</td>
                                                    <td>{{ $item->category_slug}}</td>
                                                    <td>
                                                        <a  onclick="editcategory(this)"  data-id="{{ $item->id }}" class="editcategory btn btn-primary"
                                                        data-bs-toggle="modal" data-bs-target="#editcategoryModalgrid"
                                                        >Edit</a>
                                                        <a href="{{ route('delete.category' , $item->id ) }}" id="delete" class="btn btn-danger">Delete</a>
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


                                  <div class="card-body">
                                        
                                        <div class="modal fade" id="categoryModalgrid" tabindex="-1" aria-labelledby="categoryModalgridLabel" aria-hidden="true" style="display: none;">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                            
                                                    <div class="modal-body">
                                                        <form action="{{ route('add.store.category')}}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="col-xxl-12">
                                                                    <div class="mt-3"> 
                                                                        <label for="category_name" class="form-label">Category name</label>
                                                                        <input name="category_name" type="text" class="form-control" id="category_name" >
                                                                    </div>
                                                                </div><!--end col-->
                                            
                                                                <div class="col-lg-12">
                                                                    <div class="hstack gap-2 justify-content-end">
                                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                                    </div>
                                                                </div><!-- end col -->
                                                            </div><!-- end row -->
                                                        </form> <!-- end form -->
                                                    </div> <!-- end modal body -->
                                                </div> <!-- end modal content -->
                                            </div>
                                        </div>
                                    </div>

                                  <div class="card-body">
                                        
                                        <div class="modal fade" id="editcategoryModalgrid" tabindex="-1" aria-labelledby="editcategoryModalgridLabel" aria-hidden="true" style="display: none;">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                            
                                                    <div class="modal-body">
                                                        <form action="{{ route('edit.store.category')}}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="row g-3">
                                                                <div class="col-xxl-12">
                                                                    <div class="mt-3"> 
                                                                        <label for="category_name" class="form-label">Category name</label>
                                                                        <input name="category_name" type="text" class="form-control" id="category_name_edit" >
                                                                        <input name="category_name_id"  hidden type="text" class="form-control" id="category_name_id" >
                                                                    </div>
                                                                </div><!--end col-->
                                            
                                                                <div class="col-lg-12">
                                                                    <div class="hstack gap-2 justify-content-end">
                                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                                    </div>
                                                                </div><!-- end col -->
                                                            </div><!-- end row -->
                                                        </form> <!-- end form -->
                                                    </div> <!-- end modal body -->
                                                </div> <!-- end modal content -->
                                            </div>
                                        </div>
                                    </div>



<script>
          function editcategory(element){
              let id = element.dataset.id; // get data-id inside click
                fetch(`/edit/category/${id}`)
                    .then(res => res.json())
                    .then( data => {
                        document.getElementById('category_name_edit').value = data.category_name;
                        document.getElementById('category_name_id').value = data.id;
                    })
                    .catch(err => console.log(err))

          }   
         
</script>


@endsection


