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

  $sql="SELECT * FROM `products`";
  $result= $conn->query($sql);

  $active_sku = 0;
  $low_sku = 0;
  $no_sku = 0;
  ob_start();
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Products – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, products.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="products.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="..\Dashboard\dashboard.php">Dashboard</a>
    <a href="..\Rfq\rfq-quotations.php">RFQ/Quotations</a>
    <a href="..\Products\products.php" class="active">Products</a>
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

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Active SKUs</span><strong>{{TOTAL ACTIVE}}</strong><small>Across 8 product categories</small></div>
  <div class="card stat"><span>Low stock</span><strong>{{TOTAL LOW}}</strong><small>Below reorder point</small></div>
  <div class="card stat"><span>Out of stock</span><strong>{{TOTAL NONE}}</strong><small>Awaiting replenishment</small></div>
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
      <?php
        if ($result->num_rows > 0) 
        {
          while ($row = $result->fetch_assoc()) : 
      ?>
              <tr>
                <td><b><?= htmlspecialchars($row["product_name"]);?></b><small><?= $formatted_id = htmlspecialchars($row["sku_num"]);?></small></td>
                <td><?= htmlspecialchars($row["category"]);?></td>
                <td><?= $stock_amt = sprintf("Amount in stock: %d", $row["stock"]);?></span></td>
                <td><?= $price = sprintf("$%.2f",$row["list_price"]);?></td>
                <td><span class="badge <?php $color = ""; if($row["availability"] == 0){echo("grey");} elseif($row["availability"] == 2){echo("orange");} else{echo("green");};?>"><?php $status_item = ""; if($row["availability"] == 0){echo("Out of Stock"); $no_sku++;} elseif($row["availability"] == 2){echo("Low Stock"); $active_sku++; $low_sku++;} else{echo("In Stock");$active_sku++;};?></span></td>
              </tr>
      <?php 
          endwhile; 
        } 
        else 
        {
          echo "0 results";
        }
        $pageContent = ob_get_clean();
        echo str_replace('{{TOTAL ACTIVE}}', $active_sku, $pageContent);
        $pageContent = ob_get_clean();
        echo str_replace('{{TOTAL LOW}}', $low_sku, $pageContent);
        $pageContent = ob_get_clean();
        echo str_replace('{{TOTAL NONE}}', $no_sku ?? 0, $pageContent);
        

        
      ?>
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
