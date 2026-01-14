<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'industry', 'contact_email', 'contact_phone', 'region_office_id', 'is_active'];

    // Region office
    public function regionOffice()
    {
        return $this->belongsTo(RegionOffice::class);
    }

    // Projects
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Knowledge items
    public function knowledgeItems()
    {
        return $this->hasMany(KnowledgeItem::class);
    }
}
