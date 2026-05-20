<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Document extends Model
{
    use HasUlids;
    use LogsActivity;

    protected $table = 'documents';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id',
        'company_id',
        'folder_id',
        'name',
        'file_path',
        'file_type',
        'file_size',
        'version',
        'tags',
        'description',
        'uploaded_by',
        ];

    protected $casts = [
        'file_size' => 'integer',
        'is_public' => 'boolean',
        'upload_date' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'folder_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class);
    }

    public function shares(): HasMany
    {
        return $this->hasMany(DocumentShare::class);
    }

    public function scopeByCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    public function scopeByFolder($query, $folderId)
    {
        return $query->where('document_folder_id', $folderId);
    }

    public function scopeByUploadedBy($query, $userId)
    {
        return $query->where('uploaded_by', $userId);
    }
}
