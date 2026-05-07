<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\Customer;  
use App\Models\WareHouse;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Sale; 
use App\Models\SaleItem; 
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Transfer; 
use App\Models\TransferItem; 

class TransferController extends Controller
{
        public function AllTransfer(){
        $allData = Transfer::with(['transferItems.product'])->orderBy('id','desc')->get();        
        return view('backend.transfer.all_transfer',compact('allData')); 
    }

    // End Method 

        public function AddTransfer(){
        $warehouses = WareHouse::all();
        return view('backend.transfer.add_transfer',compact('warehouses'));
    }
    // End Method 


       public function StoreTransfer(Request $request){

        $request->validate([
            'date' => 'required|date',
            'status' => 'required', 
        ]);

    try {

        DB::beginTransaction(); 

        $transfer = Transfer::create([
            'date' => $request->date,
            'from_warehouse_id' => $request->from_warehouse_id,
            'to_warehouse_id' => $request->to_warehouse_id,
            'discount' => $request->discount ?? 0,
            'shipping' => $request->shipping ?? 0,
            'status' => $request->status,
            'note' => $request->note,
            'grand_total' => 0, 

        ]);

        /// Store Sales Items & Update Stock 
    foreach($request->products as $productData){
        $product = Product::findOrFail($productData['id']);
        $netUnitCost = $product->price; 
        $quantity = $productData['quantity'];
        $discount = $productData['discount'];
        $subtotal = ($netUnitCost * $quantity) - $discount; 

        TransferItem::create([
            'transfer_id' => $transfer->id,
            'product_id' => $productData['id'],
            'net_unit_cost' => $netUnitCost,
            'stock' => $product->product_qty,
            'quantity' => $quantity,
            'discount' => $discount,
            'subtotal' => $subtotal, 
        ]);

        /// Decrement stock form 'from_warehouse'
        Product::where('id',$productData['id'])
            ->where('warehouse_id', $request->from_warehouse_id)
            ->decrement('product_qty',$quantity);

        // Check if the product exists in to_warehouse 

        $existingProduct = Product::where('name',$product->name)
            ->where('brand_id', $product->brand_id)
            ->where('warehouse_id', $request->to_warehouse_id)
            ->first();

        if ($existingProduct) {
            $existingProduct->increment('product_qty',$quantity);
        } else {
            // if not exists then create new product without code 
            Product::create([
               'name'         => $product->name,
                'code'         => $product->code ?? null,

               'category_id'  => $product->category_id ?? null,
               'brand_id'     => $product->brand_id ?? null,
               'warehouse_id' => $request->to_warehouse_id,
               'supplier_id'  => $product->supplier_id ?? null,

                'price'        => $product->price ?? 0,
                'stock_alert'  => $product->stock_alert ?? 0,
                'product_qty'  => $quantity,

                'discount'     => $product->discount ?? 0,
                 'note'         => $product->note ?? null,

                'status'       => 'Pending', // or 'active' based on your logic
                 'active'       => '1',

                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } 
        
    }
 
    DB::commit();

    $notification = array(
        'message' => 'Transfer Complete Successfully',
        'alert-type' => 'success'
     ); 
     return redirect()->route('all.transfer')->with($notification);  

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
      } 
    }
    // End Method 




     public function EditTransfer($id){
        $editData = Transfer::with(['fromWarehouse','toWarehouse','transferItems.product'])->findOrFail($id);
        $warehouses = WareHouse::all();
        return view('backend.transfer.edit_transfer',compact('warehouses','editData')); 

    }
        // End Method 


      public function UpdateTransfer(Request $request, $id){

        try {

         DB::beginTransaction();

         $transfer = Transfer::findOrFail($id);

         // Restore previous stock
         $oldTransferItems = TransferItem::where('transfer_id', $transfer->id)->get();
         

         foreach($oldTransferItems as $oldItem){
            $product_t =  Product::find($oldItem->product_id);

            Product::where('name',$product_t->name)
                ->where('warehouse_id',$transfer->from_warehouse_id)
                ->increment('product_qty',$oldItem->quantity);

            Product::where('name',$product_t->name)
            ->where('warehouse_id',$transfer->to_warehouse_id)
            ->decrement('product_qty',$oldItem->quantity);

            /// Delete odl transfer items to prevent duplicate entries 
            TransferItem::where('transfer_id',$transfer->id)->delete();

            // update the transfer record
            $transfer->update([
            'date' => $request->date, 
            'discount' => $request->discount ?? 0,
            'shipping' => $request->shipping ?? 0,
            'status' => $request->status,
            'note' => $request->note,
            'grand_total' => $request->grand_total, 
            ]);

            /// add new transfer items
          foreach($request->products as $productId => $productData){
            $product = Product::find($productId);
            if (!$product) {
                throw new \Exception("Product id not found");
            }
            // Create new Transfer item in transfer item table 
            $transferItem = TransferItem::create([
                'transfer_id' => $transfer->id,
                'product_id' => $productId,
                'net_unit_cost' => $product->price ?? 0,
                'stock' => $product->product_qty,
                'quantity' => $productData['quantity'],
                'discount' => $productData['discount'] ?? 0,
                'subtotal' => $productData['subtotal'] ?? 0,
            ]);

            Product::where('name',$product->name)
            ->where('warehouse_id',$transfer->from_warehouse_id)
            ->decrement('product_qty',$productData['quantity']);
            /// Sending warehouse  quantity

            Product::where('name',$product->name)->where('warehouse_id',$transfer->to_warehouse_id)
            ->increment('product_qty',$productData['quantity']);
                /// receiving warehouse  quantity 
          }

          DB::commit();

            $notification = array(
                'message' => 'Transfer Updated Successfully',
                'alert-type' => 'success'
            ); 
            return redirect()->route('all.transfer')->with($notification);  
         } 
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
          }

    }
     // End Method 



       public function DeleteTransfer($id){

        try {
          DB::beginTransaction();
          $transfer = Transfer::findOrFail($id);
          $transferItems = TransferItem::where('transfer_id',$transfer->id)->get();

          foreach($transferItems as $item){
            Product::where('id',$item->product_id)
            ->where('warehouse_id',$transfer->from_warehouse_id)
            ->increment('product_qty',$item->quantity);
            /// Sending warehouse  quantity

            Product::where('warehouse_id',$transfer->to_warehouse_id)
            ->decrement('product_qty',$item->quantity);
                /// receiving warehouse  quantity 

          }
          TransferItem::where('transfer_id',$transfer->id)->delete();
          $transfer->delete();
          DB::commit();

          $notification = array(
            'message' => 'Transfer Deleted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.transfer')->with($notification);  
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
          }  
    }
    // End Method 














     public function DetailsTransfer($id){
    $transfer = Transfer::with(['transferItems.product'])->findOrFail($id);
    return view('backend.transfer.details_transfer',compact('transfer'));

   }
    // End Method 

}
