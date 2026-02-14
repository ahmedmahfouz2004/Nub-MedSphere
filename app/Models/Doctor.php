<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasUuids;
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = 'false';

    protected $table = 'doctor';

    protected $fillable = ['name','email','password','phone','specialization','department_id'];

    protected $guarded = ['id'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function emrs()
    {
        return $this->hasMany(EMR::class);
    }

    public function lapTests()
    {
        return $this->hasMany(LapTest::class);
    }

    public function radiologies()
    {
        return $this->hasMany(Radiology::class);
    }

}
