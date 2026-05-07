<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\WareHouseController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\PurchaseController;
use App\Http\Controllers\Backend\ReturnPurchaseController;
use App\Http\Controllers\Backend\SaleController;
use App\Http\Controllers\Backend\SaleReturnController;
use App\Http\Controllers\Backend\TransferController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\RoleController;


Route::get('/', function () {
    return redirect('login');
});

Route::get('/dashboard', function () {
    return view('backend.admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__.'/auth.php';

// <---------------------------- BACKEND --------------------------------------------------------------- 

// <-------------------------------- admin ----------------------------------------------------------------- 
Route::middleware('auth')->group(function(){
        Route::get('/admin/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
        Route::get('/admin/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
        Route::post('/admin/update', [AdminController::class, 'ProfileUpdate'])->name('profile.edit.store');
        Route::post('/change/password', [AdminController::class, 'ChangePassword'])->name('change.password');
});



// <---------------------------- Brands -------------------------------------------------------------- 

Route::middleware(['auth' , 'permission:brand.everything'])->group(function(){
        Route::get('/all/brands', [BrandController::class, 'AllBrands'])->name('all.brands');
        Route::get('/add/brand', [BrandController::class, 'AddBrand'])->name('add.brand');
        Route::post('/add/store/brand', [BrandController::class, 'AddStoreBrand'])->name('add.store.brand');
        Route::get('/edit/brand/{id}', [BrandController::class, 'EditBrand'])->name('edit.brand');
        Route::post('/edit/store/brand/{id}', [BrandController::class, 'EditStoreBrand'])->name('edit.store.brand');
        Route::get('/delete/brand/{id}', [BrandController::class, 'DeleteBrand'])->name('delete.brand');
});


// -------------------------------- WareHouse --------------------------------------------------------- 
Route::middleware(['auth' , 'permission:warehouse.everything'])->group(function(){
        Route::get('/all/warehouse', [WareHouseController::class, 'AllWareHouse'])->name('all.warehouse');
        Route::get('/add/warehouse', [WareHouseController::class, 'AddWareHouse'])->name('add.warehouse');
        Route::post('/add/store/warehouse', [WareHouseController::class, 'AddStoreWareHouse'])->name('add.store.warehouse');
        Route::get('/edit/warehosue/{id}', [WareHouseController::class, 'EditWareHouse'])->name('edit.warehosue');
        Route::post('/edit/store/warehouse/{id}', [WareHouseController::class, 'EditStoreWareHouse'])->name('edit.store.warehouse');
        Route::get('/delete/warehouse/{id}', [WareHouseController::class, 'DeleteWareHouse'])->name('delete.warehosue');
});


// -------------------------------- Suppliers --------------------------------------------------------- 
Route::middleware(['auth' , 'permission:supplier.everything'])->group(function(){
        Route::get('/all/suppliers', [SupplierController::class, 'AllSuppliers'])->name('all.suppliers');
        Route::get('/add/supplier', [SupplierController::class, 'AddSupplier'])->name('add.supplier');
        Route::post('/add/store/supplier', [SupplierController::class, 'AddStoreSupplier'])->name('add.store.supplier');
        Route::get('/edit/supplier/{id}', [SupplierController::class, 'EditSupplier'])->name('edit.supplier');
        Route::post('/edit/store/supplier/{id}', [SupplierController::class, 'EditStoreSupplier'])->name('edit.store.supplier');
        Route::get('/delete/supplier/{id}', [SupplierController::class, 'DeleteSupplier'])->name('delete.supplier');
});

// -------------------------------- Customers --------------------------------------------------------- 
Route::middleware(['auth' , 'permission:customer.everything'])->group(function(){
        Route::get('/all/customers', [CustomerController::class, 'AllCustomer'])->name('all.customers');
        Route::get('/add/customer', [CustomerController::class, 'AddCustomer'])->name('add.customer');
        Route::post('/add/store/customer', [CustomerController::class, 'AddStoreCustomer'])->name('add.store.customer');
        Route::get('/edit/customer/{id}', [CustomerController::class, 'EditCustomer'])->name('edit.customer');
        Route::post('/edit/store/customer/{id}', [CustomerController::class, 'EditStoreCustomer'])->name('edit.store.customer');
        Route::get('/delete/customer/{id}', [CustomerController::class, 'DeleteCustomer'])->name('delete.customer');
});


// -------------------------------- Customers --------------------------------------------------------- 
Route::middleware('auth')->group(function(){
        Route::get('/all/categories', [ProductController::class, 'AllCategories'])->name('all.categories');
        Route::post('/add/store/category', [ProductController::class, 'AddStoreCategory'])->name('add.store.category');
        Route::get('/edit/category/{id}', [ProductController::class, 'EditCategory']);
        Route::post('/edit/store/category', [ProductController::class, 'EditStoreCategory'])->name('edit.store.category');
        Route::get('/delete/category/{id}', [ProductController::class, 'DeleteCategory'])->name('delete.category');
 
});


// --------------------------------- PRODUCTS-------------------------------------------------------------------- 
Route::middleware('auth')->group(function(){
        Route::get('/all/products', [ProductController::class, 'AllProducts'])->name('all.products');
        Route::get('/add/product', [ProductController::class, 'AddProduct'])->name('add.product');
        Route::post('/store/product', [ProductController::class, 'AddStoreProduct'])->name('store.product');
        Route::get('/edit/product/{id}', [ProductController::class, 'EditProduct'])->name('edit.product');
        Route::post('/edit/store/product/{id}', [ProductController::class, 'EditStoreProduct'])->name('edit.store.product');
       Route::get('/delete/product/{id}', [ProductController::class, 'DeleteProduct'])->name('delete.product');       
       Route::get('/details/product/{id}', [ProductController::class, 'DetailsProduct'])->name('details.product');       
});


// --------------------------------- Purchase-------------------------------------------------------------------- 
Route::controller(PurchaseController::class)->group(function(){
    Route::get('/all/purchase', 'AllPurchase')->name('all.purchase');    
    Route::get('/add/purchase', 'AddPurchase')->name('add.purchase'); 
    Route::get('/purchase/product/search', 'PurchaseProductSearch')->name('purchase.product.search'); 
    Route::post('/store/purchase', 'StorePurchase')->name('store.purchase'); 
    Route::get('/edit/purchase/{id}', 'EditPurchase')->name('edit.purchase'); 
    Route::post('/update/purchase/{id}', 'UpdatePurchase')->name('update.purchase'); 

    Route::get('/details/purchase/{id}', 'DetailsPurchase')->name('details.purchase'); 
    Route::get('/invoice/purchase/{id}', 'InvoicePurchase')->name('invoice.purchase');
    Route::get('/delete/purchase/{id}', 'DeletePurchase')->name('delete.purchase');
});

// --------------------------------- Purchase Return-------------------------------------------------------------------- 
Route::controller(ReturnPurchaseController::class)->group(function(){
        Route::get('/all/return/purchase', 'AllReturnPurchase')->name('all.return.purchase');
        Route::get('/add/return/purchase', 'AddReturnPurchase')->name('add.return.purchase');
        Route::post('/store/return/purchase', 'StoreReturnPurchase')->name('store.return.purchase');
        Route::get('/details/return/purchase/{id}', 'DetailsReturnPurchase')->name('details.return.purchase');
        Route::get('/invoice/return/purchase/{id}', 'InvoiceReturnPurchase')->name('invoice.return.purchase');
        Route::get('/edit/return/purchase/{id}', 'EditReturnPurchase')->name('edit.return.purchase');
       Route::post('/update/return/purchase/{id}', 'UpdateReturnPurchase')->name('update.return.purchase');
       Route::get('/delete/return/purchase/{id}', 'DeleteReturnPurchase')->name('delete.return.purchase');
});


// <------------------------------- sale------------------------------------------------------- 
Route::controller(SaleController::class)->group(function(){
    Route::get('/all/sale', 'AllSales')->name('all.sale');
    Route::get('/add/sale', 'AddSales')->name('add.sale');   
    Route::post('/store/sale', 'StoreSales')->name('store.sale');
    Route::get('/edit/sale/{id}', 'EditSales')->name('edit.sale');
    Route::post('/update/sale/{id}', 'UpdateSales')->name('update.sale');
    Route::get('/delete/sale/{id}', 'DeleteSales')->name('delete.sale');
    Route::get('/details/sale/{id}', 'DetailsSales')->name('details.sale');
    Route::get('/invoice/sale/{id}', 'InvoiceSales')->name('invoice.sale');
});


// <----------------------------- sales return------------------------------

Route::controller(SaleReturnController::class)->group(function(){
    Route::get('/all/sale/return', 'AllSalesReturn')->name('all.sale.return'); 
      Route::get('/add/sale/return', 'AddSalesReturn')->name('add.sale.return');
    Route::post('/store/sale/return', 'StoreSalesReturn')->name('store.sale.return');
     Route::get('/edit/sale/return/{id}', 'EditSalesReturn')->name('edit.sale.return');
    Route::post('/update/sale/return/{id}', 'UpdateSalesReturn')->name('update.sale.return');
    Route::get('/details/sale/return/{id}', 'DetailsSalesReturn')->name('details.sale.return');
    Route::get('/delete/sale/return/{id}', 'DeleteSalesReturn')->name('delete.sale.return');
});



// <---------------------------------- due amount ---------------------------------- 
Route::controller(SaleReturnController::class)->group(function(){
    Route::get('/due/sale', 'DueSale')->name('due.sale');  
    Route::get('/due/sale/return', 'DueSaleReturn')->name('due.sale.return');
});



// <-------------------------------------- Transfer product from one to another ware house---------------------- 
Route::controller(TransferController::class)->group(function(){
    Route::get('/all/transfer', 'AllTransfer')->name('all.transfer');  
    Route::get('/add/transfer', 'AddTransfer')->name('add.transfer');
    Route::post('/store/transfer', 'StoreTransfer')->name('store.transfer');   
      Route::get('/edit/transfer/{id}', 'EditTransfer')->name('edit.transfer');
    Route::post('/update/transfer/{id}', 'UpdateTransfer')->name('update.transfer');  
        Route::get('/delete/transfer/{id}', 'DeleteTransfer')->name('delete.transfer');
        Route::get('/details/transfer/{id}', 'DetailsTransfer')->name('details.transfer');
});




// <------------------------------------ reports ---------------------------------------------------------- 
Route::controller(ReportController::class)->group(function(){
    Route::get('/all/report', 'AllReport')->name('all.report');   
    Route::get('/filter-purchases', 'FilterPurchases')->name('filter-purchases'); 
    Route::get('/purchase/return/report', 'PurchaseReturnReport')->name('purchase.return.report');
     Route::get('/sale/report', 'SaleReport')->name('sale.report');
    Route::get('/filter-sales', 'FilterSales')->name('filter-sales');   

    Route::get('/sale/return/report', 'SaleReturnReport')->name('sale.return.report');
        Route::get('/product/stock/report', 'ProductStockReport')->name('product.stock.report');
});



// <------------------------------------- spatie permission------------------------------------------- 
Route::controller(RoleController::class)->group(function(){
    Route::get('/all/permission', 'AllPermission')->name('all.permission'); 
    Route::get('/add/permission', 'AddPermission')->name('add.permission');
    Route::post('/store/permission', 'StorePermission')->name('store.permission');
    Route::get('/edit/permission/{id}', 'EditPermission')->name('edit.permission');
    Route::post('/update/permission', 'UpdatePermission')->name('update.permission');
    Route::get('/delete/permission/{id}', 'DeletePermission')->name('delete.permission');
});


// <------- roles- 
Route::controller(RoleController::class)->group(function(){
    Route::get('/all/roles', 'AllRoles')->name('all.roles'); 
    Route::get('/add/roles', 'AddRoles')->name('add.roles');
    Route::post('/store/roles', 'StoreRoles')->name('store.roles');   
    Route::get('/edit/roles/{id}', 'EditRoles')->name('edit.roles');
    Route::post('/update/roles', 'UpdateRoles')->name('update.roles');
    Route::get('/delete/roles/{id}', 'DeleteRoles')->name('delete.roles');

// -------------------------add roles and permission together---------------------------- 
Route::controller(RoleController::class)->group(function(){
    Route::get('/add/roles/permission', 'AddRolesPermission')->name('add.roles.permission'); 
    Route::post('/role/permission/store', 'RolePermissionStore')->name('role.permission.store');  
    Route::get('/all/roles/permission', 'AllRolesPermission')->name('all.roles.permission'); 
    Route::get('/admin/edit/roles/{id}', 'AdminEditRoles')->name('admin.edit.roles'); 
    Route::post('/admin/roles/update/{id}', 'AdminRolesUpdate')->name('admin.roles.update'); 
});



// <----------------------- multi admin----------------------------- 
Route::controller(RoleController::class)->group(function(){
    Route::get('/all/admin', 'AllAdmin')->name('all.admin'); 
    Route::get('/add/admin', 'AddAdmin')->name('add.admin');  
    Route::post('/store/admin', 'StoreAdmin')->name('store.admin');      
     Route::get('/edit/admin/{id}', 'EditAdmin')->name('edit.admin'); 
    Route::post('/update/admin/{id}', 'UpdateAdmin')->name('update.admin'); 
    Route::get('/delete/admin/{id}', 'DeleteAdmin')->name('delete.admin'); 
});





});