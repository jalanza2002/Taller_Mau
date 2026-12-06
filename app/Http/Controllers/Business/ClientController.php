<?php

namespace App\Http\Controllers\Business;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Services\Business\ClientService;
use App\Http\Controllers\Business;
use Illuminate\Routing\Controller;

class ClientController extends Controller
{
    //create constructor
    public function __construct(
        private ClientService $clientService
    ) {}

    //GET client
    public function index()
    {
        $clients = $this->clientService->getAll();
        return view('business.clients.index', compact('clients'));
    }
    
    public function create()
    {
        return view('business.clients.create');
    }

    //CREATE clients
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'id_number' => ['required', 'string', 'max:20', 'unique:client,clients,id_number'],
            'email' => ['required', 'email', 'unique:client,clients,email'],
            'phone' => ['required', 'string', 'max:20'],
        ]);
        $this->clientService->create($data);
        return redirect()->route('clients.index')
            ->with('Creado', 'El cliente se ha creado correctamente');
    }

    //get client by id
    public function show(Client $client)
    {
        return view('business.clients.show', compact('client'));
    }

    // Show edit form
    public function edit(Client $client)
    {
        return view('business.clients.edit', compact('client'));
    }

    //Put client by id
    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'id_number' => ['required', 'string', 'max:20', 'unique:client,clients,id_number,' . $client->id],
            'email' => ['required', 'email', 'unique:client,clients,email,' . $client->id],
            'phone' => ['required', 'string', 'max:20'],
        ]);
        $this->clientService->update($client, $data);
        return redirect()->route('clients.index')
            ->with('Actualizado', 'El cliente se ha actualizado correctamente');
    }

    //delete client by id
    public function destroy(Client $client)
    {
        $this->clientService->delete($client);
        return redirect()->route('clients.index')
            ->with('Eliminado', 'El cliente se ha eliminado correctamente');
    }
}
