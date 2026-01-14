<?php

namespace App\Policies;

use App\Models\KnowledgeItemDB as KnowledgeItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KnowledgeItemPolicy
{
    public function submit(User $user, KnowledgeItem $item)
    {
        return $user->id === $item->created_by
            && $item->status === KnowledgeItem::STATUS_DRAFT;
    }

    public function review(User $user, KnowledgeItem $item)
    {
        return $user->isKnowledgeChampion() || $user->isGovernanceCouncil();
    }


    public function publish(User $user, KnowledgeItem $item)
    {
        return $user->isKnowledgeChampion() || $user->isGovernanceCouncil();

    }

    public function archive(User $user, KnowledgeItem $item)
    {
        return $user->isGovernanceCouncil()
            && $item->status === KnowledgeItem::STATUS_PUBLISHED;
    }
}
