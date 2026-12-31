<?php

namespace App\Http\Controllers\CRM;

use App\Actions\Client\DeleteClientAction;
use App\Actions\Client\StoreClientAction;
use App\Actions\Client\ToggleClientActiveAction;
use App\Actions\Client\UpdateClientAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientStoreRequest;
use App\Http\Requests\ClientUpdateRequest;
use App\Models\Administrator;
use App\Models\Client;
use App\Queries\ClientQueries;
use App\Queries\SettingQueries;
use App\Services\ClientService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Class ClientController
 *
 * Controller for handling client-related operations in the CRM.
 */
class ClientController extends Controller
{
    private ClientService $clientService;

    /**
     * ClientController constructor.
     */
    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
    }

    /**
     * Render the form for creating a new client record.
     */
    public function processRenderCreateForm(): View
    {
        $this->authorize('create', Client::class);

        return view('crm.clients.create');
    }

    /**
     * Show the details of a specific client record.
     */
    public function processShowClientDetails(Client $client): View
    {
        $this->authorize('view', $client);

        return view('crm.clients.show')->with([
            'client' => $this->clientService->loadClientDetails($client),
            'currency' => SettingQueries::getSettingValue('currency'),
        ]);
    }

    /**
     * Render the form for updating an existing client record.
     */
    public function processRenderUpdateForm(Client $client): View
    {
        $this->authorize('update', $client);

        return view('crm.clients.update')->with(['client' => $client]);
    }

    /**
     * List client records with pagination.
     */
    public function processListOfClients(): View
    {
        $this->authorize('viewAny', Client::class);

        $administrator = $this->currentAdministrator();

        return view('crm.clients.index')->with([
            'clients' => ClientQueries::getPaginate($administrator, SettingQueries::getPaginationSize()),
            'currency' => SettingQueries::getSettingValue('currency'),
        ]);
    }

    /**
     * Store a new client record.
     */
    public function processStoreClient(ClientStoreRequest $request, StoreClientAction $action): RedirectResponse
    {
        $this->authorize('create', Client::class);

        $action->handle($request->validated(), $this->currentAdministrator());

        return redirect()->route('clients.index')->with('message_success', $this->getMessage('messages.client_store'));
    }

    /**
     * Update an existing client record.
     */
    public function processUpdateClient(ClientUpdateRequest $request, Client $client, UpdateClientAction $action): RedirectResponse
    {
        $this->authorize('update', $client);

        $action->handle($client, $request->validated(), $this->currentAdministrator());

        return redirect()->route('clients.index')->with('message_success', $this->getMessage('messages.client_update'));
    }

    /**
     * Delete a client record.
     */
    public function processDeleteClient(Client $client, DeleteClientAction $action): RedirectResponse
    {
        $this->authorize('delete', $client);

        $action->handle($client, $this->currentAdministrator());

        return redirect()->route('clients.index')->with('message_success', $this->getMessage('messages.client_delete'));
    }

    /**
     * Toggle the active status of a client record.
     */
    public function processClientSetIsActive(Client $client, ToggleClientActiveAction $action): RedirectResponse
    {
        $this->authorize('toggleActive', $client);

        $action->handle($client, $this->currentAdministrator());

        return redirect()->back()->with('message_success', $this->getMessage('messages.client_update'));
    }

    /**
     * Get the authenticated administrator. The route is protected by the auth middleware.
     */
    private function currentAdministrator(): Administrator
    {
        /** @var Administrator $administrator */
        $administrator = auth()->user();

        return $administrator;
    }
}
