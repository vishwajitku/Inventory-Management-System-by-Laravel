<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class BrandController extends Controller
{
    public function AllBrands(){
        $brands = Brand::latest()->get();
        return view('backend.brand.all_brands' ,  compact('brands'));
    }

    public function AddBrand(){
                return view('backend.brand.add_brand');
    }

    public function AddStoreBrand(Request $request){
        $data =  new Brand();  

        if($request->hasFile('image')){
            $image  = $request->file('image');

            $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            // foldersave
            $manager = new ImageManager( new Driver() );
            $manager->read($image)->resize(100,90)->save(public_path('upload/brands/'.$filename));
          

            // database save 
            $save_url =  'upload/brands/'.$filename;
            $data->image = $save_url;

    
        }
        
        $data->name = $request->name;
         $data->save();

       
     $notification = array(
        'message' => 'Brand is inserted',
        'alert-type' => 'success'
     );

       return redirect()->route('all.brands')->with($notification);
   
    }



    public function EditBrand($id){
        $brand =  Brand::findOrFail($id);  
        return view('backend.brand.edit_brand' , compact('brand'));  
    }

    public function EditStoreBrand(Request $request , $id){
                $data = Brand::findOrFail($id);  

                if($request->hasFile('image')){
                    $image  = $request->file('image');

                    $filename = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                    // foldersave
                    $manager = new ImageManager( new Driver() );
                    $manager->read($image)->resize(100,90)->save(public_path('upload/brands/'.$filename));
                
                    // unlinking image 
                        if(file_exists($data->image)){
                            unlink($data->image);
                        }

                    // database save 
                    $save_url =  'upload/brands/'.$filename;
                    $data->image = $save_url;
                }
                
                $data->name = $request->name;
                $data->save();

            
            $notification = array(
                'message' => 'Brand is inserted',
                'alert-type' => 'success'
            );

            return redirect()->route('all.brands')->with($notification);
                
        
    }

    public function DeleteBrand($id){
        $brand =  Brand::findOrFail($id);  

       $oldphoto =  $brand->image;
    // unlinking image 
        if(file_exists($oldphoto)){
            unlink($oldphoto);
        }
    

    $brand->delete();
        
        $notification = array(
        'message' => 'Brand is Deleted',
        'alert-type' => 'success'
     );
        return redirect()->route('all.brands')->with($notification);
    }



}
