<?php

namespace App\Actions\Client;

use App\Jobs\StoreSystemLogJob;
use App\Models\Administrator;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class StoreClientAction
{
    /**
     * Create a new client owned by the given administrator and write a system log entry.
     *
     * @param  array<string, mixed>  $data  Validated client attributes.
     */
    public function handle(array $data, Administrator $administrator): Client
    {
        return DB::transaction(function () use ($data, $administrator): Client {
            $client = new Client($data);
            $client->admin_id = $administrator->id;
            $client->save();

            StoreSystemLogJob::dispatchSync('ClientsModel has been added.', 201, $administrator->id);

            return $client;
        });
    }
}
