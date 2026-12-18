<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UpdateRetainerRequest;
use App\Http\Requests\UpdateRetainerTimezoneRequest;
use App\Models\Client;
use App\Services\RetainerBalances;
use DateTimeZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RetainerController extends Controller
{
    public function index(Request $request, RetainerBalances $retainers): View
    {
        return view('retainers.index', [
            'balances' => $retainers->forMonth($request->user()->retainerTimezone()),
            'otherClients' => Client::query()->whereNull('monthly_retainer_hours')->orderBy('name')->get(),
            'timezoneOptions' => DateTimeZone::listIdentifiers(),
            'defaultTimezone' => config()->string('app.timezone'),
            'retainerTimezone' => $request->user()->retainer_timezone ?? null,
        ]);
    }

    public function edit(Client $client): View
    {
        return view('retainers.edit', ['client' => $client]);
    }

    public function update(UpdateRetainerRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->safe()->only(['monthly_retainer_hours']));

        return to_route('retainers.index', status: 303);
    }

    public function updateTimezone(UpdateRetainerTimezoneRequest $request): RedirectResponse
    {
        $request->user()->update($request->safe()->only(['retainer_timezone']));

        return to_route('retainers.index', status: 303);
    }
}
