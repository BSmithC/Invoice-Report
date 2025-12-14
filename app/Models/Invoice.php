<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'emission_date',
        'due_date',
        'client_id',
        'subtotal',
        'tax_amount',
        'total',
        'status',
    ];
    public function client(){
        return $this->belongsTo(Client::class);
    }
     public function invoice_details(){
        return $this->hasMany(InvoiceDetail::class,'invoice_id','id');
    }
}
