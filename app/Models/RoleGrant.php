<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleGrant extends Model
{
    protected $table = 'role_grants';

    protected $fillable = ['person', 'role', 'granted_by', 'on_date'];

    protected $casts = ['on_date' => 'date'];
}
