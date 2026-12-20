<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Branch extends Model
{
    use LogsActivity;

    /** @var list<string> */
    protected $fillable = [
        'name', 'slug', 'city', 'address', 'phone', 'email', 'map_embed',
        'is_head_office', 'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_head_office' => 'boolean', 'sort_order' => 'integer'];
    }

    /**
     * @return HasMany<BranchRoutingRule, $this>
     */
    public function routingRules(): HasMany
    {
        return $this->hasMany(BranchRoutingRule::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty()->dontSubmitEmptyLogs();
    }
}
