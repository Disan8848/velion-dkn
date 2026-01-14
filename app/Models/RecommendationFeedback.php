<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationFeedback extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'knowledge_item_id', 'type'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function knowledgeItem()
    {
        return $this->belongsTo(KnowledgeItem::class);
    }
}
