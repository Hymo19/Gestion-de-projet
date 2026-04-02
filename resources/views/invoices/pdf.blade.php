<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1f2937; }

        .header { background: #4f46e5; color: white; padding: 30px 40px; }
        .header h1 { font-size: 24px; font-weight: bold; }
        .header p { font-size: 12px; opacity: 0.8; margin-top: 4px; }

        .content { padding: 30px 40px; }

        .info-grid { display: table; width: 100%; margin-bottom: 30px; }
        .info-col { display: table-cell; width: 50%; vertical-align: top; }

        .info-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; }
        .info-box h3 { font-size: 11px; text-transform: uppercase; color: #6b7280; margin-bottom: 10px; letter-spacing: 0.05em; }
        .info-box p { font-size: 13px; color: #1f2937; margin-bottom: 4px; }
        .info-box .label { color: #9ca3af; font-size: 11px; }

        .invoice-meta { text-align: right; }
        .invoice-meta .number { font-size: 20px; font-weight: bold; color: #4f46e5; }
        .invoice-meta .dates { margin-top: 8px; font-size: 12px; color: #6b7280; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead tr { background: #4f46e5; color: white; }
        thead th { padding: 10px 14px; text-align: left; font-size: 12px; }
        thead th.right { text-align: right; }
        tbody tr { border-bottom: 1px solid #f3f4f6; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tbody td { padding: 10px 14px; font-size: 13px; }
        tbody td.right { text-align: right; }

        .totals { float: right; width: 280px; }
        .totals table { margin: 0; }
        .totals td { padding: 6px 10px; }
        .totals .label { color: #6b7280; }
        .totals .value { text-align: right; font-weight: 500; }
        .totals .total-row td { background: #4f46e5; color: white; font-weight: bold; font-size: 14px; border-radius: 4px; }
        .totals .discount-row td { color: #ef4444; }

        .notes { clear: both; margin-top: 30px; padding: 14px; background: #f9fafb; border-left: 4px solid #4f46e5; border-radius: 4px; }
        .notes p { font-size: 12px; color: #6b7280; }

        .footer { margin-top: 40px; text-align: center; font-size: 11px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 16px; }

        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .status-emise   { background: #dbeafe; color: #1d4ed8; }
        .status-payee   { background: #dcfce7; color: #166534; }
        .status-annulee { background: #fee2e2; color: #991b1b; }
        .status-brouillon { background: #f3f4f6; color: #6b7280; }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
        <h1>FACTURE</h1>
        <p>GestionStock — Système de gestion</p>
    </div>

    <div class="content">

        {{-- Numéro + infos client --}}
        <div class="info-grid">
            <div class="info-col">
                <div class="info-box">
                    <h3>Client</h3>
                    <p><strong>{{ $invoice->client->name }}</strong></p>
                    @if($invoice->client->company)
                        <p>{{ $invoice->client->company }}</p>
                    @endif
                    @if($invoice->client->email)
                        <p class="label">{{ $invoice->client->email }}</p>
                    @endif
                    @if($invoice->client->phone)
                        <p class="label">{{ $invoice->client->phone }}</p>
                    @endif
                    @if($invoice->client->address)
                        <p class="label">{{ $invoice->client->address }}</p>
                    @endif
                </div>
            </div>
            <div class="info-col invoice-meta">
                <div class="number">{{ $invoice->invoice_number }}</div>
                <div class="dates">
                    <p>
                        <span style="color:#9ca3af">Émise le :</span>
                        {{ $invoice->issued_at ? $invoice->issued_at->format('d/m/Y') : '—' }}
                    </p>
                    @if($invoice->due_at)
                    <p>
                        <span style="color:#9ca3af">Échéance :</span>
                        {{ $invoice->due_at->format('d/m/Y') }}
                    </p>
                    @endif
                    <p style="margin-top:8px">
                        <span class="status-badge status-{{ $invoice->status }}">
                            {{ $invoice->statusLabel() }}
                        </span>
                    </p>
                    <p style="margin-top:8px; color:#9ca3af; font-size:11px">
                        Vendeur : {{ $invoice->user->name }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Lignes de facture --}}
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th class="right">Qté</th>
                    <th class="right">Prix unitaire</th>
                    <th class="right">Sous-total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                    <td class="right">{{ number_format($item->subtotal, 0, ',', ' ') }} FCFA</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totaux --}}
        <div class="totals">
            <table>
                <tr>
                    <td class="label">Total HT</td>
                    <td class="value">{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</td>
                </tr>
                @if($invoice->discount_amount > 0)
                <tr class="discount-row">
                    <td class="label">
                        Remise
                        @if($invoice->discount_type === 'percent')
                            ({{ $invoice->discount_value }}%)
                        @endif
                    </td>
                    <td class="value">- {{ number_format($invoice->discount_amount, 0, ',', ' ') }} FCFA</td>
                </tr>
                @endif
                <tr>
                    <td class="label">TVA ({{ $invoice->tva_rate }}%)</td>
                    <td class="value">{{ number_format($invoice->tva_amount, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL TTC</td>
                    <td style="text-align:right">{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</td>
                </tr>
            </table>
        </div>

        {{-- Notes --}}
        @if($invoice->notes)
        <div class="notes">
            <p><strong>Notes :</strong> {{ $invoice->notes }}</p>
        </div>
        @endif

        {{-- Footer --}}
        <div class="footer">
            <p>Merci pour votre confiance — GestionStock</p>
            <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        </div>

    </div>
</body>
</html>