<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable=['user_id','order_number','sub_total','quantity','delivery_charge','status','total_amount','first_name','last_name','country','post_code','address1','address2','phone','email','payment_method','payment_status','payment_reference','idempotency_key','shipping_id','coupon'];

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, 'order_id')->orderBy('created_at', 'asc');
    }

    public function recordStatus(?string $fromStatus, string $toStatus, ?int $changedBy = null, ?string $note = null): OrderStatusHistory
    {
        return $this->statusHistories()->create([
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'changed_by' => $changedBy,
            'note' => $note,
        ]);
    }

    public function restoreReservedStock(): void
    {
        $rows = $this->items()->with(['product', 'variant'])->get();
        if ($rows->isEmpty()) {
            $rows = $this->cart()->with(['product', 'variant'])->get();
        }

        foreach ($rows as $row) {
            if ($row->variant) {
                $row->variant->increment('stock', $row->quantity);
            }
            if ($row->product) {
                $row->product->increment('stock', $row->quantity);
            }
        }
    }

    public function cart_info(){
        return $this->hasMany('App\Models\Cart','order_id','id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id')->orderBy('id', 'asc');
    }
    public static function getAllOrder($id){
        return Order::with('cart_info')->find($id);
    }
    public static function countActiveOrder(){
        $data=Order::count();
        if($data){
            return $data;
        }
        return 0;
    }
    public function cart(){
        return $this->hasMany(Cart::class);
    }

    public function shipping(){
        return $this->belongsTo(Shipping::class,'shipping_id');
    }
    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }
    public static function countNewReceivedOrder(){
        $data = Order::where('status', 'new')->count();
        return $data;
    }
    public static function countProcessingOrder(){
        $data = Order::where('status', 'process')->count();
        return $data;
    }
    public static function countDeliveredOrder(){
        $data = Order::where('status', 'delivered')->count();
        return $data;
    }
    public static function countCancelledOrder(){
        $data = Order::where('status', 'cancel')->count();
        return $data;
    }
    

}
