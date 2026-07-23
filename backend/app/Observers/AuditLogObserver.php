<?php
namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    public function created($model)
    {
        $this->log('create', $model, null, $model->toArray());
    }

    public function updated($model)
    {
        $this->log('update', $model, $model->getOriginal(), $model->getChanges());
    }

    public function deleted($model)
    {
        $this->log('delete', $model, $model->toArray(), null);
    }

    protected function log($action, $model, $oldData, $newData)
    {
        try {
            $hidden = ['password', 'remember_token'];
            AuditLog::create([
                'company_id' => $model->company_id ?? (Auth::check() ? Auth::user()->company_id : null),
                'user_id' => Auth::id(),
                'action' => $action,
                'subject_type' => get_class($model),
                'subject_id' => $model->id,
                'old_data' => $oldData ? array_diff_key($oldData, array_flip($hidden)) : null,
                'new_data' => $newData ? array_diff_key($newData, array_flip($hidden)) : null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Ignore audit log errors as required
        }
    }
}
