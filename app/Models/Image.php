<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'analysis_result',
        'file_size',
        'visibility',
    ];

    protected $casts = [
        'analysis_result' => 'array',
    ];

    public function getUrlAttribute()
{
    return env('SUPABASE_URL') .
        '/storage/v1/object/public/' .
        env('SUPABASE_BUCKET') .
        '/' . $this->image_path;
}

public function user()
{
    return $this->belongsTo(User::class);
}

}
