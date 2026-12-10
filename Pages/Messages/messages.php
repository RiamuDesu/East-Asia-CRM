<?php
// messages.php – Telegram inbox page
// Step 1: if the Send button was pressed, save the message in the session
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && trim($_POST['message']) != '') {
    $_SESSION['sent'][] = trim($_POST['message']);   // add to the list of sent messages
    header('Location: messages.php');                // reload so a refresh doesn't send it twice
    exit;
}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Messages – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, messages.css is only for this page -->
    <link rel="stylesheet" href="..\includes\base.css">
    <link rel="stylesheet" href="messages.css">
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
      <div><small>SALES WORKSPACE</small><h2>Messages</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

<div class="page-head">
  <div><h1>Inbox</h1><p>Manage Telegram conversations with clients and suppliers.</p></div>
  <span class="badge blue">Telegram channel</span>
</div>

<div class="card inbox">

  <!-- Left: list of conversations -->
  <div class="convos">
    <h3>Conversations</h3>
    <div class="convo active"><div><b>Sakura Systems</b><small>You: Here's the revised quote...</small></div><small>10:45 AM</small></div>
    <div class="convo"><div><b>Pacific Retail Group</b><small>Thanks, I'll share this with our team.</small></div><small>9:28 AM</small></div>
    <div class="convo"><div><b>Harbor Logistics</b><small>Delivery is confirmed for Friday.</small></div><small>Yesterday</small></div>
    <div class="convo"><div><b>Nexus Manufacturing</b><small>We've received the updated specs.</small></div><small>Yesterday</small></div>
    <div class="convo"><div><b>Orion Supply Co.</b><small>I'll check stock and get back to you.</small></div><small>Nov 27</small></div>
  </div>

  <!-- Right: the open conversation -->
  <div class="chat">
    <div class="chat-head"><b>Sakura Systems</b><small>Client · Quotation follow-up</small></div>

    <div class="thread">
      <div class="bubble"><small>Sakura Systems 10:18 AM</small>Hi Alex, can you confirm the lead time for RFQ-1042?</div>
      <div class="bubble me"><small>You 10:24 AM</small>Yes, we can ship 10 business days after we receive the purchase order.</div>
      <div class="bubble"><small>Sakura Systems 10:42 AM</small>Could you send the revised quote with delivery included?</div>
      <div class="bubble me"><small>You 10:45 AM</small>Here's the revised quote, including delivery.<br><b>📄 RFQ-1042_revised.pdf</b></div>

      <!-- Messages sent during this visit -->
      <?php foreach ($_SESSION['sent'] ?? [] as $text): ?>
        <div class="bubble me"><small>You</small><?= htmlspecialchars($text) ?></div>
      <?php endforeach; ?>
    </div>

    <!-- Message box: a normal form that sends the text back to this page -->
    <form class="composer" method="post">
      <input name="message" placeholder="Write a message...">
      <button class="btn">Send</button>
    </form>
  </div>
</div>
    </div>
  </div>

  </body>
</html>
