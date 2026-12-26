<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use HasOptionalTitle;

    protected $fillable = [
        'name',
        'slug',
        'images',
        'description',
        'price',
        'devise',
        'stock',
        'is_active',
        'category_product_id',
    ];
    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];
    public function category()
    {
       return $this->belongsTo(CategoryProduct::class, 'category_product_id');
    }

    /** « 21 USD », « 21,50 USD » */
    public function priceLabel(): string
    {
        $price = (float) $this->price;

        return trim(number_format($price, floor($price) === $price ? 0 : 2, ',', "\u{202f}").' '.$this->devise);
    }

    public static function untitled(): string
    {
        return 'Produit';
    }

    public static function titleField(): string
    {
        return 'name';
    }
}
