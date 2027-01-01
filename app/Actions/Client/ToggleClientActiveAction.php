<?php

namespace App\Actions\Client;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class ToggleClientActiveAction
{
    /**
     * Flip the active status of the given client and write a system log entry.
     */
    public function handle(Client $client, Administrator $administrator): void
    {
        DB::transaction(function () use ($client): void {
            $client->update(['is_active' => ! $client->is_active]);
        });

        // Logged after commit so the GeoIP HTTP lookup does not hold the transaction.
        StoreSystemLogJob::dispatchSync('ClientsModel active status has been changed.', 200, $administrator->id);
    }
}
