@extends('layouts.app')

@section('content')
<div class="quotation-container">
<div class="quotation-container" style="margin-top:0; padding-top:0;">

<div class="header d-flex align-items-center justify-content-between">
    <!-- Left side: Logo -->
    <div class="logo">
        @if(!empty($global_data->companyMain->logo))
            <img src="{{ asset('storage/' . $global_data->companyMain->logo) }}" 
                 alt="Company Logo" 
                 style="width: 120px; height: auto; object-fit: contain;">
        @endif
    </div>

    <!-- Right side: Company Info -->
    <div class="company-info text-end">
        <h1 @if(!empty($global_data->companyMain->color)) style="color: {{ $global_data->companyMain->color }}" @endif>
            {{ $global_data->company_name }}
        </h1>
        <p>{{ $global_data->address }}, {{ $global_data->city }} - {{ $global_data->pin_code }}</p>
        <p>GST: {{ $global_data->gst_number }}</p>
        <p>Email: {{ $global_data->email_id }} | Phone: {{ $global_data->mobile_no }}{{ !empty($global_data->companyMain->mobile_no2) ? ', ' . $global_data->companyMain->mobile_no2 : '' }}</p>
    </div>
</div>

    
    <div class="quotation-header">
        <h2><u>Quotation</u></h2>
    </div>
    
    <div class="quotation-details-container">
        <div class="quotation-details">
        <p style="margin-bottom: 5px;"><strong>{{ $company_name }}</strong></p>
        
            <!-- <p>{{ $company->designation ?? '' }}</p> -->
            <p>{{ $company->time_attension ?? '' }}</p>
            <p>{{ $company->address ?? '' }}</p>
            <p>{{ $company->designation ?? '' }} {{ $company->state_name ?? '' }} {{ $company->pin_code ?? '' }}</p>
            @if($company->company_gst_type == 'GST')
                <p><strong>GST NO:</strong> {{ $company->gst_number }}</p>
            @endif
            <p><strong>Kind Attn:</strong> {{ $department_name }}</p>
            <!-- @if(!empty($quotation->inquiry_no))
                <p><strong>Enquiry No:</strong> {{ $quotation->inquiry_no }}</p>
            @endif -->
            <p><strong class="subject">Subject : <u><b>{{ $project_name }}</b></u></strong></p>

        </div>
        
        <div class="another-quotation-details">
            <p><strong>BQ NO:</strong> {{ $quotation->quotation_no }}</p>
            <p><strong>BQ Date:</strong> 
            @if($company->company_gst_type == 'GST')
                {{ $quotation->quotation_date }}
            @endif
            </p>
            <p><strong>GST Code:</strong> {{ $state_code }}</p>
        </div>
    </div>
    
    <table class="quotation-table">
        <tr>
            <th>S No</th>
            <th>Item Description</th>
            <th style="text-align:center;">Denom</th>
            <th style="text-align:center;">Quantity</th>
            <th style="text-align:center;">Unit Price</th>
            <th style="text-align:center;">Amount</th>
            <th style="display: none;">igst</th>
            <th style="display: none;">cgst</th>
            <th style="display: none;">sgst</th>
        </tr>
        @php
            $amount = 0;
            $gst_amount = 0;
            $total_amount = 0;
        @endphp
        @foreach($items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: justify;">{{ $item->description }}</td>
                <td style="text-align:center;">{{ $item->denom }}</td>
                <td style="text-align:center;">{{ $item->quantity }}</td>
                <td style="text-align:right;">{{ number_format($item->selling_price, 2) }}</td>
                <td style="text-align:right;">{{ number_format($item->amount, 2) }}</td>
            </tr>
            @php
                $amount += $item->amount;
                $gst_amount += $item->igst + $item->cgst + $item->sgst;
                $total_amount = $amount + $gst_amount;
            @endphp
        @endforeach

    </table>
    
    <div class="quotation-total">
        <p>Amount: {{ number_format($amount, 2) }}</p>
        <p>GST Amount: {{ number_format($gst_amount, 2) }}</p>
        <p>Total Amount: {{ number_format(round($total_amount, 2)) }}</p>
    </div>
    
    <hr>
    
    <div class="inr-price">
        <p>INR Price(in words): {{ convertNumberToWord(round($total_amount,2)) }}</p>

        @if(!empty($items->first()->additional_remarks))
            <p>Notes: {{ $items->first()->additional_remarks }}</p>
        @endif
    </div>
    
    <hr>

    <h4 style="text-decoration: underline;">Terms and Conditions:</h4>
    <ol type='a'>
        <li style="margin:0px; padding:0px;">Quotation is fixed price and can not be altered after acceptance.</li>
        <li>Quotation validity: {{ $quotation->validity }}.</li>
        <li>Delivery period: {{ $quotation->delivery_days }} .</li>
        <li style="margin:0px; padding:0px;">Jurisdiction : Visakhapatnam.</li>
        <li style="margin:0px; padding:0px;">Payment within 45 day as per MS ME guidlines.</li>
    </ol>

    <h4 style="text-decoration: underline;">HSN and GST%:</h4>
    
    <table class="quotation-table">
        <tr>
            <th>S No</th>
            <th>HSN code and GST%</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
        </tr>
        @php 
            $serial_numbe = 1;
            $igst = 0;
            $cgst = 0;
            $sgst = 0;
        @endphp
        @foreach($items as $item)
        <tr>
            <td>{{ $serial_numbe++ }}</td>
            <td>{{ $item->hsn }}%</td>
            <td style="text-align: right;">{{ number_format($item->igst,2) }}</td>
            <td style="text-align: right;">{{ number_format($item->cgst,2) }}</td>
            <td style="text-align: right;">{{ number_format($item->sgst,2) }}</td>
        </tr>
        @php
            $igst += $item->igst;
            $cgst += $item->cgst;
            $sgst += $item->sgst;
        @endphp
        @endforeach
    </table>  
    
    <div class="quotation-total">
        <p>Total GST: {{ round(($igst + $cgst + $sgst),2) }}</p>
    </div>

    <div class="footer">
        <h2>Your purchase order is our motivation</h2>
        <p>Feel free to contact us for any query.</p>
    </div>
</div>

<div class="container mt-5 mb-5 pb-10">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <button id="btnId" type="button" onclick="this.style.display='none'; printPage()" class="btn btn-success d-flex align-items-center mr-2 no-print">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer mr-2" viewBox="0 0 16 16">
                    <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                    <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
                </svg>
                Print
            </button>
            
            @if($quotation->authorized != 1 && auth()->user()->hasPermission('authorize_quotations'))
            <button disabled onclick="authorized('{{ $quotation->quotation_no }}')" class="btn btn-primary no-print" id="authorizedBtn">AUTHORIZED</button>
            @endif
        </div>
        
        <select class="btn btn-primary no-print" name="quotation_type" id="quotation_type">
            <option selected disabled>Select</option>
            <option value="payments">Payments</option>
            <option value="payments and works">Payments And Works</option>
        </select>
        
        <div>
            <button onclick="history.back()" class="btn btn-secondary no-print">Back</button>
        </div>
    </div>
</div>

<script>
document.getElementById('quotation_type').addEventListener('change', function () {
    if(this.value){
        document.getElementById('authorizedBtn').disabled=false;
    }else{
        document.getElementById('authorizedBtn').disabled=true;
    }
});

function authorized(quotation_no) {
    if (confirm("Do you want to Authorize this Quote")) {
        let quotation_type = document.getElementById('quotation_type').value;
        if(!quotation_type){
            return;
        }
        const data = {
            quotation: quotation_no,
            quotation_type: quotation_type,
            _token: '{{ csrf_token() }}'
        };
        
        fetch("{{ route('quotes.authorize') }}", {
            method: "POST",
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            }
        });
    }
}

