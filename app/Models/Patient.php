<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasUuids;

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = 'false';

    protected $table = 'patient';

    protected $fillable = ['name','email','password ','national_id','phone','address','age'];

    protected $guarded = ['id'];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function emrs()
    {
        return $this->hasMany(EMR::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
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
