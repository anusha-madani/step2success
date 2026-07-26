<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditTransaction extends Model
{
    use HasFactory;

    // Ye line batati hai ke kaunse columns me data save kiya ja sakta hai
    protected $fillable = ['user_id', 'amount', 'description'];

    // Ek user se rishta (Relationship)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}