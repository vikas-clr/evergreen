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
      <tr class="no-border">
        <td class="no-border" style="width:70%;text-align: left; font-weight:bold">GSTIN <?= get_settings('m_app_gstno') ?></td>
        <td class="no-border" style="text-align: right; font-weight:bold">Original Copy (o)</td>
        <td class="no-border" style="text-align: right; font-weight:bold">Duplicate Copy ()</td>
      </tr>
    </table>
    <table class="no-border" style="text-transform:uppercase;">

      <tr>
        <td style="font-size:large; font-weight:bolder;">TAX INVOICE</td>
      </tr>
      <tr>
        <td style="font-size:large; font-weight:bolder;background-color: greenyellow;"><?= get_settings('m_app_title') ?></td>
      </tr>
      <tr>
        <td><?= get_settings('m_app_address') ?><br>
          Registration Number : <?= get_settings('m_app_gstno') ?>, Mobile No. <?= get_settings('m_app_mobile') ?></td>
      </tr>
      <tr>
        <td> </td>
      </tr>


    </table>
    <table class="no-border">
      <tr>
        <td style="width: 50%;" class="text-left">
          <strong>Party Name: <?= $edit_value->m_farmer_name ?></strong><br>
          Party Address: <?= $edit_value->m_farmer_address ?><br>
          Party GSTNO: <br>
          State Code:
        </td>
        <td style="width: 50%;" class="text-left">
          Invoice No: <?= $edit_value->m_inv_no ?><br>
          Date: <?= date('d-m-Y', strtotime($edit_value->m_inv_date)) ?><br>
          Sale Type: STATE SALE<br>
          Vehicle No:
        </td>
      </tr>
      <tr>
        <td colspan="2"> </td>
      </tr>
    </table>

    <table style="min-height: 400px;">
      <thead style="background-color: greenyellow;">
        <th>SR.</th>
        <th>PRODUCT</th>
        <th>HSN CODE</th>
        <th>Qty KG/Lit.</th>
        <th>Rate</th>
        <th>Total Amount</th>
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
            </tr>
        <?php
          }
        }
        ?>
      </tbody>
    </table>
    <table>
      <tbody>
        <tr>
          <td colspan="3" style="text-align: right;">Total</td>
          <td></td>
          <td>Amount</td>
          <td><?= $edit_value->m_inv_amount ?></td>
        </tr>
        <tr>
          <td colspan="4" rowspan="3" style="text-align: left;font-size:medium;"><strong>Amount in words- <?= convert_number_to_words($edit_value->m_inv_totalamt) ?></strong></td>
          <td>GST 2.5%</td>
          <td><?= $edit_value->m_inv_taxamt / 2 ?></td>
        </tr>
        <tr>
          <td>GST 2.5%</td>
          <td><?= $edit_value->m_inv_taxamt / 2 ?></td>
        </tr>
        <tr>
          <td>Total Amount</td>
          <td><?= $edit_value->m_inv_totalamt ?></td>
        </tr>
        <tr>
          <td colspan="6">Bank Details:-IndusInd Bank, Ground Floor, Plot No 3/20, Station Road,<br>
            Opposit Hotel Alka Palace, Ward No-24, Durg, Chhattisgarh-491001 <br>
            A/c No - 257566033555, IFSC - INDB0001531</td>
        </tr>
        <tr>
          <td colspan="3" rowspan="2" class="terms text-left">
            <strong>Terms & Conditions</strong><br>
            1. Goods once sold cannot be taken back.<br>
            2. Seller not responsible for goods in transit.<br>
            3. Submit sales tax declaration on time.<br>
            4. Interest @ 24% p.a. will be charged on late payment.<br>
            5. Payment must be made via DD/Cheque. No cash accepted.
          </td>
          <td colspan="3"><strong>Receiver</strong><br></td>
        </tr>
        <tr>
          <td colspan="3" class="text-right"><strong>For <?= get_settings('m_app_title') ?></strong></td>
        </tr>
      </tbody>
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