function printPage() {
    window.print();
}
</script>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

.subject {
    text-transform: uppercase;
}

.quotation-container {
    max-width: 98%;
    margin: 5px auto;
    background: white;
    padding: 5px;
    border-radius: 5px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.header .company-info {
    text-align: right;
}

.header img {
    width: 10%;
}

.header h1 {
    font-size: 45px;
    margin: 0;
    color: #0047AB;
    text-shadow: 2px 2px grey;
}

.header p {
    margin: 5px 0;
    font-size: 16px;
    color: #666;
}

.quotation-header {
    text-align: center;
    margin-bottom: 20px;
}

.quotation-header h2 {
    font-size: 28px;
    color: #333;
    margin: 0;
}

.quotation-details-container {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0px;
}

.quotation-details {
    width: 74%;
}

.another-quotation-details {
    width: 25%;
}

.quotation-details p, .another-quotation-details p {
    margin: 0px 0;
    font-size: 16px;
    color: #333;
}

.quotation-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.quotation-table th, .quotation-table td {
    border: 1px solid #ddd;
    padding: 5px;
}

.quotation-table th {
    background-color: #f8f8f8;
    font-weight: bold;
    color: #333;
}

.quotation-table td {
    color: #333;
}

.quotation-total {
    margin-top: 5px;
    text-align: right;
}

.quotation-total p {
    font-size: 18px;
    font-weight: bold;
    color: #333;
    margin: 0;
}

.footer {
    text-align: center;
    margin-top: 10px;
}

.footer h2 {
    font-size: 22px;
    color: #333;
    margin: 0;
}

.footer p {
    margin: 5px 0;
    font-size: 16px;
    color: #666;
}

/* removed empty .firm-header rule */

/* print settings: use A4 and sensible margins */
@page { size: A4; margin: 10mm; }

@media print {
    /* hide interactive UI */
    .no-print { display: none !important; }

    /* hide everything first, then show only the quotation */
    body * { visibility: hidden; }
    .quotation-container, .quotation-container * { visibility: visible; }

    /* Allow normal document flow so content can span multiple pages */
    .quotation-container {
        position: static !important;
        display: block;
        width: auto;
        max-width: 100%;
        padding: 0; /* page margins handled by @page */
        box-shadow: none;
        background: transparent;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* ensure images scale to page width */
    .quotation-container img { max-width: 100% !important; height: auto !important; }

    /* Table printing: allow header to repeat and avoid breaking rows awkwardly */
    table { page-break-inside: auto; border-collapse: collapse; }
    thead { display: table-header-group; }
    tfoot { display: table-footer-group; }
    tr { page-break-inside: avoid; page-break-after: auto; }

    /* Make sure long paragraphs break naturally */
    p { orphans: 3; widows: 3; }
}
</style>

@endsection

@php
function convertNumberToWord($number) {
    $no = round($number);
    $hundred = null;
    $digits_1 = strlen($no);
    $i = 0;
    $str = array();
    $words = array(
        '0' => '', '1' => 'One', '2' => 'Two', '3' => 'Three', '4' => 'Four', '5' => 'Five',
        '6' => 'Six', '7' => 'Seven', '8' => 'Eight', '9' => 'Nine', '10' => 'Ten',
        '11' => 'Eleven', '12' => 'Twelve', '13' => 'Thirteen', '14' => 'Fourteen',
        '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen', '18' => 'Eighteen',
        '19' => 'Nineteen', '20' => 'Twenty', '30' => 'Thirty', '40' => 'Forty',
        '50' => 'Fifty', '60' => 'Sixty', '70' => 'Seventy', '80' => 'Eighty', '90' => 'Ninety'
    );
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

    while ($i < $digits_1) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str[] = ($number < 21) ? $words[$number] . " " . $digits[$counter] . $plural . " " . $hundred :
                $words[floor($number / 10) * 10] . " " . $words[$number % 10] . " " . $digits[$counter] . $plural . " " . $hundred;
        } else $str[] = null;
    }
    
    $str = array_reverse($str);
    $result = implode('', $str);
    
    return "Rupees " . $result . "Only";
}
@endphp