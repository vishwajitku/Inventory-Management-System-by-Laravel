<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DB;

class RoleController extends Controller
{
    public function AllPermission(){
        $permissions = Permission::all();
        return view('backend.pages.permission.all_permission',compact('permissions')); 
    }
    // End Method   

    public function AddPermission(){ 
        return view('backend.pages.permission.add_permission'); 
    }
    // End Method 

    public function EditPermission($id){
        $permissions = Permission::find($id);
        return view('backend.pages.permission.edit_permission',compact('permissions'));

     }
     // End Method 


       public function StorePermission(Request $request){
        
        Permission::create([
            'name' => $request->name,
            'group_name' => $request->group_name,
        ]);

        $notification = array(
            'message' => 'Permission Inserted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.permission')->with($notification); 
    }
     // End Method 


        public function UpdatePermission(Request $request){
        $per_id = $request->id;

        Permission::find($per_id)->update([
            'name' => $request->name,
            'group_name' => $request->group_name,
        ]);

        $notification = array(
            'message' => 'Permission Updated Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.permission')->with($notification); 
    }
     // End Method 

     public function DeletePermission($id){
        Permission::find($id)->delete();

        $notification = array(
            'message' => 'Permission Deleted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->back()->with($notification); 

     }
      // End Method 






    public function AllRoles(){
        $roles = Role::all();
        return view('backend.pages.role.all_role',compact('roles')); 
    }
    // End Method 

    public function AddRoles(){ 
        return view('backend.pages.role.add_role'); 
    }
    // End Method 

    public function StoreRoles(Request $request){

        Role::create([
            'name' => $request->name, 
        ]);

        $notification = array(
            'message' => 'Role Inserted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.roles')->with($notification); 
    }
     // End Method 



       public function EditRoles($id){
        $roles = Role::find($id);
        return view('backend.pages.role.edit_role',compact('roles'));

     }
     // End Method 

     public function UpdateRoles(Request $request){
        $role_id = $request->id;

        Role::find($role_id)->update([
            'name' => $request->name, 
        ]);

        $notification = array(
            'message' => 'Role Updated Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.roles')->with($notification); 
    }
     // End Method 

       public function DeleteRoles($id){
        Role::find($id)->delete();

        $notification = array(
            'message' => 'Role Deleted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->back()->with($notification); 

     }
      // End Method 

 

    //   <----------------------------------- add roles and permission together------------------------ 
    public function AddRolesPermission(){
        $roles = Role::all();
        $permissions = Permission::all()->groupBy('group_name');        
        return view('backend.pages.rolesetup.add_roles_permission',compact('roles','permissions'));

    }
     // End Method    


   public function RolePermissionStore(Request $request){
            $request->validate([
            'role_id' => 'required',
            'permissions' => 'required|array'
        ]);


        // removing the old 
        DB::table('role_has_permissions')->where('role_id' , $request->role_id)->delete();


         // bulk insert
              $data = [];
         foreach($request->permissions as $key=> $item ){             
              $data[]  = [
                'role_id'  => $request->role_id,
                'permission_id' => $item
              ];            
         }

          DB::table('role_has_permissions')->insert($data);

        $notification = array(
            'message' => 'Role Permission Added Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.roles')->with($notification); 
   }  



      public function AllRolesPermission(){
        $roles = Role::all();
        return view('backend.pages.rolesetup.all_roles_permission',compact('roles'));
      }
      // End Method


      public function AdminEditRoles($role_id){
            $role = Role::findOrFail($role_id);

            $permissions = Permission::all()->groupBy('group_name');

            $assign = DB::table('role_has_permissions')
                    ->where('role_id' , $role_id)
                    ->pluck('permission_id')
                    ->toArray();

              return view('backend.pages.rolesetup.edit_roles_permission', compact(
                'role',
                'permissions',
                'assign'
            ));        
      }

     public function AdminRolesUpdate(Request $request ,$role_id){
         $request->validate([
            'role_id' => 'required',
            'permissions' => 'required|array'
        ]);


        // removing the old 
        DB::table('role_has_permissions')->where('role_id' , $request->role_id)->delete();


         // bulk insert
              $data = [];
         foreach($request->permissions as $key=> $item ){             
              $data[]  = [
                'role_id'  => $request->role_id,
                'permission_id' => $item
              ];            
         }

          DB::table('role_has_permissions')->insert($data);

        $notification = array(
            'message' => 'Role Permission Added Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.roles.permission')->with($notification); 

     }       

      
// <---------------------------------------- multi admin---------------------------- 

    public function AllAdmin(){
        $role = Role::all();
        $alladmin = User::has('roles')->latest()->get();
        return view('backend.pages.admin.all_admin',compact('alladmin')); 
    }
    // End Method

      public function AddAdmin(){
        $roles = Role::all();
        return view('backend.pages.admin.add_admin',compact('roles')); 
    }
    // End Method



 public function StoreAdmin(Request $request){

        if ($request->roles) {
                $role = Role::where('id',$request->roles)->where('guard_name','web')->first();
        }
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);      
        $user->role = $role->name;  
        $user->save();
      
           
            if ($role) {
                $user->assignRole($role->name);
            }            

        


        $notification = array(
            'message' => 'New Admin Inserted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.admin')->with($notification); 

    }
     // End Method



    public function EditAdmin($id){
        $admin = User::find($id);
        $roles = Role::all();
        return view('backend.pages.admin.edit_admin',compact('admin','roles')); 
    }
    // End Method

    public function UpdateAdmin(Request $request,$id){

        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email; 
        $user->role = 'admin';
        $user->save();
        
        $user->roles()->detach();

        if ($request->roles) {
            $role = Role::where('id',$request->roles)->where('guard_name','web')->first();
            if ($role) {
                $user->assignRole($role->name);
            }
        }

        $notification = array(
            'message' => 'New Admin Updated Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.admin')->with($notification); 

    }
     // End Method

    public function DeleteAdmin($id){

        $admin = User::find($id);
        if (!is_null($admin)) {
            $admin->delete();
        }

        $notification = array(
            'message' => ' Admin Deleted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->back()->with($notification); 

    }
     // End Method


}







