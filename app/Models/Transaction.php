<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $account_id
 * @property int $category_id
 * @property int|null $wishlist_id
 * @property string $type
 * @property float $amount
 * @property \Illuminate\Support\Carbon $date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Account $account
 * @property-read \App\Models\Category $category
 * @property-read \App\Models\TransactionDetail|null $detail
 * @property-read \App\Models\Wishlist|null $wishlist
 */
class Transaction extends Model
{
    protected $fillable = ['user_id', 'account_id', 'category_id', 'wishlist_id', 'type', 'amount', 'date'];

    protected $casts = ['date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function detail()
    {
        return $this->hasOne(TransactionDetail::class);
    }

    public function wishlist()
    {
        return $this->belongsTo(Wishlist::class);
    }
}
