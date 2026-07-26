<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'level',
        'price_credits',
        'file_path',
        'thumbnail',
        'is_featured'
    ];

    public function users() {
    return $this->belongsToMany(User::class, 'course_user', 'course_id', 'user_id');
}

}
