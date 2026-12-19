<?php

namespace App\Http\Controllers\Business;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Services\Business\ClientService;
use Illuminate\Routing\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class ClientController extends Controller
{
    public function __construct(
        private ClientService $clientService
    ) {}

    // GET all clients or search clients
    public function index(Request $request)
    {
        try {
            $term = trim($request->query('search', ''));

            $clients = $term !== ''
                ? $this->clientService->search($term)
                : $this->clientService->getAll();

            return view('business.clients.index', compact('clients', 'term'));
        } catch (Throwable $e) {
            Log::error('Error retrieving clients: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'No fue posible cargar los clientes.');
        }
    }

    // Show create form
    public function create()
    {
        return view('business.clients.create');
    }

    // Store client
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'id_number' => [
                'required',
                'string',
                'max:20',
                'unique:client,ID_number',
            ],
            'email' => ['required', 'email', 'unique:client,email'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        try {
            $this->clientService->create($data);

            return redirect()->route('clients.index')
                ->with('success', 'El cliente se ha creado correctamente.');
        } catch (QueryException $e) {
            Log::error('Database error creating client: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'No fue posible registrar el cliente. Verifique los datos e inténtelo nuevamente.');
        } catch (Throwable $e) {
            Log::error('Unexpected error creating client: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error inesperado al registrar el cliente.');
        }
    }

    // Show client
    public function show(Client $client)
    {
        return view('business.clients.show', compact('client'));
    }

    // Show edit form
    public function edit(Client $client)
    {
        return view('business.clients.edit', compact('client'));
    }

    // Update client
    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'id_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('client', 'ID_number')
                    ->ignore($client->client_id, 'client_id'),
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('client', 'email')
                    ->ignore($client->client_id, 'client_id'),
            ],

            'phone' => ['required', 'string', 'max:20'],
        ]);

        try {
            $this->clientService->update($client, $data);

            return redirect()->route('clients.index')
                ->with('success', 'El cliente se ha actualizado correctamente.');
        } catch (QueryException $e) {
            Log::error('Database error updating client: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'No fue posible actualizar el cliente. Verifique los datos.');
        } catch (Throwable $e) {
            Log::error('Unexpected error updating client: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error inesperado al actualizar el cliente.');
        }
    }

    // Delete client
    public function destroy(Client $client)
    {
        try {
            $this->clientService->delete($client);

            return redirect()->route('clients.index')
                ->with('success', 'El cliente se ha eliminado correctamente.');
        } catch (QueryException $e) {
            Log::error('Database error deleting client: ' . $e->getMessage());

            return redirect()->route('clients.index')
                ->with('error', 'No se puede eliminar el cliente porque tiene registros relacionados.');
        } catch (Throwable $e) {
            Log::error('Unexpected error deleting client: ' . $e->getMessage());

            return redirect()->route('clients.index')
                ->with('error', 'Ocurrió un error inesperado al eliminar el cliente.');
        }
    }
}
