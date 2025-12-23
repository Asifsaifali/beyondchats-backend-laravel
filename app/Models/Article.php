<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'content',
        'source_url',
        'is_ai_generated',
        'source_article_id',
        'references_urls',
    ];

    protected $casts = [
        'references_urls'=> 'array',
        'is_ai_generated' => 'boolean',
    ];
}
