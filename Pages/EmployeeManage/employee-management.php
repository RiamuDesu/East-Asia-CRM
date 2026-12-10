<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Employee Management – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, employee-management.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="employee-management.css">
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
      <div><small>SALES WORKSPACE</small><h2>Employee Management</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<!-- Page heading -->
<div class="page-head">
  <div><h1>Employee directory</h1><p>Manage team members, departments, and workspace access.</p></div>
  <button class="btn">+ Invite employee</button>
</div>

<!-- Summary cards -->
<div class="stats">
  <div class="card stat"><span>Team members</span><strong>24</strong><small>Across 5 departments</small></div>
  <div class="card stat"><span>Active members</span><strong>22</strong><small>With workspace access</small></div>
  <div class="card stat"><span>Invitations pending</span><strong>2</strong><small>Awaiting acceptance</small></div>
</div>

<div class="layout full">

  <!-- Table -->
  <div class="card">
    <div class="card-head"><h3>Team members</h3><span>Search name or email... &nbsp; Department ▾</span></div>

    <div class="tabs">
          <button class="on">All employees</button>
          <button>Active members</button>
          <button>Invitations</button>
    </div>

    <table>
      <tr><th>Employee</th><th>Department</th><th>Job title</th><th>Workspace role</th><th>Last active</th><th>Access</th></tr>
        <tr>
          <td><span class="avatar">AM</span><span class="person"><b>Alex Morgan</b><small>alex.morgan@eastasia.example</small></span></td>
          <td>Sales</td>
          <td>Sales Manager</td>
          <td class="admin">Admin</td>
          <td>Nov 30, 2026</td>
          <td><span class="badge green">Active</span></td>
        </tr>
        <tr>
          <td><span class="avatar">JL</span><span class="person"><b>Jamie Lin</b><small>jamie.lin@eastasia.example</small></span></td>
          <td>Sales</td>
          <td>Account Executive</td>
          <td>Member</td>
          <td>Nov 30, 2026</td>
          <td><span class="badge green">Active</span></td>
        </tr>
        <tr>
          <td><span class="avatar">RS</span><span class="person"><b>Rina Shah</b><small>rina.shah@eastasia.example</small></span></td>
          <td>Sales</td>
          <td>Account Executive</td>
          <td>Member</td>
          <td>Nov 30, 2026</td>
          <td><span class="badge green">Active</span></td>
        </tr>
        <tr>
          <td><span class="avatar">DW</span><span class="person"><b>Daniel Wu</b><small>daniel.wu@eastasia.example</small></span></td>
          <td>Procurement</td>
          <td>Supplier Manager</td>
          <td>Member</td>
          <td>Nov 29, 2026</td>
          <td><span class="badge green">Active</span></td>
        </tr>
        <tr>
          <td><span class="avatar">MC</span><span class="person"><b>Maya Chen</b><small>maya.chen@eastasia.example</small></span></td>
          <td>Operations</td>
          <td>Operations Lead</td>
          <td class="admin">Admin</td>
          <td>Nov 29, 2026</td>
          <td><span class="badge green">Active</span></td>
        </tr>
        <tr>
          <td><span class="avatar">OT</span><span class="person"><b>Owen Tan</b><small>owen.tan@eastasia.example</small></span></td>
          <td>Finance</td>
          <td>Finance Analyst</td>
          <td>Viewer</td>
          <td>Nov 27, 2026</td>
          <td><span class="badge green">Active</span></td>
        </tr>
        <tr>
          <td><span class="avatar">NL</span><span class="person"><b>Nadia Lee</b><small>nadia.lee@eastasia.example</small></span></td>
          <td>Engineering</td>
          <td>Solutions Engineer</td>
          <td>Member</td>
          <td>—</td>
          <td><span class="badge orange">Invited</span></td>
        </tr>
        <tr>
          <td><span class="avatar">PR</span><span class="person"><b>Priya Raman</b><small>priya.raman@eastasia.example</small></span></td>
          <td>Procurement</td>
          <td>Procurement Coordinator</td>
          <td>Member</td>
          <td>—</td>
          <td><span class="badge orange">Invited</span></td>
        </tr>
    </table>

    <div class="table-foot"><span>Showing 1–8 of 24</span><span>1 / 3</span></div>
  </div>

</div>
    </div>
  </div>

  </body>
</html>
