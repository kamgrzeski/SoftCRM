<?php

namespace App\Queries;

use App\Enums\RoleType;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class ClientsQueries
 *
 * Query class for handling operations related to the ClientsModel.
 */
class ClientQueries
{
    /**
     * Get all clients.
     */
    public static function getAll(): Collection
    {
        return Client::all();
    }

    /**
     * Get paginated list of clients visible to the given administrator.
     *
     * Administrators without ADMIN_TYPE role only see the clients they own.
     *
     * @param  Administrator  $administrator  The administrator requesting the list.
     * @param  int  $perPage  Number of rows per page.
     */
    public static function getPaginate(Administrator $administrator, int $perPage): LengthAwarePaginator
    {
        return Client::query()
            ->when(
                $administrator->role_type !== RoleType::ADMIN_TYPE,
                fn (Builder $query): Builder => $query->where('admin_id', $administrator->id)
            )
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Get the count of all deactivated clients.
     */
    public static function getDeactivated(): int
    {
        return Client::where('is_active', '=', 0)->count();
    }

    /**
     * Get the count of all clients.
     */
    public static function getCountAll(): int
    {
        return Client::count();
    }

    /**
     * Get the count of all clients created in the latest month.
     */
    public static function getCountAllInLatestMonth(): int
    {
        return Client::where('created_at', '>=', now()->subMonth())->count();
    }
}
