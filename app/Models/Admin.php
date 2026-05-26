<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    // Specify the table associated with the model
    protected $table = 'admin'; // Table name

    // Indicate which fields can be mass-assigned
    protected $fillable = ['email', 'password'];
    
    // Disable timestamps if the admin table doesn't have created_at and updated_at columns
    public $timestamps=false;
}