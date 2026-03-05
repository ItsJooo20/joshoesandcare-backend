<?php

namespace App\Policies;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BannerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_any_banner');
    }

    public function view(User $user, Banner $banner): bool
    {
        return $user->can('view_banner');
    }

    public function create(User $user): bool
    {
        return $user->can('create_banner');
    }

    public function update(User $user, Banner $banner): bool
    {
        return $user->can('update_banner');
    }

    public function delete(User $user, Banner $banner): bool
    {
        return $user->can('delete_banner');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_banner');
    }

    public function forceDelete(User $user, Banner $banner): bool
    {
        return $user->can('force_delete_banner');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_banner');
    }

    public function restore(User $user, Banner $banner): bool
    {
        return $user->can('restore_banner');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_banner');
    }

    public function replicate(User $user, Banner $banner): bool
    {
        return $user->can('replicate_banner');
    }

    public function reorder(User $user): bool
    {
        return $user->can('reorder_banner');
    }
}
