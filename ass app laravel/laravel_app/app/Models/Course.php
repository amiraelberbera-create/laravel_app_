<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Hasmany;
use Illuminate\Database\Eloquent\Relations\HasMany as RelationsHasMany;

class course extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'price',
        'duration',
    ];
    public function students(): RelationsHasMany
    {
        return $this->hasMany(student::class);
    }
}
