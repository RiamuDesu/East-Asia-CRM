<?php
/* header.php – the top of every page (sidebar + top bar).
   Each page sets two variables before including this file:
     $page  = file name without .php (highlights the sidebar link, loads $page.css)
     $title = text shown in the top bar */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?> – Sales Workspace</title>
  <link rel="stylesheet" href="base.css">
  <link rel="stylesheet" href="<?= $page ?>.css">
</head>
<body>

  <!-- Sidebar: the link for the current page gets class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="dashboard.php"           class="<?= $page == 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="rfq-quotations.php"      class="<?= $page == 'rfq-quotations' ? 'active' : '' ?>">RFQ/Quotations</a>
    <a href="products.php"            class="<?= $page == 'products' ? 'active' : '' ?>">Products</a>
    <a href="suppliers.php"           class="<?= $page == 'suppliers' ? 'active' : '' ?>">Suppliers</a>
    <a href="tenders-bids.php"        class="<?= $page == 'tenders-bids' ? 'active' : '' ?>">Tenders/Bids</a>
    <a href="documents.php"           class="<?= $page == 'documents' ? 'active' : '' ?>">Documents</a>
    <a href="clients.php"             class="<?= $page == 'clients' ? 'active' : '' ?>">Clients</a>
    <a href="messages.php"            class="<?= $page == 'messages' ? 'active' : '' ?>">Messages</a>
    <a href="employee-management.php" class="<?= $page == 'employee-management' ? 'active' : '' ?>">Employee Management</a>
  </div>

  <div class="main">

    <!-- Top bar -->
    <div class="topbar">
      <div><small>SALES WORKSPACE</small><h2><?= $title ?></h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <div class="page">
