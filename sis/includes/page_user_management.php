<?php
// Only administrators may access this page
if ($_SESSION['role'] !== 'Administrator') {
    echo '<div class="alert alert-error"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Access denied. Administrator role required.</div>';
    return;
}

// Search & filter
$search   = trim($_GET['q'] ?? '');
$filter_status = $_GET['status'] ?? '';
$filter_role   = $_GET['role'] ?? '';

$where  = ['1=1'];
$params = [];
if ($search !== '') {
    $where[]  = "(u.username LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
    $like     = "%$search%";
    $params   = array_merge($params, [$like,$like,$like,$like]);
}
if ($filter_status !== '') { $where[] = 'u.status = ?'; $params[] = $filter_status; }
if ($filter_role   !== '') { $where[] = 'u.role = ?';   $params[] = $filter_role; }

$sql_where = implode(' AND ', $where);
$users = $db->fetchAll(
    "SELECT * FROM users u WHERE $sql_where ORDER BY u.created_at DESC", $params
);

// Fetch single user for edit modal
$edit_user = null;
if (isset($_GET['edit'])) {
    $edit_user = $db->fetchOne("SELECT * FROM users WHERE user_id=?", [(int)$_GET['edit']]);
}

$roles = ['Administrator','Staff','Registrar','Faculty'];
$security_questions = [
    "What was the name of your first pet?",
    "What is your mother's maiden name?",
    "What city were you born in?",
    "What was the name of your elementary school?",
    "What is your favorite movie?",
];

// Flash messages
$flash = $_SESSION['um_msg'] ?? null;
unset($_SESSION['um_msg']);
?>

<div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px">
  <div>
    <div class="page-title">User Management</div>
    <div class="page-desc">Add, edit, and manage system user accounts.</div>
  </div>
  <button class="btn" onclick="openModal('addModal')">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
    Add Account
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
    <input type="hidden" name="page" value="user_management">
    <div style="flex:1;min-width:200px">
      <label>Search Users</label>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Name, username, or email…">
    </div>
    <div style="min-width:150px">
      <label>Status</label>
      <select name="status">
        <option value="">All Statuses</option>
        <option value="Active" <?= $filter_status==='Active'?'selected':'' ?>>Active</option>
        <option value="Inactive" <?= $filter_status==='Inactive'?'selected':'' ?>>Inactive</option>
      </select>
    </div>
    <div style="min-width:150px">
      <label>Role</label>
      <select name="role">
        <option value="">All Roles</option>
        <?php foreach($roles as $r): ?>
        <option value="<?= $r ?>" <?= $filter_role===$r?'selected':'' ?>><?= $r ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div style="display:flex;gap:8px">
      <button type="submit" class="btn btn-sm">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        Search
      </button>
      <a href="index.php?page=user_management" class="btn btn-ghost btn-sm">Clear</a>
    </div>
  </form>
</div>

