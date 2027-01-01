<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function show(Invoice $invoice): View
    {
        return view('invoices.document', $this->document($invoice) + ['forPdf' => false]);
    }

    public function pdf(Invoice $invoice): Response
    {
        $document = $this->document($invoice);

        if (! extension_loaded('gd')) {
            $document = array_merge($document, ['logo' => null, 'signature' => null]);
        }

        return Pdf::loadView('invoices.document', $document + ['forPdf' => true])
            ->setPaper('a4')
            ->download($invoice->fileName());
    }

    /**
     * @return array{invoice: Invoice, settings: array<string, string>, logo: ?string, signature: ?string}
     */
    private function document(Invoice $invoice): array
    {
        $invoice->load('items');
        $settings = Invoice::settings();
        $signaturePath = $settings['invoice_signature_path'];

        return [
            'invoice' => $invoice,
            'settings' => $settings,
            'logo' => $this->dataUri(public_path('images/logo-invoice.png')),
            'signature' => $signaturePath !== '' && Storage::disk('local')->exists($signaturePath)
                ? $this->dataUri(Storage::disk('local')->path($signaturePath))
                : null,
        ];
    }

    private function dataUri(string $path): ?string
    {
        if (! is_file($path)) {
            return null;
        }

        return 'data:'.mime_content_type($path).';base64,'.base64_encode((string) file_get_contents($path));
    }
}
