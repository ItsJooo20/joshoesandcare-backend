<?php

namespace App\Policies;

use App\Models\StoreLocation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StoreLocationPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_any_store::location');
    }

    public function view(User $user, StoreLocation $storeLocation): bool
    {
        return $user->can('view_store::location');
    }

    public function create(User $user): bool
    {
        return $user->can('create_store::location');
    }

    public function update(User $user, StoreLocation $storeLocation): bool
    {
        return $user->can('update_store::location');
    }

    public function delete(User $user, StoreLocation $storeLocation): bool
    {
        return $user->can('delete_store::location');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_store::location');
    }

    public function forceDelete(User $user, StoreLocation $storeLocation): bool
    {
        return $user->can('force_delete_store::location');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_store::location');
    }

    public function restore(User $user, StoreLocation $storeLocation): bool
    {
        return $user->can('restore_store::location');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_store::location');
    }

    public function replicate(User $user, StoreLocation $storeLocation): bool
    {
        return $user->can('replicate_store::location');
    }

    public function reorder(User $user): bool
    {
        return $user->can('reorder_store::location');
    }
}
