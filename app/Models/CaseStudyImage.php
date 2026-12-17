<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudyImage extends Model
{
     protected $table = 'case_study_images';
    protected $fillable = [
        'case_study_id',
        'image_path',
    ];

    public function caseStudy()
    {
        return $this->belongsTo(CaseStudy::class);
    }
}
