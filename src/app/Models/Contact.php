<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function scopeCategorySearch($query, $category_id) {
        if(!empty($category_id)) {
            $query->where('category_id', $category_id);
        }
    }

    public function scopeFirstNameSearch($query, $first_name) {
        if(!empty($first_name)) {
            $query->where('first_name', 'like', "%{$first_name}%");
        }
    }

    public function scopeLastNameSearch($query, $last_name) {
        if(!empty($last_name)) {
            $query->where('last_name', 'like', "%{$last_name}%");
        }
    }

    public function scopeGenderSearch($query, $gender) {
    if(!empty($gender)) {
        $query->where('gender', $gender);
        }
    }

    public function scopeDateSearch($query, $date) {
    if(!empty($date)) {
        $query->whereBetween('created_at', [$date]);
        }
    }
}
