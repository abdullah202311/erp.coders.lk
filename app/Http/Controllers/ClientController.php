<?php

namespace App\Http\Controllers;

use App\Http\Requests\CRM\StoreClientRequest;
use App\Http\Requests\CRM\UpdateClientRequest;
use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $clients = Client::query()
            ->withCount(['projects', 'payments'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('clients.index', compact('clients', 'search'));
    }

    public function create(): View
    {
        return view('clients.form', [
            'client' => new Client(),
            'mode' => 'create',
        ]);
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        Client::create($request->validated());

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function show(Client $client): View
    {
        $client->load(['projects' => fn ($query) => $query->latest()->limit(10), 'payments' => fn ($query) => $query->latest('payment_date')->limit(10)]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.form', [
            'client' => $client,
            'mode' => 'edit',
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        abort_unless(request()->user()?->hasRole('Super Admin'), 403);

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client archived successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('Super Admin'), 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:clients,id'],
        ]);

        $count = Client::query()->whereKey($validated['ids'])->delete();

        return redirect()->route('clients.index')->with('success', "{$count} client record(s) archived successfully.");
    }
}
