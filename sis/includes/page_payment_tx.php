<?php
// Tuition & Fee Payment Transactions Page

// Search & filter
$search        = trim($_GET['q'] ?? '');
$filter_method = $_GET['method'] ?? '';

$where  = ['1=1'];
$params = [];
if ($search !== '') {
    $where[]  = "(s.first_name LIKE ? OR s.last_name LIKE ? OR p.reference_number LIKE ? OR p.remarks LIKE ?)";
    $like     = "%$search%";
    $params   = array_merge($params, [$like, $like, $like, $like]);
}
if ($filter_method !== '') {
    $where[]  = "p.payment_method = ?";
    $params[] = $filter_method;
}

$sql_where = implode(' AND ', $where);
$tx_payments = $db->fetchAll(
    "SELECT p.payment_id, p.amount, p.payment_date, p.payment_method, p.reference_number, p.remarks,
            s.student_id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
            CONCAT(u.first_name, ' ', u.last_name) AS staff_name
     FROM payments p
     JOIN students s ON p.student_id = s.student_id
     LEFT JOIN users u ON p.processed_by = u.user_id
     WHERE $sql_where
     ORDER BY p.payment_id DESC",
    $params
);

// Fetch dropdown lists
$students_list = $db->fetchAll("SELECT student_id, CONCAT(first_name, ' ', last_name) AS name FROM students ORDER BY name");
$methods_list  = ['Cash', 'GCash', 'Bank Transfer', 'Credit Card'];

// Flash messages
$flash = $_SESSION['tx_msg'] ?? null;
unset($_SESSION['tx_msg']);
?>

<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px">
  <div>
    <div class="page-title">Tuition & Fee Payments</div>
    <div class="page-desc">Process student payments, issue payment receipts, and manage accounts receivable.</div>
  </div>
  <button class="btn" onclick="openModal('paymentModal')">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
    Record Payment
  </button>
</div>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type']==='success'?'success':'error' ?>" style="margin-bottom:20px">
  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px">
    <?php if($flash['type']==='success'): ?><path stroke-linecap="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/><?php else: ?><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/><?php endif; ?>
  </svg>
  <?= htmlspecialchars($flash['text']) ?>
</div>
<?php endif; ?>

<!-- Search & Filter Bar -->
<div class="card" style="margin-bottom:20px;padding:16px 20px">
  <form method="GET" action="index.php" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <input type="hidden" name="page" value="payment_tx">
    <div style="flex:1;min-width:200px">
      <label>Search Student or Reference</label>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Student name, reference number, remarks…">
    </div>
    <div style="min-width:180px">
      <label>Payment Method</label>
      <select name="method">
        <option value="">All Methods</option>
        <?php foreach($methods_list as $m): ?>
        <option value="<?= htmlspecialchars($m) ?>" <?= $filter_method===$m?'selected':'' ?>><?= htmlspecialchars($m) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-sm">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        Filter
      </button>
      <a href="index.php?page=payment_tx" class="btn btn-ghost btn-sm">Clear</a>
    </div>
  </form>
</div>

<!-- Transaction Table -->
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div>
      <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Payment History</span>
      <span style="font-size:12px;color:var(--text2);margin-left:10px"><?= count($tx_payments) ?> transaction<?= count($tx_payments)!==1?'s':'' ?> found</span>
    </div>
  </div>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>Tx ID</th>
          <th>Reference No.</th>
          <th>Student Name</th>
          <th>Amount Paid</th>
          <th>Payment Date</th>
          <th>Method</th>
          <th>Remarks</th>
          <th>Processed By</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($tx_payments)): ?>
        <tr><td colspan="9" style="text-align:center;color:var(--text3);padding:32px">No payment transactions found.</td></tr>
        <?php endif; ?>
        <?php foreach($tx_payments as $tx): ?>
        <tr>
          <td style="color:var(--text3);font-family:monospace">#TXP-<?= str_pad($tx['payment_id'], 5, '0', STR_PAD_LEFT) ?></td>
          <td style="font-family:monospace;font-weight:500;color:var(--accent2)"><?= htmlspecialchars($tx['reference_number']) ?></td>
          <td>
            <div style="font-weight:500"><?= htmlspecialchars($tx['student_name']) ?></div>
            <div style="font-size:11px;color:var(--text3)">ID: <?= $tx['student_id'] ?></div>
          </td>
          <td style="font-weight:600;color:var(--success)">₱<?= number_format($tx['amount'], 2) ?></td>
          <td style="color:var(--text2)"><?= date('M j, Y', strtotime($tx['payment_date'])) ?></td>
          <td>
            <?php 
            $badges = ['Cash'=>'badge-gray', 'GCash'=>'badge-green', 'Bank Transfer'=>'badge-blue', 'Credit Card'=>'badge-purple'];
            $b_cls = $badges[$tx['payment_method']] ?? 'badge-blue';
            ?>
            <span class="badge <?= $b_cls ?>"><?= htmlspecialchars($tx['payment_method']) ?></span>
          </td>
          <td style="color:var(--text2);font-size:12px;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="<?= htmlspecialchars($tx['remarks']) ?>">
            <?= htmlspecialchars($tx['remarks'] ?: '-') ?>
          </td>
          <td style="color:var(--text3);font-size:12px"><?= htmlspecialchars($tx['staff_name'] ?: 'System') ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-ghost btn-sm" onclick='openEditModal(<?= json_encode($tx) ?>)'>
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
              </button>
              <?php if ($_SESSION['role'] === 'Administrator'): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="delete_payment">
                <input type="hidden" name="payment_id" value="<?= $tx['payment_id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete this payment record?')" title="Delete">
                  <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ── RECORD PAYMENT MODAL ────────────────────────────────────────────────── -->
