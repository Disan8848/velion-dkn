<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'knowledge_item_id',
        'audited_by',
        'action',
        'comment',
    ];

    public function knowledgeItem()
    {
        return $this->belongsTo(KnowledgeItem::class);
    }

    public function auditor()
    {
        return $this->belongsTo(User::class, 'audited_by');
    }
}