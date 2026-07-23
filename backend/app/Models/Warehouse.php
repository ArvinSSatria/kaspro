<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\BelongsToCompany;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = ['company_id', 'outlet_id', 'code', 'name', 'address', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function outlet() { return $this->belongsTo(Outlet::class); }
}
