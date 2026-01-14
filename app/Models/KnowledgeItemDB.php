<?php
/**
 * KnowledgeItem Model
 * 
 * @author Disan Basnet
 * @copyright 2024 Disan Basnet
 * 
 * This code is proprietary and confidential.
 * Unauthorized copying, modification, or distribution is strictly prohibited.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\RecommendationFeedback;


class KnowledgeItemDB extends Model
{
    use HasFactory, SoftDeletes;

    const STATUS_DRAFT = 'draft';
    const STATUS_PENDING = 'pending_review';
    const STATUS_PUBLISHED = 'published';
    const STATUS_REJECTED = 'rejected';
    const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'title',
        'summary',
        'content',
        'file_path',
        'file_type',
        'file_size',
        'status',
        'version',
        'parent_id',
        'created_by',
        'reviewed_by',
        'project_id',
        'client_id',
        'region_office_id',
        'submitted_at',
        'reviewed_at',
        'published_at',
        'rejection_reason'
    ];

    /* ---------------- STATUS LOGIC ---------------- */

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_PENDING,
            self::STATUS_PUBLISHED,
            self::STATUS_REJECTED,
            self::STATUS_ARCHIVED,
        ];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $map = [
            self::STATUS_DRAFT => [self::STATUS_PENDING],
            self::STATUS_PENDING => [self::STATUS_PUBLISHED, self::STATUS_REJECTED],
            self::STATUS_REJECTED => [self::STATUS_DRAFT],
            self::STATUS_PUBLISHED => [self::STATUS_ARCHIVED],
            self::STATUS_ARCHIVED => [],
        ];

        return in_array($newStatus, $map[$this->status] ?? []);
    }

    /* ---------------- AUDIT ---------------- */

    public function logAudit(string $action, User $user, string $comment = null)
    {
        AuditLog::create([
            'knowledge_item_id' => $this->id,
            'audited_by' => $user->id,
            'action' => $action,
            'comment' => $comment,
        ]);
    }

    // Creator
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Reviewer
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Region Office
    public function regionOffice()
    {
        return $this->belongsTo(RegionOffice::class);
    }

    // Parent Knowledge Item
    public function parent()
    {
        return $this->belongsTo(KnowledgeItemDB::class, 'parent_id');
    }

    // Children Knowledge Items
    public function children()
    {
        return $this->hasMany(KnowledgeItemDB::class, 'parent_id');
    }

    // Tags
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function recommendationFeedback()
    {
        return $this->hasMany(RecommendationFeedback::class, 'knowledge_item_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(\App\Models\AuditLog::class);
    }

    // @author Disan Basnet
    protected $casts = [
        'published_at' => 'datetime',
        'reviewed_at' => 'datetime',
        // any other datetime columns
    ];


}
