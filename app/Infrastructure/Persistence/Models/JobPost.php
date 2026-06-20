<?php

namespace App\Infrastructure\Persistence\Models;

use App\Domain\Jobs\Enums\EmploymentType;
use App\Domain\Jobs\Enums\JobLevel;
use App\Domain\Jobs\Enums\JobStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPost extends Model
{
    protected $table = 'job_posts';

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'city',
        'employment_type',
        'level',
        'salary_min',
        'salary_max',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'employment_type' => EmploymentType::class,
            'level' => JobLevel::class,
            'status' => JobStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    public function isPublished(): bool
    {
        return $this->status === JobStatus::Published;
    }
}
