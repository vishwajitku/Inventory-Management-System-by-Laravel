@extends('backend.admin.admin_master') @section('admin')

<div class="content">
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Brands</h4>
        </div>
    </div>
    <div class="container-xxl">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Browser Defaults</h5>
                </div>
                <!-- end card header -->

                <div class="card-body">
                    <form class="row g-3" method="post" action="{{ route('edit.store.brand' , $brand->id) }}" enctype = "multipart/form-data" >
                        @csrf
                        <div class="col-md-12">
                            <label for="validationDefault01" class="form-label"
                                >Brand</label
                            >
                            <input
                              name="name"
                              value="{{ $brand->name }}"
                                type="text"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                        </div>
                        <div class="mb-3">
                                                       <label for="formFile" class="form-label">Image</label>
                                                       <input name="image" class="form-control" type="file" id="Image">

                                                     </div>
                                              
                                                    <div class="form-group  row">
                                                                <div class="col-lg-12 col-xl-12">
                                                                    <img id="showImage" src="{{ !empty($brand->image) ? url($brand->image)  : url('upload/demo.jpg')}}" class="float-start" style="height:90px; max-width:100px; border-radius:5%" alt="image profile">                
                                                                </div>
                                                        </div>  
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
                <!-- end card-body -->
            </div>
            <!-- end card-->
        </div>
    </div>
</div>

@endsection
