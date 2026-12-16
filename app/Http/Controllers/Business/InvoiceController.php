<?php

namespace App\Http\Controllers\Business;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Services\Business\InvoiceService;
use App\Services\Business\ClientService;
use App\Services\Business\VehicleService;
use App\Enums\DocumentFormat;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function __construct(
        protected InvoiceService $invoiceService,
        protected ClientService $clientService,
        protected VehicleService $vehicleService,
    ) {}

    public function index()
    {
        $invoices = $this->invoiceService->getAll();

        return view('business.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = $this->clientService->getAll();
        $vehicles = $this->vehicleService->getAll();
        $documentFormats = DocumentFormat::cases();

        return view('business.invoices.create', compact(
            'clients',
            'vehicles',
            'documentFormats'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', 'uuid', 'exists:client,client_id'],
            'vehicle_id' => [
                'required',
                'uuid',
                Rule::exists('vehicle', 'vehicle_id')
                    ->where('client_id', $request->input('client_id')),
            ],
            'invoice_date' => ['required', 'date'],
            'description' => ['required', 'string'],
            'document_format' => ['required', 'in:pdf,docx'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.description' => ['required', 'string', 'max:255'],
            'details.*.quantity' => ['required', 'numeric', 'gt:0'],
            'details.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $data['user_id'] = Auth::id();

        $invoice = $this->invoiceService->create($data);

        if ($invoice->getAttribute('email_sent')) {
            return redirect()
                ->route('invoices.index')
                ->with('success', 'La factura se registró y envió correctamente.');
        }

        return redirect()
            ->route('invoices.index')
            ->with('success', 'La factura se registró correctamente, pero no se envió por correo.');
    }


    public function show(string $id)
    {
        $invoice = $this->invoiceService->findById($id);

        return view('business.invoices.show', compact('invoice'));
    }

    public function getVehiclesByClient(string $clientId)
    {
        $vehicles = \App\Models\Vehicle::where('client_id', $clientId)
            ->get(['vehicle_id', 'brand', 'model', 'license_plate']);

        return response()->json($vehicles);
    }
}
