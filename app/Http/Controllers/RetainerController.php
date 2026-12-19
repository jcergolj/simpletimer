<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\RetainerBalances;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RetainerController extends Controller
{
    public function index(Request $request, RetainerBalances $retainers): View
    {
        return view('retainers.index', [
            'balances' => $retainers->forMonth($request->user()->retainerTimezone()),
            'retainerTimezone' => $request->user()->retainerTimezone(),
        ]);
    }
}
