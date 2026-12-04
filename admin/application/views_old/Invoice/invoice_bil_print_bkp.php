<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>GST Invoice</title>
  <style>
    body {
      font-size: 12px;
      font-family: Arial, sans-serif;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 5px;
      text-align: center;
    }

    .no-border {
      border: none;
    }

    .header-title {
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      margin: 10px 0;
    }

    .text-left {
      text-align: left;
    }

    .text-right {
      text-align: right;
    }

    .text-bold {
      font-weight: bold;
    }

    .terms {
      font-size: 11px;
    }
  </style>
  <?php if ($printtype == 1) { ?>
    <style>
      #content-to-pdf {
        padding: 10px;
      }
    </style>
  <?php } ?>
</head>

<body>
  <div id="content-to-pdf">
    <table class="no-border">
      <tr>
        <td style="width: 50%;" class="text-left">
          <strong><?= get_settings('m_app_title') ?></strong><br>
          <?= get_settings('m_app_address') ?><br>
          Phone: <?= get_settings('m_app_mobile') ?><br>
        </td>
        <td style="width: 50%;" class="text-left">
          <strong><?= $edit_value->m_farmer_name ?></strong><br>
          <?= $edit_value->m_farmer_address ?><br>
          Ph.No: <?= $edit_value->m_farmer_mobile ?>
        </td>
      </tr>

    </table>
    <table class="no-border">
      <tr>
        <td> E-Mail: <?= get_settings('m_app_email') ?></td>
        <td rowspan="2">GST INVOICE</td>
        <td>Invoice No- <?= $edit_value->m_inv_no ?></td>
        <td>Date - <?= date('d-m-Y', strtotime($edit_value->m_inv_date)) ?></td>
      </tr>
      <tr>
        <td> GSTIN: <?= get_settings('m_app_gstno') ?></td>
        <td>Sale Man- <?= $edit_value->officer_assigned?></td>
        <td>Due Date-</td>
      </tr>
    </table>

    <table>
      <thead>
        <th>SR.</th>
        <th>PRODUCT</th>
        <th>HSN CODE</th>
        <th>QTY</th>
        <th>MRP</th>
        <th>Value</th>
        <th>GST</th>
        <th>Amount</th>
      </thead>
      <tbody>
        <?php
        $tqty = 0;
        if (!empty($id)) {
          $cou = 0;
          foreach ($edit_value->item_data as $kry) {
            $cou++;
            $tqty += $kry->inv_item_qty;
        ?>
            <tr>
              <td><?= $cou ?></td>
              <td><?= $kry->m_pro_name ?></td>
              <td><?= $kry->m_pro_hsn ?></td>
              <td><?= $kry->inv_item_qty ?></td>
              <td><?= $kry->inv_item_rate ?></td>
              <td><?= $kry->inv_item_subtotal ?></td>
              <td><?= $kry->inv_item_gst ?></td>
              <td><?= $kry->inv_item_netamt ?></td>
            </tr>

        <?php
          }
        }
        ?>

      </tbody>
    </table>

    <p class="text-right text-bold">TOTAL PCS : <?= $tqty ?></p>

    <table>

      <tr>
        <td>Sub Total</td>
        <td><?= $edit_value->m_inv_amount ?></td>
        <td>Payment Method</td>
        <td><?= $edit_value->m_inv_method ?></td>
      </tr>
      <tr>
        <td>Total Tax</td>
        <td><?= $edit_value->m_inv_taxamt ?></td>
        <td>Amount Paid</td>
        <td><?= $edit_value->m_inv_amtpaid ?></td>
      </tr>
      <tr>
        <td>Total Discount</td>
        <td><?= $edit_value->m_inv_discount ?></td>
        <td>Due Amount</td>
        <td><?= $edit_value->m_inv_dueamt ?></td>
      </tr>
      <tr>
        <td>Grand Total</td>
        <td><?= $edit_value->m_inv_totalamt ?></td>
        <td colspan="2"></td>
      </tr>
    </table>

    <p><strong>Rs. <?= convert_number_to_words($edit_value->m_inv_totalamt) ?></strong></p>

    <table class="no-border">
      <tr>
        <td class="terms text-left">
          <strong>Terms & Conditions</strong><br>
          Goods once sold will not be taken back or exchanged.<br>
          Bills not paid due date will attract 24% interest.
        </td>
        <td class="text-right">
          <strong>Receiver</strong><br>
        </td>
        <td class="text-right">
          For <?= get_settings('m_app_title') ?>
        </td>
      </tr>
    </table>
  </div>
  <!-- jsPDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <!-- html2pdf.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
  <?php if ($printtype == 1) { ?>
    <script>
      window.onload = function() {
        const element = document.getElementById('content-to-pdf');
        html2pdf()
          .from(element) // Select the element to convert
          .save('<?= $fileName ?>'); // Set the filename for the PDF
        setTimeout(function() {
          window.history.back();
        }, 2000);
      }
    </script>
  <?php } else { ?>
    <script>
      window.onload = function() {
        window.print();
      };

      window.onafterprint = function() {
        window.history.back();
      };
    </script>
  <?php } ?>



</body>

</html>