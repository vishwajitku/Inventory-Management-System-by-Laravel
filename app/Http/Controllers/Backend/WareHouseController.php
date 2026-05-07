<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WareHouse;

class WareHouseController extends Controller
{
    public function AllWareHouse(){
         $warehouse = WareHouse::latest()->get();
         return view('backend.warehouse.all_warehouse' ,  compact('warehouse'));
    }



    public function AddWareHouse(){
         return view('backend.warehouse.add_warehouse');
    }


    public function AddStoreWareHouse(Request $request){
        $request->validate([
            'name' => 'required|string|max:225',
            'email' => 'required|email|unique:ware_houses,email|max:225',
            'phone' => 'required|digits_between:10,15',
            'city' => 'required|string|max:225',
        ]);
        
        $data =  new WareHouse();  
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->city = $request->city;
        $data->save();

       
            $notification = array(
                'message' => 'Warehouse is inserted',
                'alert-type' => 'success'
            );
            return redirect()->route('all.warehouse')->with($notification);
        
    }



   public function EditWareHouse($id){
        $warehouse =  WareHouse::findOrFail($id);  
        return view('backend.warehouse.edit_warehouse' , compact('warehouse'));  
    }


    

    public function EditStoreWareHouse(Request $request , $id){
                $data = WareHouse::findOrFail($id);  

                $request->validate([
                        'name' => 'required|string|max:225',
                        'email' => 'required|email|max:225',
                        'phone' => 'required|digits_between:10,15',
                        'city' => 'required|string|max:225',
                    ]);
        
                $data->name = $request->name;
                $data->phone = $request->phone;
                $data->email = $request->email;
                $data->city = $request->city;
                $data->update();  
                $data->save();

                $notification = array(
                    'message' => 'Warehouse is inserted',
                    'alert-type' => 'success'
                );
                return redirect()->route('all.warehouse')->with($notification);        
    }


 public function DeleteWareHouse($id){
    WareHouse::findOrFail($id)->delete();  

     $notification = array(
        'message' => 'Warehouse is Deleted',
        'alert-type' => 'success'
     );
        return redirect()->route('all.warehouse')->with($notification);
    }



}
