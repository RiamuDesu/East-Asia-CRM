<?php
/* ==========================================================
   manage-clients.php – add, edit and delete client records
   Works on the `clients` tab of the Google Sheet (via sheets.php).
   Everything uses POST: no ?edit= or ?delete= links.
   ========================================================== */
session_start();
require '../includes/sheets.php';   // same helper and script URL as the other pages

const DEBUG = true;

/* Helpers */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/* Status is stored as a number in the sheet, shown as a word on this page */
$statusToNum = ['Active' => 1, 'Prospect' => 2, 'Inactive' => 0];
$numToStatus = [1 => 'Active', 2 => 'Prospect', 0 => 'Inactive'];
$statuses    = array_keys($statusToNum);
$badgeColour = ['Active' => 'green', 'Prospect' => 'purple', 'Inactive' => 'grey'];

/* Turn whatever the sheet sends for a date into YYYY-MM-DD */
function ymd($value): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }
    $t = strtotime($value);
    return $t ? date('Y-m-d', $t) : $value;
}

$error   = '';
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$confirm = null;      // set when the user clicked "Delete" and must confirm
$form    = ['id' => '', 'name' => '', 'industry' => '', 'owner' => '',
            'contact' => '', 'next_followup' => '', 'status' => 'Active'];
$clients = [];

try {
    /* Load every client first (also used to find the one being edited/deleted) */
    $clients = sheets('select', 'clients');
    if (!is_array($clients)) {
        throw new Exception('Bad reply from Google Sheets.');
    }

    /* Find one client by id */
    $find = function ($id) use ($clients) {
        foreach ($clients as $c) {
            if ((int) $c['id'] === (int) $id) {
                return $c;
            }
        }
        return null;
    };

    /* ---------- A form was submitted (POST) ---------- */
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'save';

        /* EDIT button: load that client into the form */
        if ($action === 'edit') {
            $row = $find($_POST['id'] ?? 0);
            if ($row) {
                $form = [
                    'id'            => $row['id'],
                    'name'          => $row['company_name'],
                    'industry'      => $row['industry'],
                    'owner'         => $row['owner'],
                    'contact'       => $row['primary_contact'],
                    'next_followup' => ymd($row['next_followup']),
                    'status'        => $numToStatus[(int) $row['status']] ?? 'Active',
                ];
            }

        /* DELETE button: ask "are you sure?" first */
        } elseif ($action === 'confirm_delete') {
            $row = $find($_POST['id'] ?? 0);
            if ($row) {
                $confirm = ['id' => $row['id'], 'name' => $row['Company_Name']];
            }

        /* "Yes, delete" was pressed */
        } elseif ($action === 'delete') {
            $res = sheets('delete', 'clients', [], ['id' => (int) $_POST['id']]);
            if (empty($res['ok'])) {
                throw new Exception('Delete failed: ' . json_encode($res));
            }
            $_SESSION['flash'] = 'Client deleted.';
            header('Location: manage-clients.php');
            exit;

        /* ADD or EDIT: read the form fields */
        } else {
            $form = [
                'id'            => (int) ($_POST['id'] ?? 0) ?: '',
                'name'          => trim($_POST['name'] ?? ''),
                'industry'      => trim($_POST['industry'] ?? ''),
                'owner'         => trim($_POST['owner'] ?? ''),
                'contact'       => trim($_POST['contact'] ?? ''),
                'next_followup' => trim($_POST['next_followup'] ?? ''),
                'status'        => $_POST['status'] ?? 'Active',
            ];

            if ($form['name'] === '') {
                $error = 'Please enter the account name.';
            } elseif (!in_array($form['status'], $statuses, true)) {
                $error = 'Please choose a valid status.';
            } else {
                $data = [
                    'company_name'    => $form['name'],
                    'industry'        => $form['industry'],
                    'owner'           => $form['owner'],
                    'primary_contact' => $form['contact'],
                    'next_followup'   => $form['next_followup'],
                    'status'          => $statusToNum[$form['status']],
                ];

                if ($form['id'] === '') {
                    /* ADD a new client (the script creates the id) */
                    $res = sheets('insert', 'clients', $data);
                    $_SESSION['flash'] = 'Client added.';
                } else {
                    /* UPDATE an existing client */
                    $res = sheets('update', 'clients', $data, ['id' => $form['id']]);
                    $_SESSION['flash'] = 'Client updated.';
                }

                if (empty($res['ok'])) {
                    throw new Exception('Save failed: ' . json_encode($res));
                }
                header('Location: manage-clients.php');
                exit;
            }
        }
    }

    /* Sort the table by account name, like ORDER BY name */
    usort($clients, fn($a, $b) => strcasecmp((string) $a['company_name'], (string) $b['company_name']));

} catch (Exception $ex) {
    $error = 'Something went wrong with the Google Sheet.';
    if (DEBUG) {
        $error .= ' [' . $ex->getMessage() . ']';
    }
}

