<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'user_id','invoice_number','from_name','from_address',
        'from_email','from_phone','from_tax','from_website',
        'client_name','client_address','client_email','client_phone',
        'invoice_date','due_date','currency','items',
        'subtotal','discount_pct','tax_pct','shipping','total',
        'bank_details','notes','payment_terms',
        'logo_path','theme','accent_color','status',
    ];

    protected $casts = [
        'items'        => 'array',
        'invoice_date' => 'date',
        'due_date'     => 'date',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}