<div class="modal-overlay" id="paymentModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Record Student Payment</div>
      <button class="modal-close" onclick="closeModal('paymentModal')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="add_payment">
        
        <div class="field">
          <label>Select Student</label>
          <select name="student_id" required>
            <option value="">-- Choose Student --</option>
            <?php foreach($students_list as $s): ?>
            <option value="<?= $s['student_id'] ?>"><?= htmlspecialchars($s['name']) ?> (ID: <?= $s['student_id'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>Amount (PHP)</label>
            <input type="number" step="0.01" name="amount" placeholder="5000.00" min="0.01" required>
          </div>
          <div class="field">
            <label>Payment Date</label>
            <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>Payment Method</label>
            <select name="payment_method" required>
              <?php foreach($methods_list as $m): ?>
              <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Reference Number</label>
            <input type="text" name="reference_number" value="TXN-<?= strtoupper(substr(uniqid(), 7, 8)) ?>" required>
          </div>
        </div>

        <div class="field">
          <label>Remarks / Description</label>
          <textarea name="remarks" rows="2" placeholder="e.g. Tuition fee full payment for 1st sem"></textarea>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
          <button type="button" class="btn btn-ghost" onclick="closeModal('paymentModal')">Cancel</button>
          <button type="submit" class="btn">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
            Record Payment
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── EDIT PAYMENT MODAL ───────────────────────────────────────────────────── -->
<div class="modal-overlay" id="editPaymentModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Payment Details</div>
      <button class="modal-close" onclick="closeModal('editPaymentModal')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="update_payment">
        <input type="hidden" name="payment_id" id="edit_payment_id">
        
        <div class="field">
          <label>Select Student</label>
          <select name="student_id" id="edit_student_id" required>
            <option value="">-- Choose Student --</option>
            <?php foreach($students_list as $s): ?>
            <option value="<?= $s['student_id'] ?>"><?= htmlspecialchars($s['name']) ?> (ID: <?= $s['student_id'] ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>Amount (PHP)</label>
            <input type="number" step="0.01" name="amount" id="edit_amount" min="0.01" required>
          </div>
          <div class="field">
            <label>Payment Date</label>
            <input type="date" name="payment_date" id="edit_payment_date" required>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>Payment Method</label>
            <select name="payment_method" id="edit_payment_method" required>
              <?php foreach($methods_list as $m): ?>
              <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Reference Number</label>
            <input type="text" name="reference_number" id="edit_reference_number" required>
          </div>
        </div>

        <div class="field">
          <label>Remarks / Description</label>
          <textarea name="remarks" id="edit_remarks" rows="2"></textarea>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px">
          <button type="button" class="btn btn-ghost" onclick="closeModal('editPaymentModal')">Cancel</button>
          <button type="submit" class="btn">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
            Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openModal(id) {
  document.getElementById(id).classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
  document.body.style.overflow = '';
}
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target === o) closeModal(o.id); });
});
function openEditModal(tx) {
  document.getElementById('edit_payment_id').value = tx.payment_id;
  document.getElementById('edit_student_id').value = tx.student_id;
  document.getElementById('edit_amount').value = tx.amount;
  document.getElementById('edit_payment_date').value = tx.payment_date;
  document.getElementById('edit_payment_method').value = tx.payment_method;
  document.getElementById('edit_reference_number').value = tx.reference_number;
  document.getElementById('edit_remarks').value = tx.remarks ?? '';
  openModal('editPaymentModal');
}
</script>
