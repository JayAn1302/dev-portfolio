<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // This allows us to save these fields directly from our form
    protected $fillable = [
        'title', 'slug', 'description', 'tech_stack', 
        'github_link', 'live_link', 'image_path', 'is_featured'
    ];

    // Tell Laravel to automatically cast the JSON array to a PHP array
    protected $casts = [
        'tech_stack' => 'array',
    ];
}