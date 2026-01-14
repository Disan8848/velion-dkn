<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'role',
        'region_office_id',
        'phone',
        'is_active'
    ];

    // Relationships
    public function isConsultant(): bool
    {
        return $this->role === 'consultant';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKnowledgeChampion(): bool
    {
        return $this->role === 'knowledge_champion';
    }

    public function isGovernanceCouncilMember(): bool
    {
        return $this->role === 'gov_council_member';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }


    // Projects (many-to-many)Controller.php
    public function projects()
    {
        return $this->belongsToMany(Project::class)
            ->withPivot('role', 'assigned_at', 'removed_at')
            ->withTimestamps();
    }

    // Expertise Areas (many-to-many)
    public function expertiseAreas()
    {
        return $this->belongsToMany(ExpertiseArea::class)
            ->withPivot('proficiency_level')
            ->withTimestamps();
    }

    // Knowledge Items created by user (one-to-many)
    public function knowledgeItems()
    {
        return $this->hasMany(KnowledgeItem::class, 'created_by');
    }

    // Knowledge Items reviewed by user (one-to-many)
    public function reviewedKnowledgeItems()
    {
        return $this->hasMany(KnowledgeItem::class, 'reviewed_by');
    }

    // Region Office (one-to-one / belongsTo)
    public function regionOffice()
    {
        return $this->belongsTo(RegionOffice::class);
    }
}
