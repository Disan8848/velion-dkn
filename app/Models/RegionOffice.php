<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegionOffice extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'country', 'city', 'timezone', 'is_active'];

    // Users in this region office
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Clients in this region office
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    // Projects in this region office
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Knowledge items in this region office
    public function knowledgeItems()
    {
        return $this->hasMany(KnowledgeItem::class);
    }
}
