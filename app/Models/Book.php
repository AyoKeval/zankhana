<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Book extends Model
{
    protected $table = 'tbl_books';
    protected $fillable = [
        'title',
        'author',
        'category',
        'pdf_file',
        'is_active',
        'sell_count',
        'published_at',
        'similarity_score',
        'plagiarism_status',
        'plagiarism_notes',
        'plagiarism_checked_at',
        'ip_address'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'similarity_score' => 'float',
            'plagiarism_checked_at' => 'datetime',
        ];
    }

    /**
     * Get the publication volume number (Year - 2011).
     */
    public function getVolumeAttribute(): int
    {
        if (isset($this->attributes['volume']) && !empty($this->attributes['volume'])) {
            return (int) $this->attributes['volume'];
        }

        if ($this->published_at) {
            $year = (int) $this->published_at->format('Y');
            return max(1, $year - 2011);
        }

        return 1;
    }

    /**
     * Get the publication issue number (Month 1-12).
     */
    public function getIssueAttribute(): int
    {
        if (isset($this->attributes['issue']) && !empty($this->attributes['issue'])) {
            return (int) $this->attributes['issue'];
        }

        if ($this->published_at) {
            return (int) $this->published_at->format('n');
        }

        return 1;
    }

    protected static function booted()
    {
        static::addGlobalScope('not_deleted', function (Builder $query) {
            $query->where('is_del', '!=', 1);
        });
    }
}