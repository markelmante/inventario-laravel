<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Supplier extends Model
{
    use HasFactory;

    // Los campos que permites llenar (según tu migración)
    protected $fillable = ['name', 'contact_person', 'phone', 'email'];

    /**
     * Relación Muchos a Muchos con Producto
     */
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(related: Producto::class, table: 'product_supplier', foreignPivotKey: 'supplier_id', relatedPivotKey: 'product_id');
    }
}