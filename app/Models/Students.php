<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Section;
use App\Models\Attendance;

class Students extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'rfid',
        'student_id',
        'firstName',
        'lastName',
        'middleName',
        'gender',
        'age',
        'section_id',
    ];

    /**
     * A student belongs to a section.
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * A student has many attendances.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }
}
