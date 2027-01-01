@php
    $rupiah = fn (int $amount) => \App\Models\Invoice::rupiah($amount);
    $subtotal = $invoice->subtotal();
    $total = $invoice->total();
    $terms = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $invoice->terms))));
    $contact = collect([
        $settings['invoice_instagram'] !== '' ? 'Instagram '.$settings['invoice_instagram'] : null,
        $settings['invoice_whatsapp'] !== '' ? 'WhatsApp '.$settings['invoice_whatsapp'] : null,
    ])->filter()->implode('   |   ');
    $issuedOn = $invoice->issued_on->locale('id')->translatedFormat('j F Y');
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Invoice {{ $invoice->number }} - {{ $invoice->client_name }}</title>
    <style>
        @page { size: A4; margin: 0; }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body { font-family: Helvetica, Arial, sans-serif; color: #1B2333; font-size: 10pt; background: {{ $forPdf ? '#FFFFFF' : '#E9EDF5' }}; }
        table { border-collapse: collapse; width: 100%; }
        td { vertical-align: top; padding: 0; }
        .page { position: relative; width: 210mm; {{ $forPdf ? '' : 'min-height: 296mm;' }} margin: 0 auto; background: #FFFFFF; }
        .pad { padding: 0 14mm 20mm; }
        .header { background: #01359B; border-bottom: 5px solid #97DE2A; padding: 9mm 14mm; }
        .header td { vertical-align: middle; }
        .brand { color: #FFFFFF; font-size: 20pt; font-weight: bold; letter-spacing: .5pt; }
        .brand-sub { color: #97DE2A; font-size: 8.5pt; font-weight: bold; letter-spacing: 1pt; margin-top: 2pt; }
        .brand-contact { color: #C9D6F2; font-size: 8.5pt; margin-top: 4pt; }
        .title { color: #FFFFFF; font-size: 28pt; font-weight: bold; text-align: right; letter-spacing: 1pt; }
        .title-no { color: #C9D6F2; font-size: 9.5pt; text-align: right; margin-top: 2pt; }
        .label { color: #01359B; font-size: 7.5pt; font-weight: bold; letter-spacing: .8pt; padding-bottom: 4pt; border-bottom: 2px solid #97DE2A; display: inline-block; }
        .muted { color: #6B7385; }
        .client { font-size: 13pt; font-weight: bold; margin-top: 9pt; }
        .detail td { padding: 2.5pt 0; font-size: 9pt; }
        .detail .value { text-align: right; font-weight: bold; }
        .pill { display: inline-block; font-size: 7.5pt; font-weight: bold; padding: 1.5pt 8pt; border-radius: 8pt; border: .8pt solid; }
        .pill-paid { color: #2E7D32; background: #E8F5E9; border-color: #2E7D32; }
        .pill-unpaid { color: #C62828; background: #FDECEC; border-color: #C62828; }
        .items th { background: #01359B; color: #FFFFFF; font-size: 8pt; letter-spacing: .5pt; padding: 7pt 8pt; text-align: left; }
        .items td { padding: 8pt; border-bottom: .8pt solid #DDE2EC; }
        .items .num { text-align: right; white-space: nowrap; }
        .items .center { text-align: center; white-space: nowrap; }
        .item-name { font-weight: bold; }
        .bullet { font-size: 8pt; color: #6B7385; margin-top: 3pt; }
        .bullet span { color: #97DE2A; font-weight: bold; }
        .totals td { padding: 6pt 8pt; border-bottom: .8pt solid #DDE2EC; font-size: 9.5pt; }
        .totals .amount { text-align: right; }
        .grand td { background: #01359B; color: #FFFFFF; padding: 8pt; }
        .grand td:first-child { border-left: 5px solid #97DE2A; }
        .grand .amount { font-size: 13pt; font-weight: bold; text-align: right; }
        .box { background: #F3F6FB; border: .8pt solid #DDE2EC; border-radius: 5pt; padding: 10pt 11pt; }
        .box-title { color: #01359B; font-size: 8pt; font-weight: bold; letter-spacing: .5pt; margin-bottom: 7pt; }
        .pay td { font-size: 8.5pt; padding: 2pt 0; }
        .terms td { font-size: 8pt; padding: 1.5pt 0; }
        .footer { position: {{ $forPdf ? 'fixed' : 'absolute' }}; left: 0; right: 0; bottom: 0; height: 11mm; background: #01359B; border-top: 3px solid #97DE2A; color: #FFFFFF; font-size: 7.5pt; }
        .footer td { vertical-align: middle; height: 10mm; }
        .toolbar { width: 210mm; margin: 16px auto; text-align: right; font-family: system-ui, sans-serif; }
        .toolbar a, .toolbar button { display: inline-block; margin-left: 8px; padding: 9px 16px; border-radius: 10px; border: 0; background: #01359B; color: #FFFFFF; font: 600 14px system-ui, sans-serif; text-decoration: none; cursor: pointer; }
        .toolbar .secondary { background: #FFFFFF; color: #01359B; border: 1px solid #C9D6F2; }
        @media print {
            body { background: #FFFFFF; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .toolbar { display: none; }
            .page { margin: 0; }
        }
        @media screen and (max-width: 840px) {
            .toolbar { width: auto; padding: 0 16px; }
        }
    </style>
</head>
<body>
@unless ($forPdf)
    <div class="toolbar">
        <a class="secondary" href="{{ route('admin.invoice.index') }}">Kembali</a>
        <a class="secondary" href="{{ route('admin.invoice.edit', $invoice) }}">Edit</a>
        <button type="button" onclick="window.print()">Cetak</button>
        <a href="{{ route('admin.invoice.pdf', $invoice) }}">Download PDF</a>
    </div>
@endunless

<div class="page">
    {{-- Header --}}
    <div class="header">
        <table>
            <tr>
                @if ($logo)
                    <td style="width: 31mm;"><img src="{{ $logo }}" alt="Kita Jago" style="width: 27mm; height: 24mm;"></td>
                @endif
                <td>
                    <div class="brand">KITA JAGO</div>
                    <div class="brand-sub">BIMBEL &amp; PRIVATE</div>
                    @if ($contact !== '')<div class="brand-contact">{{ $contact }}</div>@endif
                </td>
                <td style="width: 70mm;">
                    <div class="title">INVOICE</div>
                    <div class="title-no">No. {{ $invoice->number }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="pad">
        {{-- Info --}}
        <table style="margin-top: 11mm;">
            <tr>
                <td style="width: 52%;">
                    <span class="label">DITAGIHKAN KEPADA</span>
                    <div class="client">{{ $invoice->client_name }}</div>
                    @if ($invoice->client_note)<div class="muted" style="margin-top: 3pt;">{{ $invoice->client_note }}</div>@endif
                </td>
                <td style="width: 6%;"></td>
                <td style="width: 42%;">
                    <span class="label">DETAIL INVOICE</span>
                    <table class="detail" style="margin-top: 6pt;">
                        <tr><td class="muted">No. Invoice</td><td class="value">{{ $invoice->number }}</td></tr>
                        <tr><td class="muted">Tanggal</td><td class="value">{{ $issuedOn }}</td></tr>
                        @if ($invoice->due_note)<tr><td class="muted">Jatuh Tempo</td><td class="value">{{ $invoice->due_note }}</td></tr>@endif
                        <tr><td class="muted">Status</td><td class="value"><span class="pill {{ $invoice->isPaid() ? 'pill-paid' : 'pill-unpaid' }}">{{ $invoice->statusLabel() }}</span></td></tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Items --}}
        <table class="items" style="margin-top: 9mm;">
            <thead>
                <tr>
                    <th style="width: 8%;">NO</th>
                    <th>DESKRIPSI LAYANAN</th>
                    <th style="width: 13%; text-align: center;">QTY</th>
                    <th style="width: 19%; text-align: right;">HARGA SATUAN</th>
                    <th style="width: 18%; text-align: right;">JUMLAH</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td class="item-name">{{ $loop->iteration }}</td>
                        <td>
                            <div class="item-name">{{ $item->name }}</div>
                            @foreach ($item->notes ?? [] as $note)
                                <div class="bullet"><span>&bull;</span> {{ $note }}</div>
                            @endforeach
                        </td>
                        <td class="center">{{ $item->quantity }} {{ $item->unit }}</td>
                        <td class="num">{{ $rupiah($item->unit_price) }}</td>
                        <td class="num item-name">{{ $rupiah($item->amount()) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <table style="margin-top: 5mm;">
            <tr>
                <td style="width: 52%; vertical-align: bottom; padding-right: 8pt;">
                    <div class="muted" style="font-size: 8pt; font-style: italic;">Terbilang: {{ ucfirst(\App\Models\Invoice::spellOut($total)) }} rupiah</div>
                </td>
                <td style="width: 48%;">
                    <table class="totals">
                        <tr><td class="muted">{{ $invoice->discount ? 'Subtotal (harga normal)' : 'Subtotal' }}</td><td class="amount">{{ $rupiah($subtotal) }}</td></tr>
                        @if ($invoice->discount)
                            <tr><td class="muted">{{ $invoice->discount_label ?: 'Potongan harga' }}</td><td class="amount" style="color: #C62828;">- {{ $rupiah($invoice->discount) }}</td></tr>
                        @endif
                    </table>
                    <table class="grand" style="margin-top: 4pt;">
                        <tr><td style="font-weight: bold; font-size: 10.5pt; vertical-align: middle;">TOTAL BAYAR</td><td class="amount">{{ $rupiah($total) }}</td></tr>
                    </table>
                    @if ($invoice->discount)
                        <div style="text-align: right; color: #2E7D32; font-size: 8pt; font-style: italic; margin-top: 4pt;">Hemat {{ $rupiah($invoice->discount) }} dibanding harga normal</div>
                    @endif
                </td>
            </tr>
        </table>

        {{-- Payment & terms --}}
        <table style="margin-top: 7mm;">
            <tr>
                <td style="width: 49%;">
                    <div class="box">
                        <div class="box-title">INFORMASI PEMBAYARAN</div>
                        <table class="pay">
                            @foreach (['Bank' => 'invoice_bank', 'No. Rekening' => 'invoice_account_number', 'Atas Nama' => 'invoice_account_name'] as $label => $key)
                                <tr><td class="muted" style="width: 34%;">{{ $label }}</td><td style="font-weight: bold;">: {{ $settings[$key] !== '' ? $settings[$key] : '..............................' }}</td></tr>
                            @endforeach
                        </table>
                        <div class="muted" style="font-size: 7pt; font-style: italic; margin-top: 6pt;">Cantumkan No. Invoice {{ $invoice->number }} pada berita transfer.</div>
                    </div>
                </td>
                <td style="width: 2%;"></td>
                <td style="width: 49%;">
                    <div class="box">
                        <div class="box-title">SYARAT &amp; KETENTUAN</div>
                        <table class="terms">
                            @forelse ($terms as $term)
                                <tr><td style="width: 12pt; color: #01359B; font-weight: bold;">{{ $loop->iteration }}.</td><td>{{ $term }}</td></tr>
                            @empty
                                <tr><td class="muted">-</td></tr>
                            @endforelse
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        {{-- Closing & signature --}}
        <table style="margin-top: 9mm;">
            <tr>
                <td style="width: 58%; vertical-align: middle; padding-right: 12pt;">
                    @if ($invoice->closing_note)
                        <div style="color: #01359B; font-style: italic; font-size: 9.5pt; line-height: 1.5;">{{ $invoice->closing_note }}</div>
                    @endif
                </td>
                <td style="width: 42%; text-align: center;">
                    <div style="font-size: 9pt;">Hormat kami, {{ $issuedOn }}</div>
                    <div style="height: 22mm; margin: 2mm 8mm 0; border-bottom: .8pt solid #1B2333; text-align: center;">
                        @if ($signature)<img src="{{ $signature }}" alt="Tanda tangan" style="max-height: 21mm; max-width: 40mm;">@endif
                    </div>
                    <div style="font-weight: bold; margin-top: 4pt;">{{ $settings['invoice_signer'] }}</div>
                    <div class="muted" style="font-size: 8pt;">Kita Jago Bimbel &amp; Private</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <table>
            <tr>
                <td style="padding-left: 14mm;">Kita Jago &nbsp;|&nbsp; Bimbel &amp; Private</td>
                <td style="padding-right: 14mm; text-align: right;">Dokumen ini sah dan diterbitkan secara elektronik oleh Kita Jago</td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
