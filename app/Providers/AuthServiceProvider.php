<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\KnowledgeItemDB as KnowledgeItem;
use App\Policies\KnowledgeItemPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        KnowledgeItem::class => KnowledgeItemPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
