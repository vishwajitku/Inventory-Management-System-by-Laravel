<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function AdminLogout(Request $request){
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function AdminProfile(){

        $id = Auth('web')->id();
        $profileData = User::findOrFail($id); 
        return view('backend.admin.profile_view' , compact('profileData'));
    }

    public function ProfileUpdate(Request $request){
      
        $id = Auth::guard('web')->id(); 

        $profileData = User::findOrFail($id);
        $profileData->name  = $request->name;  
        $profileData->email  = $request->email;  
        $profileData->address  = $request->address;  
        $profileData->description  = $request->description;  
        $profileData->phone  = $request->phone;  

        $oldphoto = $profileData->photo;

        if($request->hasFile('photo')){
            $photo =  $request->file('photo');
            $filename = hexdec(uniqid()).'.'.$photo->getClientOriginalExtension();
            $photo->move(public_path('upload/profile/') , $filename);


            $profileData->photo = $filename;


            if($oldphoto && $oldphoto !== $filename ){
                $fullpath =  public_path('upload/profile/'.$oldphoto);
                if(file_exists($fullpath)){
                    unlink($fullpath);
                }
            }
        }



        $profileData->update();

        $notification = array(
          'message' => 'Profile is updated',
          'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }



    public function ChangePassword(Request $request){
          $request->validate([
             'old_password' => 'required',
             'new_password' => 'required|confirmed'
          ]);

          $id = Auth::guard('web')->id();
          $profileData = User::findOrFail($id);

          if(Hash::check($request->old_password , $profileData->password)){
              $profileData->password = Hash::make($request->new_password);
              $profileData->update();

               $notification = array(
                'message' => 'Password is updated',
                'alert-type' => 'success'
                );

                return redirect()->back()->with($notification);

          }else{
               
               $notification = array(
                'message' => 'Password is incorrect',
                'alert-type' => 'error'
                );

                return redirect()->back()->with($notification);

          }


    }


}
