<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SchoolClass;

class Classroom extends Model
{
    protected $fillable = [
        'room_number',
        'room_name',
        'capacity',
        'building',
        'floor',
        'description',
        'status',
    ];

    public function schoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'classroom_id');
    }
}