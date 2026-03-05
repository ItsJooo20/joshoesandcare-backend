<?php

namespace App\Policies;

use App\Models\DeliveryZone;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DeliveryZonePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_any_delivery::zone');
    }

    public function view(User $user, DeliveryZone $deliveryZone): bool
    {
        return $user->can('view_delivery::zone');
    }

    public function create(User $user): bool
    {
        return $user->can('create_delivery::zone');
    }

    public function update(User $user, DeliveryZone $deliveryZone): bool
    {
        return $user->can('update_delivery::zone');
    }

    public function delete(User $user, DeliveryZone $deliveryZone): bool
    {
        return $user->can('delete_delivery::zone');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_delivery::zone');
    }

    public function forceDelete(User $user, DeliveryZone $deliveryZone): bool
    {
        return $user->can('force_delete_delivery::zone');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_delivery::zone');
    }

    public function restore(User $user, DeliveryZone $deliveryZone): bool
    {
        return $user->can('restore_delivery::zone');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_delivery::zone');
    }

    public function replicate(User $user, DeliveryZone $deliveryZone): bool
    {
        return $user->can('replicate_delivery::zone');
    }

    public function reorder(User $user): bool
    {
        return $user->can('reorder_delivery::zone');
    }
}
