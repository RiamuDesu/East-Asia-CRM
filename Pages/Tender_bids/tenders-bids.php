<?php
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "prototype_thesis";

  $conn = new mysqli($servername, $username, $password, $dbname);

  if ($conn->connect_error) 
    {
    die("Connection failed: " . $conn->connect_error);
    }

  $sql="SELECT * FROM `clients`";
  $result= $conn->query($sql);

  $resultamt= $result->num_rows;
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Tenders/Bids – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, tenders-bids.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="tenders-bids.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="..\Dashboard\dashboard.php" class="active">Dashboard</a>
    <a href="..\Rfq\rfq-quotations.php">RFQ/Quotations</a>
    <a href="..\Products\products.php">Products</a>
    <a href="..\Supplier\suppliers.php">Suppliers</a>
    <a href="..\Tender_bids\tenders-bids.php">Tenders/Bids</a>
    <a href="..\Documents\documents.php">Documents</a>
    <a href="..\Client\clients.php">Clients</a>
    <a href="..\Messages\messages.php">Messages</a>
    <a href="..\EmployeeManage\employee-management.php">Employee Management</a>
  </div>

  <div class="main">

    <!-- Top bar -->
    <div class="topbar">
      <div><small>SALES WORKSPACE</small><h2>Tenders/Bids</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Tender pipeline</h1><p>Track bid deadlines, submission progress, and award decisions.</p></div>
  <button class="btn">+ Add tender</button>
</div>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Open tenders</span><strong>14</strong><small>Across 4 bid stages</small></div>
  <div class="card stat"><span>Due in 7 days</span><strong>3</strong><small>Next deadline: Dec 2</small></div>
  <div class="card stat"><span>Submitted value</span><strong>$418,000</strong><small>Bids awaiting a decision</small></div>
</div>

<div class="layout">

  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Bid register</h3><span>Search tender or buyer... &nbsp; Stage ▾</span></div>

    <div class="tabs">
          <button class="on">All tenders</button>
          <button>Open</button>
          <button>Submitted</button>
          <button>Closed</button>
    </div>

    <table>
      <tr><th>Tender / reference</th><th>Buyer</th><th>Deadline</th><th>Bid value</th><th>Stage</th></tr>
        <tr>
          <td><b>Campus network upgrade</b><small>TND-0261</small></td>
          <td>Northport University</td>
          <td class="soon">Dec 2, 2026</td>
          <td>$128,000</td>
          <td><span class="badge purple">In progress</span></td>
        </tr>
        <tr>
          <td><b>Managed security services</b><small>TND-0258</small></td>
          <td>Sakura Systems</td>
          <td class="soon">Dec 4, 2026</td>
          <td>$96,000</td>
          <td><span class="badge purple">Evaluating</span></td>
        </tr>
        <tr>
          <td><b>Regional branch connectivity</b><small>TND-0256</small></td>
          <td>Pacific Retail Group</td>
          <td class="soon">Dec 7, 2026</td>
          <td>$85,000</td>
          <td><span class="badge purple">In progress</span></td>
        </tr>
        <tr>
          <td><b>Public Wi-Fi expansion</b><small>TND-0253</small></td>
          <td>Central District Council</td>
          <td>Dec 11, 2026</td>
          <td>$142,000</td>
          <td><span class="badge blue">Submitted</span></td>
        </tr>
        <tr>
          <td><b>Warehouse automation</b><small>TND-0248</small></td>
          <td>Harbor Logistics</td>
          <td>Dec 14, 2026</td>
          <td>$98,000</td>
          <td><span class="badge purple">Evaluating</span></td>
        </tr>
        <tr>
          <td><b>Secure endpoint rollout</b><small>TND-0243</small></td>
          <td>Orion Supply Co.</td>
          <td>Dec 16, 2026</td>
          <td>$76,000</td>
          <td><span class="badge blue">Submitted</span></td>
        </tr>
        <tr>
          <td><b>Network operations support</b><small>TND-0238</small></td>
          <td>Keystone Services</td>
          <td>Dec 18, 2026</td>
          <td>$115,000</td>
          <td><span class="badge blue">Submitted</span></td>
        </tr>
        <tr>
          <td><b>Factory edge deployment</b><small>TND-0231</small></td>
          <td>Nexus Manufacturing</td>
          <td>Dec 21, 2026</td>
          <td>$85,000</td>
          <td><span class="badge blue">Submitted</span></td>
        </tr>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 18</span><span>1 / 3</span></div>
  </div>

    <!-- Right-hand panel -->
    <div>
      <div class="card side">
        <small>Upcoming deadlines</small>
        <h4>Next 7 days</h4>
        <div class="sub">3 tenders due</div>
      <ul class="calendar">
        <li><small>Dec 2</small><b>Campus network upgrade</b></li>
        <li><small>Dec 4</small><b>Managed security services</b></li>
        <li><small>Dec 7</small><b>Regional branch connectivity</b></li>
      </ul>
        <button class="btn light">View tender</button>
      </div>
      <div class="note warm"><b>Next submission</b>Complete the technical response and confirm pricing for TND-0261 before Dec 2.</div>
    </div>

</div>
    </div>
  </div>

  </body>
</html>
