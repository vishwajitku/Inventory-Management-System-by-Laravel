@extends('backend.admin.admin_master') @section('admin')

<div class="content">
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Supplier</h4>
        </div>
    </div>
    <div class="container-xxl">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Add Supplier</h5>
                </div>
                <!-- end card header -->

                <div class="card-body">
                    <form class="row g-3" method="post" action="{{ route('edit.store.supplier' , $supplier->id ) }}" enctype = "multipart/form-data" >
                        @csrf
                        <div class="col-md-4">
                            <label for="validationDefault01" class="form-label"
                                >Name</label
                            >
                            <input
                              name="name"
                              value="{{ $supplier->name }}"
                                type="text"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                            @error('name')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="validationDefault01" class="form-label"
                                >email</label
                            >
                            <input
                              name="email"
                              value="{{ $supplier->email }}"
                                type="email"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                             @error('email')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="validationDefault01" class="form-label"
                                >Phone</label
                            >
                            <input
                              name="phone"
                              value="{{ $supplier->phone }}"
                                type="text"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                             @error('phone')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-12">
                      
                            <div class="mb-3">
                                <label for="example-textarea" class="form-label">Address</label>
                                 <textarea  style="max-height:83px;" name="address" class="form-control" id="example-textarea" rows="5" spellcheck="false">{{ $supplier->address }}</textarea>
                            @error('address')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror    
    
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
