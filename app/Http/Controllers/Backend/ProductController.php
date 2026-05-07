<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\WareHouse;
use App\Models\ProductImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
class ProductController extends Controller
{
    
    public function AllCategories(){
         $categories = ProductCategory::latest()->get();
         return view('backend.category.all_categories' ,  compact('categories'));
    }

    public function AddStoreCategory(Request $request){
         $data = new ProductCategory();
         $data->category_name = $request->category_name;
         $data->category_slug = strtolower(str_replace(' ','-',$request->category_name));
         $data->save();

         $notification = [
           'message' => 'category is inserted',
           'alert-type' => 'success'
         ];

         return redirect()->back()->with($notification);
    }


    public function EditCategory($id){
        $data = ProductCategory::findOrFail($id);
        return response()->json($data);
    }


    public function EditStoreCategory(Request $request){
          $id = $request->category_name_id;
          $data = ProductCategory::findOrFail($id);
                   
         $data->category_name = $request->category_name;
         $data->category_slug = strtolower(str_replace(' ','-',$request->category_name));
         $data->update();

          $notification = [
           'message' => 'category is updated',
           'alert-type' => 'success'
         ];

         return redirect()->back()->with($notification);
    }

    public function DeleteCategory($id){
          $data = ProductCategory::findOrFail($id);
          $data->delete();

        $notification = [
           'message' => 'category is deleted',
           'alert-type' => 'success'
         ];

         return redirect()->back()->with($notification);
    }



    public function AllProducts(){
       $products = Product::latest()->get();
                return view('backend.product.all_products' ,  compact('products'));
    }

    public function AddProduct(){
        $categories = ProductCategory::all();
        $brands = brand::all();
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();

                return view('backend.product.add_product' ,  
                compact('categories', 'brands' , 'suppliers' , 'warehouses'));
      
    }


    public function AddStoreProduct(Request $request){
         $data  =  new Product();
         $data->name = $request->name;
         $data->code = $request->code;
         $data->category_id = $request->category_id;
         $data->brand_id = $request->brand_id;
         $data->price = $request->price;
         $data->stock_alert = $request->stock_alert;
         $data->note = $request->note;
         $data->warehouse_id = $request->warehouse_id;
         $data->supplier_id = $request->supplier_id;
         $data->product_qty = $request->product_qty;
         $data->status = $request->status;
         $data->save();

          if($request->hasFile('image')){

             foreach($request->file('image') as $image){
                    $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                        // foldersave
                    $manager = new ImageManager( new Driver() );
                    $manager->read($image)->resize(150,150)->save(public_path('upload/productimg/'.$filename));

                    // database save 
                    $save_url =  'upload/productimg/'.$filename;            
                    
                    ProductImage::create([
                      'product_id' => $data->id,
                      'image' => $save_url
                    ]);
             }   
          }

          $notification = array(
         'message' => 'Product is Created',
         'alert-type' => 'success'
         );
        return redirect()->route('all.products')->with($notification);   
     
    }



    public function EditProduct($id){
        $product = Product::findOrFail($id);
        $categories = ProductCategory::all();
        $brands = brand::all();
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();

        return view('backend.product.edit_product' ,  
                compact('product', 'categories', 'brands' , 'suppliers' , 'warehouses'));
    }


    public function EditStoreProduct(Request $request , $id){
         $data  =  Product::findOrFail($id);
         $data->name = $request->name;
         $data->code = $request->code;
         $data->category_id = $request->category_id;
         $data->brand_id = $request->brand_id;
         $data->price = $request->price;
         $data->stock_alert = $request->stock_alert;
         $data->note = $request->note;
         $data->warehouse_id = $request->warehouse_id;
         $data->supplier_id = $request->supplier_id;
         $data->product_qty = $request->product_qty;
         $data->status = $request->status;
         $data->save();


            if($request->hasFile('image')){

             foreach($request->file('image') as $image){
                    $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                        // foldersave
                    $manager = new ImageManager( new Driver() );
                    $manager->read($image)->resize(150,150)->save(public_path('upload/productimg/'.$filename));

                    // database save 
                    $save_url =  'upload/productimg/'.$filename;   
                                                 
                    ProductImage::create([
                      'product_id' => $data->id,
                      'image' => $save_url
                    ]);

                  

             }   
          }


          if($request->remove_image != null){
              foreach($request->remove_image as $remove){
                   $meta = ProductImage::findOrFail($remove);
                   $old_image = $meta->image;
                   $meta->delete();
                  //  unlinking 
                   if(file_exists(public_path($old_image))){
                            unlink(public_path($old_image));
                    }
              }
          }
        $notification = array(
         'message' => 'Product is Updated',
         'alert-type' => 'success'
         );
        return redirect()->route('all.products')->with($notification);    

    
  }



  public function DeleteProduct($id){
        $data =  Product::findOrFail($id);
         
        $meta = ProductImage::where('product_id' , $id)->get();

        foreach($meta as $met){
           if(file_exists($met->image)){
                unlink($met->image);                
           }
           $met->delete();
        }
        $data->delete();

       $notification = array(
         'message' => 'Product is Deleted',
         'alert-type' => 'success'
         );
        return redirect()->route('all.products')->with($notification);    
   
  }


  public function DetailsProduct($id){
        $product = Product::findOrFail($id);
        $categories = ProductCategory::all();
        $brands = brand::all();
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();

        return view('backend.product.details_product' ,  
                compact('product', 'categories', 'brands' , 'suppliers' , 'warehouses'));        

  }


}
