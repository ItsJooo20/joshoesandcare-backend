<?php

namespace App\Policies;

use App\Models\PriceList;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PriceListPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_any_price::list');
    }

    public function view(User $user, PriceList $priceList): bool
    {
        return $user->can('view_price::list');
    }

    public function create(User $user): bool
    {
        return $user->can('create_price::list');
    }

    public function update(User $user, PriceList $priceList): bool
    {
        return $user->can('update_price::list');
    }

    public function delete(User $user, PriceList $priceList): bool
    {
        return $user->can('delete_price::list');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_price::list');
    }

    public function forceDelete(User $user, PriceList $priceList): bool
    {
        return $user->can('force_delete_price::list');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_price::list');
    }

    public function restore(User $user, PriceList $priceList): bool
    {
        return $user->can('restore_price::list');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_price::list');
    }

    public function replicate(User $user, PriceList $priceList): bool
    {
        return $user->can('replicate_price::list');
    }

    public function reorder(User $user): bool
    {
        return $user->can('reorder_price::list');
    }
}
