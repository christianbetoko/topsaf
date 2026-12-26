<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    use HasFactory;
    use HasOptionalTitle;

    protected $fillable = [
        'name',
        'slug',
    ];


    

     public function products()
    {
        return $this->hasMany(Product::class);
    }

    public static function untitled(): string
    {
        return 'Catégorie';
    }

    public static function titleField(): string
    {
        return 'name';
    }
}
