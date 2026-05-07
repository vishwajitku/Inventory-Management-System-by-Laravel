<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
class CustomerController extends Controller
{
    public function AllCustomer(){
        $customers = Customer::latest()->get();
        return view('backend.customer.all_customers' ,  compact('customers'));
    }


     public function AddCustomer(){
        return view('backend.customer.add_customer');
    }


    public function AddStoreCustomer(Request $request){
        $request->validate([
            'name' => 'required|string|max:225',
            'email' => 'required|email|unique:suppliers,email|max:225',
            'phone' => 'required|digits_between:10,15',
            'address' => 'required|string',
        ]);
        
        $data =  new Customer();  
        $data->name = $request->name;
        $data->phone = $request->phone;
        $data->email = $request->email;
        $data->address = $request->address;
        $data->save();

       
            $notification = array(
                'message' => 'Customer is inserted',
                'alert-type' => 'success'
            );
            return redirect()->route('all.customers')->with($notification);
        
    }

    

    public function EditCustomer($id){
        $customer =  Customer::findOrFail($id);  
        return view('backend.customer.edit_customer' , compact('customer'));  
    }



    public function EditStoreCustomer(Request $request , $id){
                $data = Customer::findOrFail($id);  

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
                    'message' => 'Customer is updated',
                    'alert-type' => 'success'
                );
                return redirect()->route('all.customers')->with($notification);        
    }    


    
   public function DeleteCustomer($id){
    Customer::findOrFail($id)->delete();  

     $notification = array(
        'message' => 'customer is Deleted',
        'alert-type' => 'success'
     );
        return redirect()->route('all.customers')->with($notification);
    }

}
