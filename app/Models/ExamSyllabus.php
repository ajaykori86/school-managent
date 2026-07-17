<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ExamSyllabus extends Model
{
    protected $table = 'exam_syllabuses';

    protected $fillable = [
        'title',
        'class_id',
        'subject_id',
        'description',
        'exam_date',
        'study_material_file',
    ];

    public function class()
    {
        return $this->belongsTo(Grade::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function deleteFile()
    {
        if ($this->study_material_file && Storage::disk('public')->exists($this->study_material_file)) {
            Storage::disk('public')->delete($this->study_material_file);
        }
    }
}
