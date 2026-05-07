<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('upload/logo/images (3).png')}}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('upload/logo/images (3).png')}}" alt="" height="24">
                    </span>
                </a>
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('upload/logo/images (3).png')}}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('upload/logo/images (3).png')}}" alt="" height="44">
                    </span>
                </a>
            </div>

 <ul id="side-menu">

    <li class="menu-title">Menu</li>

    <li>
        <a href="{{ route('dashboard') }}" class="tp-link">
            <i data-feather="home"></i>
            <span> Dashboard </span>
        </a>
    </li>


    <li class="menu-title">Pages</li>

      @can('brand.everything')
        <li>
        <a href="#brands" data-bs-toggle="collapse">
            <i class="bi bi-microsoft"></i>
            <span> Brands</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="brands">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.brands') }}" class="tp-link">All Brands</a>
                </li>
                <li>
                    <a href="{{ route('add.brand') }}" class="tp-link">Add Brands</a>
                </li>
                    
            </ul>
        </div>
    </li>
    @endcan

    @can('warehouse.everything')
    <li>
        <a href="#warehouse" data-bs-toggle="collapse">
            <i class="bi bi-shop-window"></i>
            <span>WareHouse</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="warehouse">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.warehouse') }}" class="tp-link">All WareHouse</a>
                </li>
                <li>
                    <a href="{{ route('add.warehouse') }}" class="tp-link">Add WareHouse</a>
                </li>
                    
            </ul>
        </div>
    </li>
    @endcan

    @can('supplier.everything')
    <li>
        <a href="#suppliers" data-bs-toggle="collapse">
            <i class="bi bi-person-square"></i>
            <span>Suppliers</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="suppliers">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.suppliers') }}" class="tp-link">All Suppliers</a>
                </li>
                <li>
                    <a href="{{ route('add.supplier') }}" class="tp-link">Add supplier</a>
                </li>
                    
            </ul>
        </div>
    </li>
    @endcan

    @can('customer.everything')
    <li>
        <a href="#customer" data-bs-toggle="collapse">
            <i class="bi bi-people-fill"></i>
            <span>Customer</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="customer">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.customers') }}" class="tp-link">All Customer</a>
                </li>
                <li>
                    <a href="{{ route('add.customer') }}" class="tp-link">Add customer</a>
                </li>
                    
            </ul>
        </div>
    </li>
    @endcan

    @can('product.everything')
    <li>
        <a href="#product" data-bs-toggle="collapse">
            <i class="bi bi-diagram-2-fill"></i>
            <span>Products</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="product">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.categories') }}" class="tp-link">All Categories</a>
                </li>
                <li>
                    <a href="{{ route('all.products') }}" class="tp-link">All Products</a>
                </li>
                    
            </ul>
        </div>
    </li>
    @endcan

    @can('purchase.everything')
    <li>
        <a href="#perchase" data-bs-toggle="collapse">
            <i class="bi bi-bag-fill"></i>
            <span>Purchase</span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="perchase">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.purchase') }}" class="tp-link">All Purchase</a>
                </li>
                <li>
                    <a href="{{ route('all.return.purchase') }}" class="tp-link">Purchase Return</a>
                </li>
               
                    
            </ul>
        </div>
    </li>
  @endcan


  @can('sale.everything')
    <li>
        <a href="#Sale" data-bs-toggle="collapse">
            <i class="bi bi-cash-stack"></i>
            <span> Sale Manage </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Sale">
            <ul class="nav-second-level">
        <li>
        <a href="{{ route('all.sale') }}" class="tp-link">All Sale</a>
       </li>   
       <li>
            <a href="{{ route('all.sale.return') }}" class="tp-link">Sale Return</a>
       </li>  
                    
            </ul>
        </div>
    </li>
   @endcan

   @can('due.everything')
    <li>
        <a href="#Due" data-bs-toggle="collapse">
            <i class="bi bi-hexagon-half"></i>
            <span> Due Setup </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Due">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('due.sale') }}" class="tp-link">Sales Due</a>
                </li>
                <li>
                    <a href="{{ route('due.sale.return') }}" class="tp-link">Sales Return Due</a>
                </li>
                
            </ul>
        </div>
    </li>
    @endcan

      @can('transfer.everything')
        <li>
        <a href="#Transfers" data-bs-toggle="collapse">
            <i class="bi bi-arrow-left-right"></i>
            <span> Transfers Setup </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Transfers">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.transfer') }}" class="tp-link">Transfers </a>
                </li>
                 
                
            </ul>
        </div>
    </li>
  @endcan

  @can('report.everything')
        <li>
        <a href="#Report" data-bs-toggle="collapse">
            <i class="bi bi-table"></i>
            <span> Report Setup </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="Report">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.report') }}" class="tp-link">All Reports </a>
                </li>
                 
                
            </ul>
        </div>
    </li>
    @endcan
    
    <li class="menu-title mt-2">General</li>


    @can('role_and_permission.everything')
    <li>
        <a href="#sidebarBaseui" data-bs-toggle="collapse">
            <i class="bi bi-unlock2-fill"></i>
            <span> Role & Permission </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="sidebarBaseui">
            <ul class="nav-second-level">
                <li>
                    <a href="{{ route('all.permission') }}" class="tp-link">All Permission</a>
                </li>
                <li>
                        <a href="{{ route('all.roles') }}" class="tp-link">All Roles</a>
                </li>
                  <!-- <li>
                    <a href="{{ route('add.roles.permission') }}" class="tp-link">Role In Permission</a>
                </li> -->
                <li>
                    <a href="{{ route('all.roles.permission') }}" class="tp-link">All Role Permission</a>
                </li>
                
            </ul>
        </div>
    </li>
    @endcan

   @can('multiadmin.everything')
   <li>
        <a href="#sidebarBaseui" data-bs-toggle="collapse">
            <i class="bi bi-person-circle"></i>
            <span> Manage Admin </span>
            <span class="menu-arrow"></span>
        </a>
        <div class="collapse" id="sidebarBaseui">
<ul class="nav-second-level">
    <li>
        <a href="{{ route('all.admin') }}" class="tp-link">All Admin</a>
    </li> 
    
</ul>
        </div>
    </li>

    @endcan


    

    
    
            </ul>

        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>