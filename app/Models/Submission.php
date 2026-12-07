<?php

namespace App\Models;

use App\Enum\FileType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasUuids;

    protected $fillable = [
        'registration_id',
        // 'title',
        // 'description',
        'file_type',
        'file_path',
        'submitted_at',
    ];

    protected $casts = [
        'file_type' => FileType::class,
    ];

    public function competitionRegistration()
    {
        return $this->belongsTo(CompetitionRegistration::class, 'registration_id', 'id');
    }
}
