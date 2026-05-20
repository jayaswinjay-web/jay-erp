<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { width: 100%; margin-bottom: 30px; }
        .company-logo { max-height: 80px; }
        .invoice-title { font-size: 24px; font-weight: bold; color: #333; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; vertical-align: top; }
        .bill-to { background: #f5f5f5; padding: 15px; border-radius: 5px; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th { background: #333; color: #fff; padding: 10px; text-align: left; }
        .items-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .totals { width: 300px; margin-left: auto; }
        .totals td { padding: 5px; }
        .total-row { font-weight: bold; font-size: 14px; }
        .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td width="50%">
                @if($company->logo)
                    <img src="{{ public_path($company->logo) }}" class="company-logo">
                @endif
                <h2>{{ $company->name }}</h2>
                <div>{{ $company->address_line1 }}</div>
                <div>{{ $company->address_line2 }}</div>
                <div>{{ $company->city }}, {{ $company->state }} {{ $company->postal_code }}</div>
                <div>{{ $company->country }}</div>
                <div>Phone: {{ $company->phone }}</div>
                <div>Email: {{ $company->email }}</div>
            </td>
            <td width="50%" align="right">
                <div class="invoice-title">INVOICE</div>
                <div style="margin-top: 20px;">
                    <strong>Invoice #:</strong> {{ $invoice->invoice_number }}<br>
                    <strong>Date:</strong> {{ $invoice->invoice_date->format('M d, Y') }}<br>
                    <strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}<br>
                    <strong>Status:</strong> {{ ucfirst($invoice->status) }}
                </div>
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td width="50%">
                <div class="bill-to">
                    <strong>BILL TO:</strong><br>
                    <strong>{{ $invoice->customer->company_name }}</strong><br>
                    @if($invoice->customer->contact_person)
                        {{ $invoice->customer->contact_person }}<br>
                    @endif
                    @if($invoice->customer->billing_address_line1)
                        {{ $invoice->customer->billing_address_line1 }}<br>
                        {{ $invoice->customer->billing_address_line2 }}<br>
                        {{ $invoice->customer->billing_city }}, {{ $invoice->customer->billing_state }} {{ $invoice->customer->billing_postal_code }}<br>
                        {{ $invoice->customer->billing_country }}
                    @endif
                </div>
            </td>
            <td width="50%"></td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Tax %</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ number_format($item->quantity, 2) }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ number_format($item->tax_percent, 2) }}%</td>
                    <td>{{ number_format($item->quantity * $item->unit_price * (1 + $item->tax_percent/100), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td><strong>Subtotal:</strong></td>
            <td align="right">{{ number_format($invoice->subtotal, 2) }}</td>
        </tr>
        @if($invoice->discount > 0)
        <tr>
            <td><strong>Discount:</strong></td>
            <td align="right">-{{ number_format($invoice->discount, 2) }}</td>
        </tr>
        @endif
        <tr>
            <td><strong>Tax:</strong></td>
            <td align="right">{{ number_format($invoice->tax_amount, 2) }}</td>
        </tr>
        <tr class="total-row">
            <td><strong>TOTAL:</strong></td>
            <td align="right">{{ number_format($invoice->total, 2) }}</td>
        </tr>
    </table>

    @if($invoice->notes)
        <div style="margin-top: 30px;">
            <strong>Notes:</strong><br>
            {!! nl2br(e($invoice->notes)) !!}
        </div>
    @endif

    @if($invoice->terms)
        <div style="margin-top: 15px;">
            <strong>Terms & Conditions:</strong><br>
            {!! nl2br(e($invoice->terms)) !!}
        </div>
    @endif

    <div class="footer">
        <table width="100%">
            <tr>
                <td>{{ $company->name }} | {{ $company->email }} | {{ $company->phone }}</td>
                <td align="right">Page {{ $page ?? 1 }} of {{ $totalPages ?? 1 }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
