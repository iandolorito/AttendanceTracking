<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Students;

class Section extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'grade_level',
        'track_name',
        'section_name',
    ];

    /**
     * A section has many students.
     */
    public function students()
    {
        return $this->hasMany(Students::class);
    }
}
