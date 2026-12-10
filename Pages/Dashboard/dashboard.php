<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Dashboard – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, dashboard.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="dashboard.css">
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
      <div><small>SALES WORKSPACE</small><h2>Dashboard</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Welcome back, Alex</h1><p>Here's what's happening across your sales pipeline.</p></div>
  <div><button class="btn light">Nov 1 – Nov 30, 2026</button> <button class="btn">+ New deal</button></div>
</div>

<!-- Four summary cards -->
<div class="stats four">
  <div class="card stat"><span>Pipeline value</span><strong>$284,500</strong><small class="up">+12.4%</small> <small>vs. previous month</small></div>
  <div class="card stat"><span>Open deals</span><strong>42</strong><small class="up">+6 deals</small> <small>vs. previous month</small></div>
  <div class="card stat"><span>New contacts</span><strong>128</strong><small class="up">+18.5%</small> <small>vs. previous month</small></div>
  <div class="card stat"><span>Win rate</span><strong>32%</strong><small class="up">+4 pts</small> <small>vs. previous month</small></div>
</div>

<div class="middle">

  <!-- Bar chart. Each bar's height is a percentage of $100k.
       The first bar of each pair is closed revenue, the second is the target. -->
  <div class="card">
    <div class="card-head"><h3>Sales performance</h3><small>Orange = closed revenue, Blue = target</small></div>
    <div class="chart">
      <div class="month"><div class="bars"><span style="height:42%"></span><span style="height:48%"></span></div>Jun</div>
      <div class="month"><div class="bars"><span style="height:48%"></span><span style="height:50%"></span></div>Jul</div>
      <div class="month"><div class="bars"><span style="height:57%"></span><span style="height:55%"></span></div>Aug</div>
      <div class="month"><div class="bars"><span style="height:54%"></span><span style="height:60%"></span></div>Sep</div>
      <div class="month"><div class="bars"><span style="height:69%"></span><span style="height:68%"></span></div>Oct</div>
      <div class="month current"><div class="bars"><span style="height:84%"></span><span style="height:75%"></span></div>Nov</div>
    </div>
  </div>

  <!-- Upcoming tasks -->
  <div class="card">
    <div class="card-head"><h3>Upcoming tasks</h3></div>
    <div class="task"><input type="checkbox"><div><b>Send renewal proposal</b><small>Pacific Retail Group</small></div><span class="badge orange">Today</span></div>
    <div class="task"><input type="checkbox"><div><b>Discovery call</b><small>Harbor Logistics</small></div><span class="badge orange">Today</span></div>
    <div class="task"><input type="checkbox"><div><b>Review contract terms</b><small>Sakura Systems</small></div><span class="badge blue">Tomorrow</span></div>
    <div class="task"><input type="checkbox"><div><b>Follow up on quote</b><small>Nexus Manufacturing</small></div><span class="badge grey">Dec 8</span></div>
  </div>
</div>

<!-- Recent opportunities -->
<div class="card">
  <div class="card-head"><h3>Recent opportunities</h3><button class="btn light">View all deals</button></div>
  <table>
    <tr><th>Opportunity</th><th>Company</th><th>Stage</th><th>Value</th><th>Close date</th></tr>
    <tr><td><b>Cloud migration</b></td><td>Sakura Systems</td><td><span class="badge purple">Negotiation</span></td><td>$68,000</td><td>Dec 18, 2026</td></tr>
    <tr><td><b>Enterprise renewal</b></td><td>Pacific Retail Group</td><td><span class="badge blue">Proposal sent</span></td><td>$54,000</td><td>Dec 22, 2026</td></tr>
    <tr><td><b>CRM integration</b></td><td>Harbor Logistics</td><td><span class="badge orange">Discovery</span></td><td>$32,500</td><td>Jan 12, 2027</td></tr>
    <tr><td><b>Service desk rollout</b></td><td>Nexus Manufacturing</td><td><span class="badge green">Closed won</span></td><td>$41,000</td><td>Nov 28, 2026</td></tr>
  </table>
</div>
    </div>
  </div>

  </body>
</html>
