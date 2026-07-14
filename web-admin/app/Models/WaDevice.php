<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaDevice extends Model
{
    use HasFactory;
    
    // session_id digunakan sebagai unique identifier untuk node.js engine
    protected $fillable = ['session_id', 'name', 'no_wa', 'status'];
}
