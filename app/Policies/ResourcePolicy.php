<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Maps the standard policy methods to spatie permissions named "{action} {resource}".
 */
abstract class ResourcePolicy
{
    abstract protected function resource(): string;

    public function viewAny(User $user): bool
    {
        return $user->can("view {$this->resource()}");
    }

    public function view(User $user, Model $model): bool
    {
        return $user->can("view {$this->resource()}");
    }

    public function create(User $user): bool
    {
        return $user->can("create {$this->resource()}");
    }

    public function update(User $user, Model $model): bool
    {
        return $user->can("update {$this->resource()}");
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->can("delete {$this->resource()}");
    }

    public function deleteAny(User $user): bool
    {
        return $user->can("delete {$this->resource()}");
    }
}
