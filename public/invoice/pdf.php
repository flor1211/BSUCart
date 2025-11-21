<?php
    require_once __DIR__ . '/../../fpdf/fpdf186/fpdf.php';

    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();

    // -------------------
    // Example Variables
    // -------------------
    $sellerName = 'BSUCart';
    $invoiceDate = 'November 21, 2025';
    $invoiceNo = 'INV-1001';

    $billToName = 'Juan Dela Cruz';
    $billToEmail = 'juan.delacruz@example.com';
    $billToSRCode = '23-22222';
    $billToMobile = '09123456789';

    // Items (added 'variation' key)
    $items = [
        ['name' => 'College Blouse', 'variation' => 'Size M', 'price' => 500.00, 'qty' => 2],
        ['name' => 'School Skirt', 'variation' => 'Size 28', 'price' => 600.00, 'qty' => 1],
        ['name' => 'School Tie', 'variation' => 'Color Red', 'price' => 150.00, 'qty' => 3],
    ];

    // Payment & Pickup Details
    $paymentType = 'Onsite';
    $paymentStatus = 'Pending';
    $pickupStatus = 'Pending';
    $pickupDate = 'November 25, 2025';
    $claimedAt = 'N/A';

    // -------------------
    // Header: BSUCart on left | Invoice Date & No aligned to the right
    // -------------------
    $pdf->SetFont('Arial', 'B', 20);
    $pdf->Cell(100, 10, $sellerName, 0, 0, 'L'); // BSUCart on left

    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 5, 'Invoice Date: ' . $invoiceDate, 0, 1, 'R'); // aligned right
    $pdf->Cell(100, 5, '', 0, 0); // empty cell to stay under left BSUCart
    $pdf->Cell(0, 5, 'Invoice No: ' . $invoiceNo, 0, 1, 'R'); // aligned right

    $pdf->Ln(5);

    // -------------------
    // Bill To
    // -------------------
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(130, 5, 'Bill To:', 0, 1);

    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(40, 5, 'Full Name:', 0, 0);
    $pdf->Cell(90, 5, $billToName, 0, 1);

    $pdf->Cell(40, 5, 'Email:', 0, 0);
    $pdf->Cell(90, 5, $billToEmail, 0, 1);

    $pdf->Cell(40, 5, 'SR Code:', 0, 0);
    $pdf->Cell(90, 5, $billToSRCode, 0, 1);

    $pdf->Cell(40, 5, 'Mobile:', 0, 0);
    $pdf->Cell(90, 5, $billToMobile, 0, 1);

    $pdf->Ln(5);

    // -------------------
    // Order Code
    // -------------------
    $orderdet = 'Order Details';
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 6, $orderdet, 0, 1, 'L');  // Align left
    $pdf->Ln(2); // Small gap before table

    // -------------------
    // Table Header
    // -------------------
    $pdf->SetFont('Arial', 'B', 10);

    // Adjusted column widths to fit A4
    $colWidths = [
        'sn' => 10,
        'product' => 60,
        'variation' => 40,
        'price' => 30,
        'qty' => 25,
        'total' => 25
    ];

    $pdf->Cell($colWidths['sn'], 8, 'S/N', 1, 0, 'C');
    $pdf->Cell($colWidths['product'], 8, 'Product Name', 1, 0, 'C');
    $pdf->Cell($colWidths['variation'], 8, 'Size/Variation', 1, 0, 'C');
    $pdf->Cell($colWidths['price'], 8, 'Price', 1, 0, 'C');
    $pdf->Cell($colWidths['qty'], 8, 'Qty', 1, 0, 'C');
    $pdf->Cell($colWidths['total'], 8, 'Total', 1, 1, 'C');

    // -------------------
    // Table Data
    // -------------------
    $pdf->SetFont('Arial', '', 10);
    $totalAmount = 0;

    foreach ($items as $i => $item) {
        $lineTotal = $item['price'] * $item['qty'];
        $totalAmount += $lineTotal;

        $pdf->Cell($colWidths['sn'], 6, $i+1, 1, 0, 'C');
        $pdf->Cell($colWidths['product'], 6, $item['name'], 1, 0, 'C');
        $pdf->Cell($colWidths['variation'], 6, $item['variation'], 1, 0, 'C');
        $pdf->Cell($colWidths['price'], 6, number_format($item['price'], 2), 1, 0, 'C');
        $pdf->Cell($colWidths['qty'], 6, $item['qty'], 1, 0, 'C');
        $pdf->Cell($colWidths['total'], 6, number_format($lineTotal, 2), 1, 1, 'R'); // Right-aligned
    }

    // -------------------
    // Total Amount
    // -------------------
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell($colWidths['sn'] + $colWidths['product'] + $colWidths['variation'] + $colWidths['price'] + $colWidths['qty'], 8, 'Total', 1, 0, 'R'); // Right-aligned
    $pdf->Cell($colWidths['total'], 8, number_format($totalAmount, 2), 1, 1, 'R');

    $pdf->Ln(5);

    // -------------------
    // Payment & Claiming Details Side by Side
    // -------------------
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(95, 6, 'Payment Details:', 0, 0, 'L');
    $pdf->Cell(95, 6, 'Claiming Information:', 0, 1, 'L');

    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(45, 5, 'Payment Type:', 0, 0);
    $pdf->Cell(50, 5, $paymentType, 0, 0);
    $pdf->Cell(45, 5, 'Pickup Status:', 0, 0);
    $pdf->Cell(50, 5, $pickupStatus, 0, 1);

    $pdf->Cell(45, 5, 'Payment Status:', 0, 0);
    $pdf->Cell(50, 5, $paymentStatus, 0, 0);
    $pdf->Cell(45, 5, 'Pickup Date:', 0, 0);
    $pdf->Cell(50, 5, $pickupDate, 0, 1);

    $pdf->Cell(45, 5, '', 0, 0);
    $pdf->Cell(50, 5, '', 0, 0);
    $pdf->Cell(45, 5, 'Claimed Date & Time:', 0, 0);
    $pdf->Cell(50, 5, $claimedAt, 0, 1);

    $pdf->Output();
?>
