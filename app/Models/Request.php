<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
     protected $table = 'requests';
    
    protected $fillable = [
        'clientName',
        'phone',
        'address',
        'problemText',
        'status',
        'assigned_to'
    ];
    
    public function master()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    //
}
