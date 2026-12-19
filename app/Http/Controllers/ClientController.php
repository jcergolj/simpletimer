<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use App\Services\RetainerBalances;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Jcergolj\InAppNotifications\Facades\InAppNotification;

class ClientController extends Controller
{
    public function index(Request $request, RetainerBalances $retainers): View
    {
        $clients = Client::query()
            ->searchByName($request->get('search'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        redirect()->redirectIfLastPageEmpty($request, $clients);

        return view('clients.index', [
            'clients' => $clients,
            'retainerBalances' => $retainers->forClients($clients->getCollection()->toBase(), $request->user()->retainerTimezone()),
        ]);
    }

    public function create(Request $request): View
    {
        return view($request->hasHeader('Turbo-Frame') ? 'turbo::clients.create' : 'clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $client = Client::create($request->clientAttributes());

        if ($request->wantsJson() || $request->ajax()) {
            return new JsonResponse([
                'success' => true,
                'client' => [
                    'id' => $client->id,
                    'name' => $client->name,
                    'hourly_rate' => $client->hourlyRate?->formatted(),
                ],
            ]);
        }

        InAppNotification::success(__('Client :name successfully created.', ['name' => $client->name]));

        if (! $request->hasHeader('Turbo-Frame')) {
            return to_route('clients.index', status: 303);
        }

        return turbo_stream()->reload();
    }

    public function edit(Request $request, Client $client, RetainerBalances $retainers): View
    {
        $view = $request->hasHeader('Turbo-Frame') ? 'turbo::clients.edit' : 'clients.edit';

        return view($view, [
            'client' => $client,
            'retainerBalance' => $retainers->forClient($client, $request->user()->retainerTimezone()),
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $client->update($request->clientAttributes());

        InAppNotification::success(__('Client :name successfully updated.', ['name' => $client->name]));

        if (! $request->hasHeader('Turbo-Frame')) {
            return to_route('clients.index', status: 303);
        }

        return turbo_stream()->reload();
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        InAppNotification::success(__('Client :name successfully deleted.', ['name' => $client->name]));

        return to_intended_route('clients.index');
    }
}
