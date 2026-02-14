<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasUuids;

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = 'false';

    protected $table = 'staff';

    protected $fillable = ['name' , 'email' , 'password' , 'role' , 'permission' , 'events'];

    protected $guarded = ['id'];

    public function lapTests()
    {
        return $this->hasMany(LapTest::class, 'handled_by');
    }

    public function radiologies()
    {
        return $this->hasMany(Radiology::class, 'handled_by');
    }

}
