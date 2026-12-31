<?php

namespace App\Services;

use App\Models\Client;
use App\Queries\ClientQueries;
use App\Traits\Language;

/**
 * Class ClientService
 *
 * Service class for handling operations related to the ClientsModel.
 */
class ClientService
{
    use Language;

    /**
     * Load the relation counts and relations needed by the client details view.
     *
     * Adds companies_count and employees_count attributes and loads both relations.
     */
    public function loadClientDetails(Client $client): Client
    {
        $client->loadCount(['companies', 'employees']);
        $client->loadMissing(['companies', 'employees']);

        return $client;
    }

    /**
     * Load the list of clients added in the latest month.
     */
    public function loadClientsInLatestMonth(): float
    {
        $clientsCountInLatestMonth = ClientQueries::getCountAllInLatestMonth();
        $allClientCount = ClientQueries::getCountAll();

        if ($clientsCountInLatestMonth == 0) {
            return 0;
        }

        return ($clientsCountInLatestMonth / $allClientCount) * 100;
    }
}
