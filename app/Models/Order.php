<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Nama tabel sesuai project
    protected $table = 'orders';

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'payment_status',
        'shipping_status',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke OrderItem
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Relasi ke FinancialReport
    public function financialReports()
    {
        return $this->hasMany(FinancialReport::class, 'order_id');
    }
}
