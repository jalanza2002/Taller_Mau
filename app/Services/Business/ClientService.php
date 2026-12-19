<?php

namespace App\Services\Business;

use App\Models\Client;
use App\Repositories\Business\ClientRepository;
use Illuminate\Database\Eloquent\Collection;

class ClientService
{
    public function __construct(
        protected ClientRepository $clientRepository
    ) {}

    /**
     * Get all clients.
     */
    public function getAll(): Collection
    {
        return $this->clientRepository->getAll();
    }

    /**
     * Search clients by name or identification number.
     */
    public function search(string $term): Collection
    {
        return $this->clientRepository->search($term);
    }

    /**
     * Get a client by its ID.
     */
    public function findById(string $id): Client
    {
        return $this->clientRepository->findById($id);
    }

    /**
     * Create a client.
     */
    public function create(array $data): Client
    {
        $data['ID_number'] = $data['id_number'];
        unset($data['id_number']);

        return $this->clientRepository->create($data);
    }

    /**
     * Update a client.
     */
    public function update(Client $client, array $data): bool
    {
        $data['ID_number'] = $data['id_number'];
        unset($data['id_number']);

        return $this->clientRepository->update($client, $data);
    }

    /**
     * Delete a client.
     */
    public function delete(Client $client): bool
    {
        return $this->clientRepository->delete($client);
    }
}