<!-- User Table -->
<div class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div>
      <span style="font-family:var(--font-head);font-weight:600;font-size:15px">Account List</span>
      <span style="font-size:12px;color:var(--text2);margin-left:10px"><?= count($users) ?> user<?= count($users)!==1?'s':'' ?> found</span>
    </div>
  </div>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
        <tr><td colspan="8" style="text-align:center;color:var(--text3);padding:32px">No users found.</td></tr>
        <?php endif; ?>
        <?php foreach($users as $u): ?>
        <tr>
          <td style="color:var(--text3)"><?= $u['user_id'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:30px;height:30px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0">
                <?= strtoupper(substr($u['first_name'],0,1)) ?>
              </div>
              <div>
                <div style="font-weight:500"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></div>
                <?php if ($u['user_id'] == $_SESSION['user_id']): ?>
                <div style="font-size:11px;color:var(--accent2)">You</div>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td style="font-family:monospace;font-size:12px;color:var(--text2)"><?= htmlspecialchars($u['username']) ?></td>
          <td style="color:var(--text2)"><?= htmlspecialchars($u['email']) ?></td>
          <td>
            <?php $rc=['Administrator'=>'badge-purple','Staff'=>'badge-blue','Registrar'=>'badge-amber','Faculty'=>'badge-green']; ?>
            <span class="badge <?= $rc[$u['role']]??'badge-gray' ?>"><?= htmlspecialchars($u['role']) ?></span>
          </td>
          <td>
            <span class="badge <?= $u['status']==='Active'?'badge-green':'badge-red' ?>"><?= $u['status'] ?></span>
          </td>
          <td style="color:var(--text3);font-size:12px"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
          <td>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
              <!-- Edit -->
              <button class="btn btn-ghost btn-sm" onclick='openEditModal(<?= json_encode($u) ?>)' title="Edit Profile">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
              </button>
              <!-- Toggle status -->
              <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="toggle_status">
                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                <input type="hidden" name="new_status" value="<?= $u['status']==='Active'?'Inactive':'Active' ?>">
                <button type="submit" class="btn btn-sm <?= $u['status']==='Active'?'btn-warning':'btn-success' ?>"
                  onclick="return confirm('Set this account to <?= $u['status']==='Active'?'Inactive':'Active' ?>?')"
                  title="<?= $u['status']==='Active'?'Deactivate':'Activate' ?>">
                  <?= $u['status']==='Active'?'Deactivate':'Activate' ?>
                </button>
              </form>
              <!-- Delete -->
              <form method="POST" style="display:inline">
                <input type="hidden" name="action" value="delete_user">
                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm"
                  onclick="return confirm('Permanently delete this account?')" title="Delete">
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

<!-- ── ADD USER MODAL ──────────────────────────────────────────────────────── -->
<div class="modal-overlay" id="addModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add New Account</div>
      <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="add_user">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="Juan" required>
          </div>
          <div class="field">
            <label>Last Name</label>
            <input type="text" name="last_name" placeholder="Dela Cruz" required>
          </div>
        </div>
        <div class="field">
          <label>Username</label>
          <input type="text" name="username" placeholder="jdelacruz" required>
        </div>
        <div class="field">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="jdelacruz@sis.edu" required>
        </div>
        <div class="field">
          <label>Role</label>
          <select name="role">
            <?php foreach($roles as $r): ?><option value="<?= $r ?>"><?= $r ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="Min. 6 characters" required minlength="6">
        </div>
        <div style="border-top:1px solid var(--border);padding-top:16px;margin-top:4px;margin-bottom:16px">
          <div style="font-size:12px;font-weight:600;color:var(--text2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:14px">Security (for password recovery)</div>
          <div class="field">
            <label>Security Question</label>
            <select name="security_question">
              <?php foreach($security_questions as $q): ?><option value="<?= htmlspecialchars($q) ?>"><?= htmlspecialchars($q) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field" style="margin-bottom:0">
            <label>Security Answer</label>
            <input type="text" name="security_answer" placeholder="Your answer">
          </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end">
          <button type="button" class="btn btn-ghost" onclick="closeModal('addModal')">Cancel</button>
          <button type="submit" class="btn">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
            Add Account
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── EDIT USER MODAL ─────────────────────────────────────────────────────── -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Account Profile</div>
      <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="update_user">
        <input type="hidden" name="user_id" id="edit_user_id">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0 16px">
          <div class="field">
            <label>First Name</label>
            <input type="text" name="first_name" id="edit_first_name" required>
          </div>
          <div class="field">
            <label>Last Name</label>
            <input type="text" name="last_name" id="edit_last_name" required>
          </div>
        </div>
        <div class="field">
          <label>Email Address</label>
          <input type="email" name="email" id="edit_email" required>
        </div>
        <div class="field">
          <label>Role</label>
          <select name="role" id="edit_role">
            <?php foreach($roles as $r): ?><option value="<?= $r ?>"><?= $r ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>New Password <span style="font-size:11px;color:var(--text3);text-transform:none">(leave blank to keep current)</span></label>
          <input type="password" name="new_password" placeholder="Leave blank to keep current password" minlength="6">
        </div>
        <div style="border-top:1px solid var(--border);padding-top:16px;margin-top:4px;margin-bottom:16px">
          <div style="font-size:12px;font-weight:600;color:var(--text2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:14px">Security (for password recovery)</div>
          <div class="field">
            <label>Security Question</label>
            <select name="security_question" id="edit_security_question">
              <?php foreach($security_questions as $q): ?><option value="<?= htmlspecialchars($q) ?>"><?= htmlspecialchars($q) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field" style="margin-bottom:0">
            <label>Security Answer</label>
            <input type="text" name="security_answer" id="edit_security_answer" placeholder="Your answer">
          </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end">
          <button type="button" class="btn btn-ghost" onclick="closeModal('editModal')">Cancel</button>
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
function openEditModal(u) {
  document.getElementById('edit_user_id').value      = u.user_id;
  document.getElementById('edit_first_name').value   = u.first_name;
  document.getElementById('edit_last_name').value    = u.last_name;
  document.getElementById('edit_email').value        = u.email;
  document.getElementById('edit_role').value         = u.role;
  document.getElementById('edit_security_answer').value = u.security_answer ?? '';
  const sq = document.getElementById('edit_security_question');
  for (let opt of sq.options) {
    if (opt.value === u.security_question) { opt.selected = true; break; }
  }
  openModal('editModal');
}
<?php if ($edit_user): ?>
// Auto-open edit modal if ?edit= is in URL
openEditModal(<?= json_encode($edit_user) ?>);
<?php endif; ?>
</script>
