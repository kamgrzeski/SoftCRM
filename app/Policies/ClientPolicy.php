<?php

namespace App\Policies;

use App\Enums\RoleType;
use App\Models\Administrator;
use App\Models\Client;

/**
 * Class ClientPolicy
 *
 * Access rules for client records.
 *
 * A client can be viewed and changed by the administrator who created it (admin_id) and by
 * administrators with RoleType::ADMIN_TYPE. Any authenticated administrator may open the
 * client list (which only contains the clients they can access) and create new clients.
 */
class ClientPolicy
{
    /**
     * Determine whether the administrator can open the client list.
     */
    public function viewAny(Administrator $administrator): bool
    {
        return true;
    }

    /**
     * Determine whether the administrator can view the client details.
     */
    public function view(Administrator $administrator, Client $client): bool
    {
        return $this->canManage($administrator, $client);
    }

    /**
     * Determine whether the administrator can create a client.
     */
    public function create(Administrator $administrator): bool
    {
        return true;
    }

    /**
     * Determine whether the administrator can update the client.
     */
    public function update(Administrator $administrator, Client $client): bool
    {
        return $this->canManage($administrator, $client);
    }

    /**
     * Determine whether the administrator can delete the client.
     */
    public function delete(Administrator $administrator, Client $client): bool
    {
        return $this->canManage($administrator, $client);
    }

    /**
     * Determine whether the administrator can change the active status of the client.
     */
    public function toggleActive(Administrator $administrator, Client $client): bool
    {
        return $this->canManage($administrator, $client);
    }

    /**
     * Owner of the client or an administrator with ADMIN_TYPE role has full access.
     */
    private function canManage(Administrator $administrator, Client $client): bool
    {
        return (int) $client->admin_id === $administrator->id
            || $administrator->role_type === RoleType::ADMIN_TYPE;
    }
}
