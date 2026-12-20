<?php

declare(strict_types=1);

namespace App\Policies;

class BranchPolicy extends ResourcePolicy
{
    protected function resource(): string
    {
        return 'branches';
    }
}
