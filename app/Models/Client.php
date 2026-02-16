<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Authenticatable
{
    use HasFactory, Notifiable;

    // Fields that can be mass-assigned
    protected $fillable = ['name', 'email', 'password', 'remember_token'];

    // Hidden fields (for security purposes)
    protected $hidden = ['password', 'remember_token'];

    // Relationship with products (assuming `client_product` pivot table)
    public function products()
    {
        return $this->belongsToMany(Product::class, 'client_product')->withPivot('quantity', 'price');
    }
}
