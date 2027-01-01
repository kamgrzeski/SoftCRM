<?php

namespace App\Actions\Client;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class UpdateClientAction
{
    /**
     * Update the given client and write a system log entry.
     *
     * @param  array<string, mixed>  $data  Validated client attributes.
     */
    public function handle(Client $client, array $data, Administrator $administrator): void
    {
        DB::transaction(function () use ($client, $data): void {
            $client->update($data);
        });

        // Logged after commit so the GeoIP HTTP lookup does not hold the transaction.
        StoreSystemLogJob::dispatchSync('ClientsModel has been updated.', 200, $administrator->id);
    }
}
