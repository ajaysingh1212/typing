<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AddMark extends Model
{
    use SoftDeletes, MultiTenantModelTrait, HasFactory;

    public $table = 'add_marks';

    protected $dates = [
        'session_from',
        'session_to',
        'exam_date',
        'issue_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'select_enrollment_number_id',
        'select_course_id',
        'english_typing_speed',
        'hindi_typing_speed',
        'typing_accuracy',
        'english_short_hand_speed',
        'hindi_short_hand_speed',
        'shorthand_accuracy',
        'session_from',
        'session_to',
        'exam_date',
        'issue_date',
        'created_at',
        'updated_at',
        'deleted_at',
        'created_by_id',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function select_enrollment_number()
    {
        return $this->belongsTo(AddStudent::class, 'select_enrollment_number_id');
    }

    public function select_course()
    {
        return $this->belongsTo(AddCourse::class, 'select_course_id');
    }

    public function getSessionFromAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setSessionFromAttribute($value)
    {
        $this->attributes['session_from'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getSessionToAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setSessionToAttribute($value)
    {
        $this->attributes['session_to'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getExamDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setExamDateAttribute($value)
    {
        $this->attributes['exam_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getIssueDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setIssueDateAttribute($value)
    {
        $this->attributes['issue_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
