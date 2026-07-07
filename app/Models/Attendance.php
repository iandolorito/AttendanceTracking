<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Students;

class Attendance extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'student_id',
        'date',
        'status',
        'time_in', // allow mass assignment for time so no-class entries can set null explicitly
    ];

    /**
     * The date attributes that should be cast to a Carbon instance.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * An attendance record belongs to a student.
     */
    public function student()
    {
        return $this->belongsTo(Students::class, 'student_id');
    }
}
