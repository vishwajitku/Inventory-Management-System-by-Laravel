<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function AllSuppliers(){
        $suppliers = Supplier::latest()->get();
        return view('backend.supplier.all_suppliers' ,  compact('suppliers'));
    }

    public function AddSupplier(){
        return view('backend.supplier.add_supplier');
    }


    public function AddStoreSupplier(Request $request){
        $request->validate([
            'name' => 'required|string|max:225',
            'email' => 'required|email|unique:suppliers,email|max:225',
            'phone' => 'required|digits_between:10,15',
            'address' => 'required|string',
        ]);
        
        $data =  new Supplier();  
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->address = $request->address;
        $data->save();

       
            $notification = array(
                'message' => 'Supplier is inserted',
                'alert-type' => 'success'
            );
            return redirect()->route('all.suppliers')->with($notification);
        
    }

    

    public function EditSupplier($id){
        $supplier =  Supplier::findOrFail($id);  
        return view('backend.supplier.edit_supplier' , compact('supplier'));  
    }



    public function EditStoreSupplier(Request $request , $id){
                $data = Supplier::findOrFail($id);  

               $request->validate([
                    'name' => 'required|string|max:225',
                    'email' => 'required|email|max:225',
                    'phone' => 'required|digits_between:10,15',
                    'address' => 'required|string',
                ]);
        
                $data->name = $request->name;
                $data->phone = $request->phone;
                $data->email = $request->email;
                $data->address = $request->address;
                $data->update();  

                $notification = array(
                    'message' => 'Supplier is updated',
                    'alert-type' => 'success'
                );
                return redirect()->route('all.suppliers')->with($notification);        
    }    


    
   public function DeleteSupplier($id){
    Supplier::findOrFail($id)->delete();  

     $notification = array(
        'message' => 'supplier is Deleted',
        'alert-type' => 'success'
     );
        return redirect()->route('all.suppliers')->with($notification);
    }
 
}
