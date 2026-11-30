<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationGeneratedDocument extends Model
{
    protected $fillable = [
        'application_id',
        'document_type',
        'document_number',
        'file_path',
        'data_snapshot',
        'issued_at',
        'issued_by',
    ];

    protected function casts(): array
    {
        return [
            'data_snapshot' => 'array',
            'issued_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
