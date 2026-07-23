<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\BelongsToCompany;

class Outlet extends Model
{
    use HasFactory, SoftDeletes, BelongsToCompany;

    protected $fillable = ['company_id', 'code', 'name', 'address', 'phone', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function warehouses() { return $this->hasMany(Warehouse::class); }
}
