<?php
require '../includes/sheets.php';   // same helper and same script URL as register/login

const DEBUG = true;

$rows            = [];
$error           = '';
$active_clients  = 0;
$industry_count  = 0;

try {
    $rows = sheets('select', 'clients');

    if (!is_array($rows)) {
        throw new Exception('Bad reply from Google Sheets.');
    }

    /* Summary numbers, worked out before any HTML is printed */
    $industries = [];
    foreach ($rows as $r) {
        if ((int)$r['status'] === 1) {
            $active_clients++;
        }
        if (trim((string)$r['industry']) !== '') {
            $industries[strtolower(trim($r['industry']))] = true;
        }
    }
    $industry_count = count($industries);
} catch (Exception $ex) {
    $error = 'Could not load clients from the sheet.';
    if (DEBUG) {
        $error .= ' [' . $ex->getMessage() . ']';
    }
}

/* Escape text before printing it in HTML */
function e($text): string
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/* Show a follow-up date nicely, whether the sheet sent text or a timestamp */
function fmt_date($value): string
{
    $value = trim((string)$value);
    if ($value === '') {
        return '';
    }
    $time = strtotime($value);
    return $time ? date('M j, Y', $time) : $value;
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Clients – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, clients.css is only for this page -->
    <link rel="stylesheet" href="../includes/base.css">
    <link rel="stylesheet" href="clients.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="../Dashboard/dashboard.php">Dashboard</a>
    <a href="../Rfq/rfq-quotations.php">RFQ/Quotations</a>
    <a href="../Products/products.php">Products</a>
    <a href="../Supplier/suppliers.php">Suppliers</a>
    <a href="../Tender_bids/tenders-bids.php">Tenders/Bids</a>
    <a href="../Documents/documents.php">Documents</a>
    <a href="../Clients/clients.php" class="active">Clients</a>
    <a href="../Messages/messages.php">Messages</a>
    <a href="../EmployeeManage/employee-management.php">Employee Management</a>
  </div>

  <div class="main">

    <!-- Top bar -->
    <div class="topbar">
      <div><small>SALES WORKSPACE</small><h2>Clients</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Client directory</h1><p>Manage account ownership, contacts, and follow-up activity.</p></div>
  <button class="btn">+ Add client</button>
</div>

<?php if ($error): ?>
  <div class="lg-error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Total accounts</span><strong><?= count($rows) ?></strong><small>Across <?= $industry_count ?> industries</small></div>
  <div class="card stat"><span>Active clients</span><strong><?= $active_clients ?></strong><small>Accounts with active business</small></div>
  <div class="card stat"><span>Follow-ups due</span><strong>6</strong><small>Over the next 7 days</small></div>
</div>

<div class="layout">

  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Client accounts</h3><span>Search name or account ID... &nbsp; Industry ▾</span></div>

    <div class="tabs">
          <button class="on">All accounts</button>
          <button>Active</button>
          <button>Prospects</button>
    </div>

    <table>
      <tr><th>Account</th><th>Industry</th><th>Owner</th><th>Next follow-up</th><th>Status</th><th>Contact Person</th></tr>
      <?php if (count($rows) > 0): ?>
        <?php foreach ($rows as $row): ?>
          <?php $isActive = ((int)$row['status'] === 1); ?>
          <tr>
            <td><b><?= e($row['company_name']) ?></b><small><?= sprintf('CL-%04d', (int)$row['id']) ?></small></td>
            <td><?= e($row['industry']) ?></td>
            <td><span class="owner"><?= e($row['owner']) ?></span></td>
            <td><?= e(fmt_date($row['next_followup'])) ?></td>
            <td><span class="badge <?= $isActive ? 'green' : 'grey' ?>"><?= $isActive ? 'Active' : 'Inactive' ?></span></td>
            <td><?= e($row['primary_contact']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6">0 results</td></tr>
      <?php endif; ?>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 48</span><span>1 / 6</span></div>
  </div>

    <!-- Right-hand panel -->
    <div>
      <div class="card side">
        <small>Selected client</small>
        <h4>Sakura Systems</h4>
        <div class="sub">CL-0018 · Technology</div>
      <span class="badge green">Active</span>
      <dl>
        <div><dt>Account owner</dt><dd>Alex Morgan</dd></div>
        <div><dt>Primary contact</dt><dd>Emi Sato</dd></div>
        <div><dt>Next follow-up</dt><dd>Dec 4, 2026</dd></div>
        <div><dt>Open quote</dt><dd>$68,000</dd></div>
      </dl>
        <button class="btn light">View account</button>
      </div>
      <div class="note cool"><b>Latest activity</b>Revised quote RFQ-1042 sent via Telegram on Nov 30, 2026.</div>
    </div>

  </div>   <!-- end .layout -->
  </div>   <!-- end .page -->
  </div>   <!-- end .main -->

  </body>
</html>