<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Documents – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, documents.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="documents.css">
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
      <div><small>SALES WORKSPACE</small><h2>Documents</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Document library</h1><p>Find the latest quotes, contracts, specifications, and bid files.</p></div>
  <button class="btn">Upload document</button>
</div>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Total files</span><strong>84</strong><small>In the workspace library</small></div>
  <div class="card stat"><span>Added in November</span><strong>12</strong><small>Includes 4 quotations</small></div>
  <div class="card stat"><span>Under review</span><strong>4</strong><small>Awaiting approval</small></div>
</div>

<div class="layout full">

  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Workspace files</h3><span>Search file name... &nbsp; File type ▾</span></div>

    <div class="tabs">
          <button class="on">All files</button>
          <button>Quotations</button>
          <button>Contracts</button>
          <button>Specifications</button>
          <button>Bid files</button>
    </div>

    <table>
      <tr><th>File name</th><th>Category</th><th>Linked record</th><th>Version</th><th>Updated</th><th>Status</th><th></th></tr>
        <tr>
          <td><span class="icon">PDF</span><span class="file"><b>RFQ-1042_revised.pdf</b><small>PDF · 248 KB</small></span></td>
          <td>Quotation</td>
          <td>RFQ-1042 · Sakura Systems</td>
          <td>v2</td>
          <td>Nov 30, 2026</td>
          <td><span class="badge green">Current</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">PDF</span><span class="file"><b>Enterprise renewal agreement.pdf</b><small>PDF · 1.2 MB</small></span></td>
          <td>Contract</td>
          <td>Pacific Retail Group</td>
          <td>v3</td>
          <td>Nov 28, 2026</td>
          <td><span class="badge orange">Under review</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">PDF</span><span class="file"><b>EdgeSwitch 24 datasheet.pdf</b><small>PDF · 892 KB</small></span></td>
          <td>Specification</td>
          <td>NET-ES24-P</td>
          <td>v1</td>
          <td>Nov 27, 2026</td>
          <td><span class="badge green">Current</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">XLSX</span><span class="file"><b>Campus network pricing.xlsx</b><small>XLSX · 164 KB</small></span></td>
          <td>Bid file</td>
          <td>TND-0261</td>
          <td>v2</td>
          <td>Nov 26, 2026</td>
          <td><span class="badge grey">Draft</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">PDF</span><span class="file"><b>Service desk statement of work.pdf</b><small>PDF · 640 KB</small></span></td>
          <td>Contract</td>
          <td>Nexus Manufacturing</td>
          <td>v4</td>
          <td>Nov 26, 2026</td>
          <td><span class="badge green">Signed</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">DOCX</span><span class="file"><b>Supplier qualification checklist.docx</b><small>DOCX · 94 KB</small></span></td>
          <td>Supplier file</td>
          <td>SUP-0031 · Keystone Components</td>
          <td>v1</td>
          <td>Nov 25, 2026</td>
          <td><span class="badge orange">Under review</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">PDF</span><span class="file"><b>CRM integration scope.pdf</b><small>PDF · 468 KB</small></span></td>
          <td>Specification</td>
          <td>RFQ-1038 · Harbor Logistics</td>
          <td>v2</td>
          <td>Nov 24, 2026</td>
          <td><span class="badge green">Current</span></td>
          <td class="download">⬇</td>
        </tr>
        <tr>
          <td><span class="icon">PDF</span><span class="file"><b>Public Wi-Fi response.pdf</b><small>PDF · 2.6 MB</small></span></td>
          <td>Bid file</td>
          <td>TND-0253</td>
          <td>v3</td>
          <td>Nov 23, 2026</td>
          <td><span class="badge blue">Submitted</span></td>
          <td class="download">⬇</td>
        </tr>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 84</span><span>1 / 11</span></div>
  </div>

</div>
    </div>
  </div>

  </body>
</html>
