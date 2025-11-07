<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use DB;

class CheckoutController extends Controller
{
    public function store(Request $r)
    {
        $cart = session('cart', []);
        if(empty($cart)) return back()->with('error','Keranjang kosong');

        DB::transaction(function() use($cart){
            $total = array_sum(array_map(fn($i)=>$i['price']*$i['qty'],$cart));
            $order = Order::create(['user_id'=>auth()->id(),'total'=>$total,'status'=>'paid']);

            foreach($cart as $pid=>$item){
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$pid,
                    'qty'=>$item['qty'],
                    'price'=>$item['price']
                ]);
                // update stock
                $p = Product::find($pid);
                if($p) $p->decrement('stock',$item['qty']);
            }
        });

        session()->forget('cart');
        return redirect()->route('orders.index')->with('success','Checkout berhasil.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $cart = session('cart', []);
        if(empty($cart)){
            return redirect()->back()->with('error','Keranjang kosong.');
        }

        DB::beginTransaction();
        try {
            $total = 0;
            foreach($cart as $item){
                $total += $item['price'] * $item['qty'];
            }

            // Buat order
            $order = Order::create([
                'user_id'=>auth()->id(),
                'total'=>$total,
                'status'=>'paid',
            ]);

            // Buat order items
            foreach($cart as $pid=>$item){
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$pid,
                    'qty'=>$item['qty'],
                    'price'=>$item['price'],
                ]);
            }

            // Kosongkan keranjang
            session()->forget('cart');

            DB::commit();
            return redirect()->route('orders.index')->with('success','Checkout berhasil.');

        } catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Terjadi kesalahan: '.$e->getMessage());
        }
    }
}
