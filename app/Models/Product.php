<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'description', 'quantity','category', 'image'];

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_product')->withPivot('quantity', 'price');
    }
  
}