$editing = $form['id'] !== '';
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Manage clients – Sales Workspace</title>

    <!-- CSS files: base.css is shared by every page, manage-clients.css is only for this page -->
    <link rel="stylesheet" href="../includes/base.css">
    <link rel="stylesheet" href="manage-clients.css">
  </head>

  <body>

  <!-- Sidebar: the link for this page has class="active" -->
  <div class="sidebar">
    <div class="logo"><small>COMPANY LOGO</small><b>East Asia Technologies</b></div>
    <a href="../Dashboard/dashboard.php">Dashboard</a>
    <a href="../Rfq/rfq-quotations.php">RFQ/Quotations</a>
    <a href="../Products/products.php">Products</a>
    <a href="../Supplier/suppliers.php">Suppliers</a>
    <a href="../Tender_bids/tenders-bids.php">Tenders/Bids</a>
    <a href="../Documents/documents.php">Documents</a>
    <a href="../Clients/clients.php" class="active">Clients</a>
    <a href="../Messages/messages.php">Messages</a>
    <a href="../EmployeeManage/employee-management.php">Employee Management</a>
  </div>

  <div class="main">

    <!-- Top bar -->
    <div class="topbar">
      <div><small>SALES WORKSPACE</small><h2>Manage clients</h2></div>
      <div class="search">Search contacts, deals, companies...</div>
      <div class="user"><b>Alex Morgan</b><span>Sales Manager</span></div>
    </div>

    <!-- Page content -->
    <div class="page">

      <!-- Page heading -->
      <div class="page-head">
        <div><h1>Manage clients</h1><p>Add new client records, or edit and delete existing ones.</p></div>
        <a class="btn light" href="clients.php">← Back to client directory</a>
      </div>

      <!-- Messages -->
      <?php if ($message): ?><div class="alert ok"><?= e($message) ?></div><?php endif; ?>
      <?php if ($error): ?><div class="alert bad"><?= e($error) ?></div><?php endif; ?>

      <!-- Delete confirmation (only shown after clicking "Delete") -->
      <?php if ($confirm): ?>
        <div class="alert warn">
          <form method="post" action="manage-clients.php">
            <b>Delete "<?= e($confirm['name']) ?>"?</b> This cannot be undone.
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= e($confirm['id']) ?>">
            <button class="btn danger" type="submit">Yes, delete</button>
            <a class="btn light" href="manage-clients.php">Cancel</a>
          </form>
        </div>
      <?php endif; ?>

      <!-- Add / edit form -->
      <div class="card">
        <div class="card-head"><h3><?= $editing ? 'Edit client' : 'Add a new client' ?></h3></div>

        <form class="client-form" method="post" action="manage-clients.php">
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= e($form['id']) ?>">   <!-- empty = new client -->

          <div class="field">
            <label for="name">Account name *</label>
            <input id="name" name="name" value="<?= e($form['name']) ?>" required>
          </div>
          <div class="field">
            <label for="industry">Industry</label>
            <input id="industry" name="industry" value="<?= e($form['industry']) ?>">
          </div>
          <div class="field">
            <label for="owner">Owner</label>
            <input id="owner" name="owner" value="<?= e($form['owner']) ?>">
          </div>
          <div class="field">
            <label for="contact">Primary contact</label>
            <input id="contact" name="contact" value="<?= e($form['contact']) ?>">
          </div>
          <div class="field">
            <label for="next_followup">Next follow-up</label>
            <input id="next_followup" name="next_followup" type="date" value="<?= e($form['next_followup']) ?>">
          </div>
          <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
              <?php foreach ($statuses as $s): ?>
                <option <?= $form['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-buttons">
            <button class="btn" type="submit"><?= $editing ? 'Save changes' : 'Add client' ?></button>
            <?php if ($editing): ?><a class="btn light" href="manage-clients.php">Cancel</a><?php endif; ?>
          </div>
        </form>
      </div>

      <!-- Client table -->
      <div class="card list">
        <div class="card-head"><h3>All clients (<?= count($clients) ?>)</h3></div>
        <table>
          <tr><th>Account</th><th>Industry</th><th>Owner</th><th>Primary contact</th><th>Next follow-up</th><th>Status</th><th>Actions</th></tr>

          <?php foreach ($clients as $c): ?>
            <?php $st = $numToStatus[(int) $c['status']] ?? 'Inactive'; ?>
            <tr>
              <td><b><?= e($c['company_name']) ?></b><small>ID <?= e($c['id']) ?></small></td>
              <td><?= e($c['industry']) ?></td>
              <td><?= e($c['owner']) ?></td>
              <td><?= e($c['primary_contact']) ?></td>
              <td><?= e(ymd($c['next_followup']) ?: '—') ?></td>
              <td><span class="badge <?= e($badgeColour[$st] ?? 'grey') ?>"><?= e($st) ?></span></td>
              <td class="actions">
                <form method="post" action="manage-clients.php" style="display:inline">
                  <input type="hidden" name="id" value="<?= e($c['id']) ?>">
                  <button class="link" name="action" value="edit" type="submit">Edit</button>
                  <button class="link del" name="action" value="confirm_delete" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>

          <?php if (!$clients): ?>
            <tr><td colspan="7">No clients yet. Add the first one above.</td></tr>
          <?php endif; ?>
        </table>
      </div>

    </div>
  </div>

  </body>
</html>