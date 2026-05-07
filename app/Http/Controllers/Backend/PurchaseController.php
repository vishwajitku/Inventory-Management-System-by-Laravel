<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\WareHouse;
use App\Models\PurchaseItem;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;

class PurchaseController extends Controller
{
    public function AllPurchase(){
       $data = Purchase::latest()->get();
       return view('backend.purchase.all_purchase' , compact('data'));
    }

        public function AddPurchase(){
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();
        return view('backend.purchase.add_purchase',compact('suppliers','warehouses'));
    }
     // End Method 


     public function PurchaseProductSearch(Request $request){
           $query =  $request->input('query');
           $warehouse_id = $request->input('warehouse_id');

           // we use when() , beacuse the codition if  else can occurred but we make warehosue_id required then there is no need for when
           $products = Product::where(function ($q) use ($query){
                $q->where('name' , 'like' , "%{$query}%")
                ->orWhere('code' , 'like' , "%{$query}%");
           })
           ->when($warehouse_id , function ($q) use ($warehouse_id){
                $q->where('warehouse_id' , $warehouse_id);
           })
           ->select('id' , 'name','code' , 'price' , 'product_qty')
           ->limit(10)
           ->get();

         return response()->json($products);          
     }



     public function storePurchase(Request $request){
             
       $request->validate([
          'date' => 'required|date',
          'status' => 'required',
          'supplier_id' => 'required',
          'warehouse_id' => 'required',
          'payment_method' => 'required',
          'products' => 'required|array|min:1',
          ]);


     DB::transaction(function () use ($request) {

       $grandTotal = 0;

       $purchase = Purchase::create([
          'date'  => $request->date,
          'warehouse_id'  => $request->warehouse_id,
          'supplier_id'  => $request->supplier_id,
          'discount'   => $request->discount ?? 0,
          'shipping'   =>  $request->shipping  ?? 0,
          'payment_method'   =>  $request->payment_method  ?? 'Cash',
          'status'   => $request->status,
          'note'     => $request->note,
          'grand_total' => 0, 
       ]);


     //   <----- adding purchaseitem -------------- 
     foreach($request->products as $productData){

         $product = Product::findOrFail($productData['id']);
        $netUnitCost = $productData['net_unit_cost'] ?? $product->price;

        if ($netUnitCost === null) {
            abort(403);
        }
                  $subtotal = ($netUnitCost * $productData['quantity']) - ($productData['discount'] ?? 0);
                  $grandTotal += $subtotal;

               PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $productData['id'],
                    'net_unit_cost' => $netUnitCost,
                    'stock' => $product->product_qty + $productData['quantity'],
                    'quantity' => $productData['quantity'],
                    'discount' => $productData['discount'] ?? 0,
                    'subtotal' => $subtotal, 
               ]);

          $product->increment('product_qty', $productData['quantity']); 

     }


    $shipping = $request->shipping ?? 0;
          $discount = $request->discount ?? 0;

          $purchase->update([
          'grand_total' => $grandTotal + $shipping - $discount
          ]);

     });


         $notification = array(
        'message' => 'Purchase Stored Successfully',
        'alert-type' => 'success'
     ); 
     return redirect()->route('all.purchase')->with($notification);  



     }




     public function EditPurchase($id){
        $editData = Purchase::with('purchaseItems.product')->findOrFail($id);
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();
        return view('backend.purchase.edit_purchase',compact('editData','suppliers','warehouses'));
    }
    // End Method 




    public function UpdatePurchase(Request $request, $id){
        
          $request->validate([
            'date' => 'required|date',
            'status'  => 'required',
          ]);


          DB::beginTransaction();
  try {
            $purchase = Purchase::findOrFail($id);

                $purchase->update([
                    'date' => $request->date,
                    'warehouse_id' => $request->warehouse_id,
                    'supplier_id' => $request->supplier_id,
                    'discount' => $request->discount ?? 0,
                    'shipping' => $request->shipping ?? 0,
                    'status' => $request->status,
                    'note' => $request->note,
                    'grand_total' => $request->grand_total, 
                ]);

            // decrement stock 
            $oldPurchaseItems = PurchaseItem::where('purchase_id',$purchase->id)->get();

            foreach($oldPurchaseItems as $oldItem){
                $product = Product::find($oldItem->product_id);
                if ($product) {
                    $product->decrement('product_qty',$oldItem->quantity);
                    // Decrement old quantity 
                }
            }

            PurchaseItem::where('purchase_id',$purchase->id)->delete();


        foreach($request->products as $product_id => $productData){

            $product = Product::find($product_id);
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $product_id,
                'net_unit_cost' => $productData['net_unit_cost'],
                'stock' => $product->product_qty + $productData['quantity'],
                'quantity' => $productData['quantity'],
                'discount' => $productData['discount'] ?? 0,
                'subtotal' => $productData['subtotal'],  
            ]);

            /// Update product stock by incremeting new quantity 
            $product = Product::find($product_id);
            if ($product) {
                $product->increment('product_qty',$productData['quantity']);
                // Increment new quantity
            } 
        }



       DB::commit();
       $notification = array(
           'message' => 'Purchase Updated Successfully',
           'alert-type' => 'success'
        ); 
        return redirect()->route('all.purchase')->with($notification);  

  } catch (\Throwable $th) {
             DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
  }           

    }



    public function DetailsPurchase($id){
        $purchase = Purchase::with(['supplier','purchaseItems.product'])->find($id);
        return view('backend.purchase.purchase_details',compact('purchase'));

    }
     // End Method     




    public function InvoicePurchase($id){
        $purchase = Purchase::with(['supplier','warehouse','purchaseItems.product'])->find($id);

        $pdf = Pdf::loadView('backend.purchase.invoice_pdf',compact('purchase'));
        return $pdf->download('purchase_'.$id.'.pdf');

    }
     // End Method
     
     

        public function DeletePurchase($id){
        try {
          DB::beginTransaction();
          $purchase = Purchase::findOrFail($id);
          $purchaseItems = PurchaseItem::where('purchase_id',$id)->get();

          foreach($purchaseItems as $item){
            $product = Product::find($item->product_id);
            if ($product) {
                $product->decrement('product_qty',$item->quantity);
            }
          }
          PurchaseItem::where('purchase_id',$id)->delete();
          $purchase->delete();
          DB::commit();

          $notification = array(
            'message' => 'Purchase Deleted Successfully',
            'alert-type' => 'success'
         ); 
         return redirect()->route('all.purchase')->with($notification);  
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
          }  
    }
    // End Method 

}



