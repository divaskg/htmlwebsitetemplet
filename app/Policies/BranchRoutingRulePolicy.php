<?php

declare(strict_types=1);

namespace App\Policies;

class BranchRoutingRulePolicy extends ResourcePolicy
{
    protected function resource(): string
    {
        return 'routing rules';
    }
}
