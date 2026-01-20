<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;
        protected $fillable = [
            'category_id',
            'content'
        ];

        public function category()
        {
            return $this->belongsTo(Category::class);
        }

        public function scopeCategorySearch($query, $categoryId)
        {
            if (!empty($category_id)) {
                $query->where('category_id', $categoryId);
            }
        }

        public function scopeKeywordSearch($query, $keyword)
        {
            if (!empty($keyword)) {
                $query->where('content', 'like', '%' . $keyword . '%');
            }
        }
}
