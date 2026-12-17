<?php
require '../includes/sheets.php';   // same helper and same script URL as the other pages

const DEBUG = true;

$rows       = [];
$error      = '';
$active_sku = 0;
$low_sku    = 0;
$no_sku     = 0;
$categories = [];

try {
    $rows = sheets('select', 'products');

    if (!is_array($rows)) {
        throw new Exception('Bad reply from Google Sheets.');
    }

    /* Summary numbers, worked out before any HTML is printed */
    foreach ($rows as $r) {
        $avail = (int)$r['availability'];
        if ($avail === 0) {
            $no_sku++;
        } elseif ($avail === 2) {
            $low_sku++;
            $active_sku++;
        } else {
            $active_sku++;
        }
        if (trim((string)$r['category']) !== '') {
            $categories[strtolower(trim($r['category']))] = true;
        }
    }
} catch (Exception $ex) {
    $error = 'Could not load products from the sheet.';
    if (DEBUG) {
        $error .= ' [' . $ex->getMessage() . ']';
    }
}

/* Escape text before printing it in HTML */
function e($text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Products – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, products.css is only for this page -->
    <link rel="stylesheet" href="../includes/base.css">
    <link rel="stylesheet" href="products.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="../Dashboard/dashboard.php">Dashboard</a>
    <a href="../Rfq/rfq-quotations.php">RFQ/Quotations</a>
    <a href="../Products/products.php" class="active">Products</a>
    <a href="../Supplier/suppliers.php">Suppliers</a>
    <a href="../Tender_bids/tenders-bids.php">Tenders/Bids</a>
    <a href="../Documents/documents.php">Documents</a>
    <a href="../Clients/clients.php">Clients</a>
    <a href="../Messages/messages.php">Messages</a>
    <a href="../EmployeeManage/employee-management.php">Employee Management</a>
  </div>

  <div class="main">

    <!-- Top bar -->
    <div class="topbar">
      <div><small>SALES WORKSPACE</small><h2>Products</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Product catalog</h1><p>Manage sellable items, stock availability, and list prices.</p></div>
  <button class="btn">+ Add product</button>
</div>

<?php if ($error): ?>
  <div class="lg-error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Active SKUs</span><strong><?= $active_sku ?></strong><small>Across <?= count($categories) ?> product categories</small></div>
  <div class="card stat"><span>Low stock</span><strong><?= $low_sku ?></strong><small>Below reorder point</small></div>
  <div class="card stat"><span>Out of stock</span><strong><?= $no_sku ?></strong><small>Awaiting replenishment</small></div>
</div>

<div class="layout">
  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Catalog items</h3><span>Search name or SKU... &nbsp; Category ▾</span></div>

    <div class="tabs">
          <button class="on">All products</button>
          <button>Low stock</button>
          <button>Out of stock</button>
    </div>

    <table>
      <tr><th>Product / SKU</th><th>Category</th><th>Stock</th><th>List price</th><th>Availability</th></tr>
      <?php if (count($rows) > 0): ?>
        <?php foreach ($rows as $row): ?>
          <?php
            $avail = (int)$row['availability'];
            if ($avail === 0)      { $color = 'grey';   $label = 'Out of Stock'; }
            elseif ($avail === 2)  { $color = 'orange'; $label = 'Low Stock'; }
            else                   { $color = 'green';  $label = 'In Stock'; }
          ?>
          <tr>
            <td><b><?= e($row['product_name']) ?></b><small><?= e($row['sku_num']) ?></small></td>
            <td><?= e($row['category']) ?></td>
            <td><?= e(sprintf('Amount in stock: %d', (int)$row['stock'])) ?></td>
            <td><?= e(sprintf('$%.2f', (float)$row['list_price'])) ?></td>
            <td><span class="badge <?= $color ?>"><?= $label ?></span></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5">0 results</td></tr>
      <?php endif; ?>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 159</span><span>1 / 20</span></div>
  </div>

    <!-- Right-hand panel -->
    <div>
      <div class="card side">
        <small>Selected product</small>
        <h4>EdgeSwitch 24 PoE</h4>
        <div class="sub">NET-ES24-P · Networking</div>
      <span class="badge orange">Low stock</span>
      <dl>
        <div><dt>Available</dt><dd>6 units</dd></div>
        <div><dt>Reorder point</dt><dd>10 units</dd></div>
        <div><dt>List price</dt><dd>$680</dd></div>
        <div><dt>Preferred supplier</dt><dd>Orion Supply Co.</dd></div>
      </dl>
        <button class="btn light">View product</button>
      </div>
      <div class="note warm"><b>Reorder needed</b>Stock is 4 units below the reorder point. The preferred supplier has a 10-business-day lead time.</div>
    </div>

</div>
    </div>
  </div>

  </body>
</html>