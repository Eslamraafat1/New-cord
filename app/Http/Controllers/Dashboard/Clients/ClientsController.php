<?php

namespace App\Http\Controllers\Dashboard\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\ClientStoreRequest;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClientsController extends Controller
{
    public function index(): View
    {
        $clients = Client::paginate(10);
        return view('dashboard.clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('dashboard.clients.create');
    }

    public function store(ClientStoreRequest $request): RedirectResponse
    {
        $client = Client::create($request->validated());

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('clients', 'public');
            $client->image = $path;
            $client->save();
        }

        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function edit(Client $client): View
    {
        return view('dashboard.clients.edit', compact('client'));
    }

    public function update(ClientUpdateRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        if ($request->hasFile('image')) {
            // Delete the old image if exists
            if ($client->image) {
                Storage::disk('public')->delete($client->image);
            }

            // Store the new image
            $path = $request->file('image')->store('clients', 'public');
            $client->image = $path;
            $client->save();
        }

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        // Delete the image from storage
        if ($client->image) {
            Storage::disk('public')->delete($client->image);
        }

        // Delete the client record
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
