<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicalReportUpdate extends Model
{
    protected $table = 'technical_report_updates';

    protected $fillable = [
        'report_id', 'old_status', 'new_status', 'note', 'changed_by',
    ];

    public function report()    { return $this->belongsTo(TechnicalReport::class, 'report_id'); }
    public function changedBy() { return $this->belongsTo(User::class, 'changed_by'); }
}
