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

  $sql="SELECT * FROM `suppliers`";
  $result= $conn->query($sql);

  $resultamt= $result->num_rows;

  
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Suppliers – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, suppliers.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="suppliers.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="..\Dashboard\dashboard.php">Dashboard</a>
    <a href="..\Rfq\rfq-quotations.php">RFQ/Quotations</a>
    <a href="..\Products\products.php">Products</a>
    <a href="..\Supplier\suppliers.php" class="active">Suppliers</a>
    <a href="..\Tender_bids\tenders-bids.php">Tenders/Bids</a>
    <a href="..\Documents\documents.php">Documents</a>
    <a href="..\Client\clients.php">Clients</a>
    <a href="..\Messages\messages.php">Messages</a>
    <a href="..\EmployeeManage\employee-management.php">Employee Management</a>
  </div>

  <div class="main">

    <!-- Top bar -->
    <div class="topbar">
      <div><small>SALES WORKSPACE</small><h2>Suppliers</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Supplier directory</h1><p>Track vendor approvals, lead times, and purchasing contacts.</p></div>
  <button class="btn">+ Add supplier</button>
</div>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Total suppliers</span><strong>32</strong><small>Across 6 markets</small></div>
  <div class="card stat"><span>Approved</span><strong>26</strong><small>Ready for purchasing</small></div>
  <div class="card stat"><span>Under review</span><strong>4</strong><small>Pending qualification</small></div>
</div>

<div class="layout">

  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Suppliers</h3><span>Search supplier or region... &nbsp; Region ▾</span></div>

    <div class="tabs">
          <button class="on">All suppliers</button>
          <button>Approved</button>
          <button>Under review</button>
    </div>

    <table>
      <tr><th>Supplier</th><th>Category</th><th>Market</th><th>Lead time</th><th>Status</th></tr>
        <?php
          if ($result->num_rows > 0) 
            {
            while ($row = $result->fetch_assoc()) : ?>
                <tr>
                  <td><b> <?= htmlspecialchars($row["company"]);?></b><small><?= $formatted_id = sprintf("SUP-%04d", $row["supplier_id"]);?></small></td>
                  <td><?= htmlspecialchars($row["category"]);?></td>
                  <td><?= htmlspecialchars($row["market"]);?></td>
                  <td><span class="badge <?php $color = ($row["Status"] == 0) ? "grey" : "green"; echo($color);?>"><?php $status_text = ($row["Status"] == 1) ? "Active" : "Inactive"; echo($status_text);?></span></td>
                  <td><?= htmlspecialchars(sprintf($row["lead_time"], "business days"));?></td>
                </tr>
              <?php 
            endwhile; 
            } 
          else 
          {
            echo "0 results";
          }
        ?>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 32</span><span>1 / 4</span></div>
  </div>

    <!-- Right-hand panel -->
    <div>
      <div class="card side">
        <small>Selected supplier</small>
        <h4>Orion Supply Co.</h4>
        <div class="sub">SUP-0012 · Singapore</div>
      <span class="badge green">Approved</span>
      <dl>
        <div><dt>Contact</dt><dd>Avery Koh</dd></div>
        <div><dt>Payment terms</dt><dd>Net 30</dd></div>
        <div><dt>Lead time</dt><dd>10 business days</dd></div>
        <div><dt>Last review</dt><dd>Nov 12, 2026</dd></div>
      </dl>
        <button class="btn light">View supplier</button>
      </div>
      <div class="note cool"><b>Product supplied</b>EdgeSwitch 24 PoE (NET-ES24-P) is currently below its reorder point.</div>
    </div>

</div>
    </div>
  </div>

  </body>
</html>
