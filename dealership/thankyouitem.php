<!-- thankyouitem.php -->
<?php
session_start();
$paymentId = $_GET['payment_id'] ?? 'N/A';
$amount = $_GET['amount'] ?? '0.00';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Success - Invoice</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .invoice-box {
      max-width: 800px;
      margin: auto;
      padding: 30px;
      border: 1px solid #eee;
      box-shadow: 0 0 10px rgba(0,0,0,.15);
      font-size: 16px;
    }
    .invoice-box table {
      width: 100%;
    }
    .text-right {
      text-align: right;
    }
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body>
<div class="invoice-box">
  <h2 class="text-center">Car Point - Invoice</h2>
  <p><strong>Payment ID:</strong> <?= htmlspecialchars($paymentId) ?></p>
  <p><strong>Date:</strong> <?= date('d-m-Y H:i') ?></p>

  <table class="table table-bordered mt-4">
    <thead>
      <tr>
        <th>Item</th>
        <th>Qty</th>
        <th>Unit Price (₹)</th>
        <th>Subtotal (₹)</th>
      </tr>
    </thead>
    <tbody id="invoiceBody">
      <!-- Items from JS -->
    </tbody>
    <tfoot>
      <tr>
        <td colspan="3" class="text-end"><strong>Total</strong></td>
        <td><strong>₹<?= number_format((float)$amount, 2) ?></strong></td>
      </tr>
    </tfoot>
  </table>

  <div class="text-center no-print mt-4">
    <button class="btn btn-success" onclick="window.print()">🖨 Print</button>
    <button class="btn btn-primary" onclick="window.print()">⬇️ Download</button>
    <a href="services-parts.php" class="btn btn-secondary">⬅ Back</a>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const cart = JSON.parse(sessionStorage.getItem("purchasedCart")) || [];
  const tbody = document.getElementById("invoiceBody");
  cart.forEach(item => {
    const subtotal = item.qty * item.price;
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${item.name}</td>
      <td>${item.qty}</td>
      <td>₹${item.price}</td>
      <td>₹${subtotal}</td>
    `;
    tbody.appendChild(row);
  });
});

// Download invoice as PDF
function downloadPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();
  doc.html(document.querySelector(".invoice-box"), {
    callback: function (doc) {
      doc.save("Invoice_CarPoint.pdf");
    },
    x: 10,
    y: 10
  });
}
</script>
</body>
</html>
