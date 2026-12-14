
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

  $client_id = 0;
  $company_name = "";
  $industry = "";
  $owner = "";
  $status = "";
  $primary_contact = "";
  $next_followup = "";

  $active_clients = 0;
    ob_start();
?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Clients – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, clients.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="clients.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="..\Dashboard\dashboard.php">Dashboard</a>
    <a href="..\Rfq\rfq-quotations.php">RFQ/Quotations</a>
    <a href="..\Products\products.php">Products</a>
    <a href="..\Supplier\suppliers.php">Suppliers</a>
    <a href="..\Tender_bids\tenders-bids.php">Tenders/Bids</a>
    <a href="..\Documents\documents.php">Documents</a>
    <a href="..\Clients\clients.php" class="active">Clients</a>
    <a href="..\Messages\messages.php">Messages</a>
    <a href="..\EmployeeManage\employee-management.php">Employee Management</a>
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

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Total accounts</span><strong><?php echo($result->num_rows)?></strong><small>Across 8 industries</small></div>
  <div class="card stat"><span>Active clients</span><strong>{{TOTAL ACTIVE}}</strong><small>Accounts with active business</small></div>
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
      <?php
        if ($result->num_rows > 0) 
          {
          while ($row = $result->fetch_assoc()) : ?>
              <tr>
                <td><b> <?= htmlspecialchars($row["Company_Name"]);?></b><small><?= $formatted_id = sprintf("CL-%04d", $row["client_id"]);?></small></td>
                <td><?= htmlspecialchars($row["Industry"]);?></td>
                <td><span class="owner"><?= htmlspecialchars($row["Owner"]);?></span></td>
                <td><?= htmlspecialchars($row["Next_followup"]);?></td>
                <td><span class="badge <?php $color = ($row["Status"] == 0) ? "grey" : "green"; echo($color);?>"><?php $status_text = ($row["Status"] == 1) ? "Active" : "Inactive"; echo($status_text); $active_clients++;?></span></td>
                <td><?= htmlspecialchars($row["Primary_contact"]);?></td>
              </tr>
            <?php 
          endwhile; 
          } 
        else 
        {
          echo "0 results";
        }
        $pageContent = ob_get_clean();
        echo str_replace('{{TOTAL ACTIVE}}', $active_clients, $pageContent);
        ?>
          
        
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

  </body>
</html>