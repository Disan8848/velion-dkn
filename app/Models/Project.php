<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'region_office_id',
        'start_date',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    // Users (many-to-many)
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role', 'assigned_at', 'removed_at')
            ->withTimestamps();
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
}
