<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'invoice_number', 'date', 'tva_rate'];

    protected $casts = [
        'date' => 'date',
        'tva_rate' => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot('quantity', 'unit_price');
    }

    public function getTotalHtAttribute(): float
    {
        return $this->products->sum(function ($product) {
            return $product->pivot->quantity * $product->pivot->unit_price;
        });
    }

    public function getTvaAmountAttribute(): float
    {
        return $this->total_ht * $this->tva_rate / 100;
    }

    public function getTotalTtcAttribute(): float
    {
        return $this->total_ht + $this->tva_amount;
    }
}
