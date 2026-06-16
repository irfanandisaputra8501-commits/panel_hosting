<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #1e293b; line-height: 1.6; margin: 0; padding: 0; }
        .invoice-box { max-width: 800px; margin: auto; padding: 40px; }
        .header { margin-bottom: 50px; border-bottom: 4px solid #3b82f6; padding-bottom: 20px; }
        .brand { font-size: 28px; font-weight: 900; color: #0f172a; text-transform: uppercase; letter-spacing: -1px; }
        .invoice-title { font-size: 14px; font-weight: bold; color: #64748b; margin-top: 5px; text-transform: uppercase; letter-spacing: 2px; }
        
        .status-box { float: right; text-align: right; }
        .status { padding: 8px 20px; border-radius: 50px; font-weight: bold; font-size: 12px; display: inline-block; text-transform: uppercase; letter-spacing: 1px; }
        .paid { background-color: #dcfce7; color: #166534; }
        .pending { background-color: #ffedd5; color: #9a3412; }
        .waiting_verification { background-color: #dbeafe; color: #1e40af; }
        
        .details { margin-bottom: 50px; margin-top: 30px; }
        .details-col { width: 50%; float: left; }
        .clear { clear: both; }
        
        .label { font-size: 10px; font-weight: 900; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px; display: block; }
        .info-text { font-size: 14px; font-weight: bold; color: #334155; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        th { background: #f8fafc; text-align: left; padding: 15px; border-bottom: 1px solid #e2e8f0; font-size: 10px; font-weight: 900; color: #64748b; text-transform: uppercase; }
        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #475569; }
        
        .total-section { float: right; width: 300px; margin-top: 20px; }
        .total-row { padding: 15px; background: #f8fafc; border-radius: 15px; }
        .total-label { font-size: 12px; font-weight: bold; color: #64748b; text-align: left; }
        .total-amount { font-size: 24px; font-weight: 900; color: #3b82f6; text-align: right; }

        .footer { text-align: center; color: #94a3b8; font-size: 10px; margin-top: 100px; border-top: 1px solid #f1f5f9; padding-top: 20px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <div class="status-box">
                <div class="status {{ $invoice->status }}">
                    {{ str_replace('_', ' ', $invoice->status) }}
                </div>
            </div>
            <div class="brand">{{ $siteSetting->site_name ?? 'IrfanHosting' }}</div>
            <div class="invoice-title">Official Digital Invoice</div>
        </div>

        <div class="details">
            <div class="details-col">
                <span class="label">Pelanggan</span>
                <span class="info-text">{{ $invoice->user->name }}</span><br>
                <span style="font-size: 12px; color: #64748b;">{{ $invoice->user->email }}</span>
            </div>
            <div class="details-col" style="text-align: right;">
                <span class="label">Nomor Invoice</span>
                <span class="info-text">#{{ $invoice->invoice_number }}</span><br>
                <span class="label" style="margin-top: 10px;">Tanggal Terbit</span>
                <span class="info-text">{{ $invoice->created_at->format('d F Y') }}</span>
            </div>
            <div class="clear"></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="70%">Deskripsi Layanan</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div style="font-weight: bold; color: #1e293b; font-size: 15px; margin-bottom: 5px;">{{ $invoice->hosting->package->name }}</div>
                        <div style="font-size: 11px; color: #94a3b8;">
                            Domain: {{ $invoice->hosting->domain_input }} | 
                            Durasi: {{ $invoice->hosting->package->duration }} Hari
                        </div>
                    </td>
                    <td style="text-align: right; font-weight: bold; font-size: 15px;">
                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total-section">
            <table style="margin-bottom: 0;">
                <tr class="total-row">
                    <td style="border: none;" class="total-label text-right">TOTAL BAYAR</td>
                    <td style="border: none;" class="total-amount">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
        <div class="clear"></div>

        <div class="footer">
            &copy; {{ date('Y') }} {{ $siteSetting->site_name ?? 'IrfanHosting' }} Digital Services<br>
            {{ $siteSetting->address ?? 'Pusat Hosting Terpercaya' }} | {{ $siteSetting->email ?? 'support@irfanhosting.com' }}
        </div>
    </div>
</body>
</html>
