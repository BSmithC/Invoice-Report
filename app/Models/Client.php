<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'DNI',
        'first_name',
        'last_name',
        'address',
    ];
  public function invoices(){
        return $this->hasMany(Invoice::class,'client_id','id');
    }
}
