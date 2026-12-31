<?php

namespace App\Actions\Client;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class DeleteClientAction
{
    /**
     * Soft delete the given client and write a system log entry.
     */
    public function handle(Client $client, Administrator $administrator): void
    {
        DB::transaction(function () use ($client, $administrator): void {
            $client->delete();

            StoreSystemLogJob::dispatchSync('ClientsModel has been deleted.', 200, $administrator->id);
        });
    }
}
