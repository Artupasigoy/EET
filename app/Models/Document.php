<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_filename',
        'stored_filename',
        'signed_filename',
        'file_size',
        'status',
        'bsre_doc_id',
        'signature_page',
        'signature_x',
        'signature_y',
        'signature_width',
        'signature_height',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'signature_page' => 'integer',
        'signature_x' => 'decimal:2',
        'signature_y' => 'decimal:2',
        'signature_width' => 'decimal:2',
        'signature_height' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function signatureLogs()
    {
        return $this->hasMany(SignatureLog::class);
    }

    public function getFileSizeFormattedAttribute()
    {
        return \Illuminate\Support\Number::fileSize($this->file_size);
    }
}
