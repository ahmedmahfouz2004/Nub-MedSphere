<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Radiology extends Model
{
    use HasUuids;
    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = 'false';

    protected $table = 'radiology';

    protected $fillable = ['radiology_id','patient_id','doctor_id','HandledBy','report','date'];
    protected $guarded = ['id'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'handled_by');
    }

}
