@extends('backend.admin.admin_master') @section('admin')

<div class="content">
    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">WareHouse</h4>
        </div>
    </div>
    <div class="container-xxl">
        <div class="col-xl-12">
            <div class="card">
       
                <!-- end card header -->

                <div class="card-body">
                    <form class="row g-3" method="post" action="{{ route('edit.store.warehouse' , $warehouse->id) }}" enctype = "multipart/form-data" >
                        @csrf
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label"
                                >Name</label
                            >
                            <input
                              name="name"
                              value="{{ $warehouse->name}}"
                                type="text"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                            @error('name')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label"
                                >email</label
                            >
                            <input
                              name="email"
                               value="{{ $warehouse->email}}"
                                type="email"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                             @error('email')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label"
                                >Phone</label
                            >
                            <input
                              name="phone"
                                type="text"
                                 value="{{ $warehouse->phone}}"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                             @error('phone')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label"
                                >City</label
                            >
                            <input
                              name="city"
                               value="{{ $warehouse->city}}"
                                type="text"
                                class="form-control"
                                id="validationDefault01"
                                required=""
                            />
                             @error('city')
                               <small class="text-danger">{{ $message }}</small>
                            @enderror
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
