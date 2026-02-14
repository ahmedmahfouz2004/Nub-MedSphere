<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasUuids;
    protected $primaryKey = 'id';

    protected $keyType = 'string';

    public $incrementing = 'false';

    protected $table = 'department';

    protected $fillable = [ 'name' , 'description' , 'image'];

    protected $guarded = ['id'];

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'assigned_department');
    }

}
