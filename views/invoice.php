<?php
ob_start();
?>
 
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Invoice</h2>
                <p class="text-muted mb-0">Order #O001</p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-primary no-print"><i class="bi bi-printer me-1"></i>Print</button>
            </div>
        </div>
    </div>
</div>
 
<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h4>Soaked Society Sdn Bhd</h4>
                <p class="text-muted mb-0">Sales Invoice</p>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Invoice No.: </strong>O001<br>
                <strong>Date: </strong>2026-10-03
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Customer</strong><br>
                Anna Jibbs<br>
                017-2121245<br>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Staff</strong><br>
                Ammar Todd<br>
                ammartodd67@gmail.com
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Fluffy Hood Parka - Black (R005)</td>
                        <td>RM189.00</td>
                        <td>2</td>
                        <td class="text-end">RM378.00</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Waterproof Poncho - Yellow (R008)</td>
                        <td>RM69.90</td>
                        <td>1</td>
                        <td class="text-end">RM69.90</td>
                    </tr>
                </tbody>
                <tfoot><tr><th colspan="4" class="text-end">Grand Total</th><th class="text-end">RM447.90</th></tr></tfoot>
            </table>
        </div>
        <a href="orderdetails.php" class="btn btn-secondary no-print"><i class="bi bi-arrow-left me-1"></i>Back to Details</a>
    </div>
</div>
 
<style>
@page {
    margin: 0;
}
</style>

<style>
@media print {
    body {
        margin: 0;
        padding: 15mm; /* replaces the page margin you just removed */
    }

 /* Hide sidebar, burger header and buttons */
    #mySidebar,
    #myBurger,
    .no-print {
        display: none !important;
    }

    /* Make the content fill the whole page */
    body,
    .bg-light {
        background: #fff !important;
    }
    .p-4 {
        padding: 0 !important;
    }

    /* Clean cards: no shadow, no border */
    .card,
    .card.border-start {
        box-shadow: none !important;
        border: 0 !important;
    }

    /* Keep table header/stripe colors when printing */
    .table-dark th,
    .table-striped > tbody > tr:nth-of-type(odd) > * {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    tr {
        page-break-inside: avoid;
    }
}
</style>
 
<?php
$content = ob_get_clean();
require_once 'layout.php';
?>