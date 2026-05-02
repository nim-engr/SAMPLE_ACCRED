<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccreditationProject extends Model
{
    protected $fillable = [
        'major_project_name',
        'description',
        'date_start',
        'date_end',
        'instruments_link',
        'supporting_documents_link',
        'created_by',
    ];

    protected $casts = [
        'date_start' => 'date',
        'date_end' => 'date',
    ];
}