<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductParameterValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'parameter_id',
        'value',
    ];

    /**
     * Get the product that owns this parameter value.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the parameter definition.
     */
    public function parameter()
    {
        return $this->belongsTo(Parameter::class);
    }
}
