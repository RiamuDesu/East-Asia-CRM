<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>RFQ/Quotations – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, rfq-quotations.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="rfq-quotations.css">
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
      <div><small>SALES WORKSPACE</small><h2>RFQ/Quotations</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>RFQ & quotation register</h1><p>Review incoming requests, track proposals, and follow up on open quotes.</p></div>
  <button class="btn">+ New quotation</button>
</div>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Open RFQs</span><strong>24</strong><small>Across 18 client accounts</small></div>
  <div class="card stat"><span>Awaiting reply</span><strong>8</strong><small>Quotes sent to clients</small></div>
  <div class="card stat"><span>Quoted value</span><strong>$186,400</strong><small>Open quotations in USD</small></div>
</div>

<div class="layout full">

  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Quotations</h3><span>Search RFQ, quote or client... &nbsp; Status ▾</span></div>

    <div class="tabs">
          <button class="on">All records</button>
          <button>Requests</button>
          <button>Quotations</button>
    </div>

    <table>
      <tr><th>RFQ / quotation</th><th>Client</th><th>Owner</th><th>Amount</th><th>Due date</th><th>Status</th></tr>
        <tr>
          <td><b>Network edge refresh</b><small>RFQ-1046</small></td>
          <td>Harbor Logistics</td>
          <td>Jamie Lin</td>
          <td class="amount">—</td>
          <td>Dec 3, 2026</td>
          <td><span class="badge purple">Evaluating</span></td>
        </tr>
        <tr>
          <td><b>Cloud migration</b><small>RFQ-1042</small></td>
          <td>Sakura Systems</td>
          <td>Alex Morgan</td>
          <td class="amount">$68,000</td>
          <td>Dec 4, 2026</td>
          <td><span class="badge blue">Sent</span></td>
        </tr>
        <tr>
          <td><b>Enterprise renewal</b><small>QT-0827</small></td>
          <td>Pacific Retail Group</td>
          <td>Alex Morgan</td>
          <td class="amount">$54,000</td>
          <td>Dec 7, 2026</td>
          <td><span class="badge blue">Sent</span></td>
        </tr>
        <tr>
          <td><b>CRM integration</b><small>RFQ-1038</small></td>
          <td>Harbor Logistics</td>
          <td>Jamie Lin</td>
          <td class="amount">$32,500</td>
          <td>Dec 8, 2026</td>
          <td><span class="badge grey">Draft</span></td>
        </tr>
        <tr>
          <td><b>Secure branch rollout</b><small>QT-0824</small></td>
          <td>Vertex Networks</td>
          <td>Rina Shah</td>
          <td class="amount">$18,400</td>
          <td>Dec 9, 2026</td>
          <td><span class="badge blue">Sent</span></td>
        </tr>
        <tr>
          <td><b>Access control upgrade</b><small>RFQ-1033</small></td>
          <td>Orion Supply Co.</td>
          <td>Daniel Wu</td>
          <td class="amount">—</td>
          <td>Dec 10, 2026</td>
          <td><span class="badge blue">New</span></td>
        </tr>
        <tr>
          <td><b>Managed endpoint support</b><small>QT-0815</small></td>
          <td>Keystone Services</td>
          <td>Rina Shah</td>
          <td class="amount">$13,500</td>
          <td>Dec 11, 2026</td>
          <td><span class="badge blue">Sent</span></td>
        </tr>
        <tr>
          <td><b>Service desk rollout</b><small>QT-0811</small></td>
          <td>Nexus Manufacturing</td>
          <td>Alex Morgan</td>
          <td class="amount">$41,000</td>
          <td>Nov 26, 2026</td>
          <td><span class="badge green">Accepted</span></td>
        </tr>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 36</span><span>1 / 5</span></div>
  </div>

</div>
    </div>
  </div>

  </body>
</html>
