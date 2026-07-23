<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    const UPDATED_AT = null; // No updated_at for audit logs

    protected $fillable = [
        'company_id', 'user_id', 'action', 'subject_type', 'subject_id', 
        'old_data', 'new_data', 'ip_address', 'user_agent'
    ];

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array',
    ];

    public function user() { return $this->belongsTo(User::class); }
}
