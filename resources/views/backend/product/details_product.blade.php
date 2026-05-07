@extends('backend.admin.admin_master')
@section('admin')

<div class="content">

      <!-- Start Content-->
      <div class="container-xxl">

                        <div class="py-3 d-flex align-items-sm-center flex-sm-row ">
                            <div class="flex-grow-1">
                                <h4 class="fs-18 fw-semibold m-0">Data Tables</h4>
                            </div>
            
                            <div class="text-end">
                                <ol class="breadcrumb m-0 py-0">
                     <a href="{{ route('all.products') }}" class="btn btn-dark">Back</a>
                                </ol>
                            </div>
                        </div>


                            <div class="col-md-12 ">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex align-items-center">
                                            <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                                                <i data-feather="bar-chart" class="widgets-icons"></i>
                                            </div>
                                            <h5 class="card-title mb-0">Product Details</h5>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <div class="justify-content-center mb-4">
                                            <div class="row g-3">
                                             @if(isset($product->images) && $product->images->count() > 0)
                                                 @foreach($product->images as $image)
                                               <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                                                    <a href="#">
                                                        <div class="border rounded-3 px-1 py-1 text-center">
                                                           
                                                                        <img src="{{ asset($image->image) }}" style="width:100%" alt="multi image">
                                                              
                                            
                                                        </div>
                                                    </a>
                                                </div>
                                            @endforeach 
                                            @endif 
                                            </div>
                                        </div>
                                        <div id="chart-new-clients" class="apex-charts"></div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="col-xl-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">{{ $product->name }}</h5>
                                    </div><!-- end card header -->

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table mb-0">
                                         
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td class="col-xl-3">Name</td>
                                                        <td>{{ $product->name }}</td>
                                                    </tr>
                                     
                                                    <tr>
                                                        <th scope="row">2</th>           
                                                        <td class="col-xl-3">code</td>
                                                        <td>{{ $product->code }}</td>
                                                    </tr>
                                     
                                                    <tr>
                                                        <th scope="row">3</th> 
                                                        <td class="col-xl-3" >category</td>
                                                        <td>{{ $product->category->category_name  }}</td>
                                                    </tr>
                                     
                                                    <tr>
                                                        <th scope="row">4</th>
                                                        <td class="col-xl-3">Brand</td>
                                                        <td>{{ $product->brand->name   }}</td>
                                                    </tr>
                                     
                                                    <tr>
                                                        <th scope="row">5</th>
                                                        <td class="col-xl-3">Warehouse </td>
                                                        <td>{{ $product->warehouse->name    }}</td>
                                                    </tr>
                                     
                                                    <tr>
                                                        <th scope="row">6</th>
                                                        <td class="col-xl-3">supplier</td>
                                                        <td>{{ $product->supplier->name   ?? null }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">7</th>
                                                        <td class="col-xl-3" >Price</td>
                                                        <td>{{ $product->price    }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">8</th>
                                                        <td class="col-xl-3" >Stock alert</td>
                                                        <td>
                                                            @if($product->product_qty < 4)
                                                               <span class="badge text-bg-danger">{{ $product->product_qty }}</span>
                                                            @else
                                                           <span class="badge text-bg-secondary">{{ $product->product_qty }}</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">9</th>
                                                        <td  class="col-xl-3">product_qty</td>
                                                        <td>{{ $product->product_qty    }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">10</th>
                                                        <td class="col-xl-3" >Discount</td>
                                                        <td>{{ $product->discount    }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">11</th>
                                                        <td class="col-xl-3" >Status</td>
                                                        <td>{{ $product->status    }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">12</th>
                                                        <td class="col-xl-3" >Active	</td>
                                                        <td>{{ $product->active	    }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">13</th>
                                                        <td class="col-xl-3">Note</td>
                                                        <td>{{ $product->note	    }}</td>
                                                    </tr>
                                     
                                                </tbody>
                                            </table>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                                            </div>
                                        </div>
                                    </div>

                                </div> <!-- end card -->
                            </div> <!-- end sales -->


</div>
</div>                            
@endsection
