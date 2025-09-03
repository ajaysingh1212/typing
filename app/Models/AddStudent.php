<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class AddStudent extends Model implements HasMedia
{
    use SoftDeletes, MultiTenantModelTrait, InteractsWithMedia, HasFactory;

    public $table = 'add_students';

    protected $appends = [
        'profile_photo',
    ];

    public const GENDER_SELECT = [
        'Male'   => 'Male',
        'Female' => 'Female',
        'Other'  => 'Other',
    ];

    protected $dates = [
        'dob',
        'year_of_passing',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const CASTE_SELECT = [
        'Genral' => 'Genral',
        'Obc'    => 'OBC',
        'Sc'     => 'SC',
        'St'     => 'ST',
    ];

    protected $fillable = [
        'select_course_id',
        'full_name',
        'father_name',
        'husband_name',
        'mother_name',
        'gender',
        'dob',
        'contact_number',
        'email',
        'caste',
        'religion',
        'state',
        'district',
        'pincode',
        'full_address',
        'eight',
        'year_of_passing',
        'board',
        'roll_no',
        'subject',
        'mark',
        'ten',
        'ten_year_of_passing',
        'ten_board',
        'ten_roll_number',
        'ten_roll_no',
        'ten_subject',
        'ten_mark',
        'twelth',
        'twelve_year_of_passing',
        'twelve_board',
        'twelve_roll_no',
        'twelve_subject',
        'twelve_mark',
        'graduate_diploma',
        'graduate_passing_of_year',
        'graduate_board',
        'graduate_roll_no',
        'graduate_subject',
        'graduate_mark',
        'created_at',
        'enrollment_number',
        'updated_at',
        'deleted_at',
        'created_by_id',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')->fit('crop', 50, 50);
        $this->addMediaConversion('preview')->fit('crop', 120, 120);
    }

    public function selectEnrollmentNumberAddMarks()
    {
        return $this->hasMany(AddMark::class, 'select_enrollment_number_id', 'id');
    }

    public function select_course()
    {
        return $this->belongsTo(AddCourse::class, 'select_course_id');
    }

    public function getDobAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setDobAttribute($value)
    {
        $this->attributes['dob'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getYearOfPassingAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    public function setYearOfPassingAttribute($value)
    {
        $this->attributes['year_of_passing'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    }

    public function getProfilePhotoAttribute()
    {
        $file = $this->getMedia('profile_photo')->last();
        if ($file) {
            $file->url       = $file->getUrl();
            $file->thumbnail = $file->getUrl('thumb');
            $file->preview   = $file->getUrl('preview');
        }

        return $file;
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
