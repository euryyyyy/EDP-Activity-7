<?php if ($db_error): ?>
<div class="alert alert-error" style="margin-bottom:20px">
  <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  <div><strong>Database Error:</strong> <?= htmlspecialchars($db_error) ?><br>
  <small>Check your MySQL settings in <code>includes/Database.php</code>.</small></div>
</div>
<?php endif; ?>

<div style="text-align:center;margin-bottom:32px">
  <div style="display:inline-flex;width:52px;height:52px;background:var(--accent);border-radius:14px;align-items:center;justify-content:center;font-family:var(--font-head);font-weight:800;font-size:24px;color:#fff;margin-bottom:16px">S</div>
  <h1 style="font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--text)">SIS Portal</h1>
  <p style="font-size:13px;color:var(--text2);margin-top:4px">Student Information System</p>
</div>

<div class="card">
  <h2 style="font-family:var(--font-head);font-size:18px;font-weight:600;margin-bottom:6px">Sign in to your account</h2>
  <p style="font-size:13px;color:var(--text2);margin-bottom:24px">Enter your credentials to continue.</p>

  <?php if (isset($_SESSION['login_error'])): ?>
    <div class="alert alert-error">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      <?= htmlspecialchars($_SESSION['login_error']) ?>
    </div>
    <?php unset($_SESSION['login_error']); ?>
  <?php endif; ?>

  <form method="POST">
    <input type="hidden" name="action" value="login">
    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="username" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <div style="position:relative">
        <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required style="padding-right:44px">
        <button type="button" onclick="togglePw('password',this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text3);cursor:pointer;padding:4px">
          <svg id="eye-password" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        </button>
      </div>
    </div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
      <label style="display:flex;align-items:center;gap:8px;text-transform:none;letter-spacing:0;font-size:13px;color:var(--text2);cursor:pointer;margin:0">
        <input type="checkbox" name="remember" style="width:auto;accent-color:var(--accent)"> Remember me
      </label>
      <a href="index.php?page=forgot_password" style="font-size:13px">Forgot password?</a>
    </div>
    <button type="submit" class="btn" style="width:100%;justify-content:center;padding:12px">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
      Sign In
    </button>
  </form>
</div>

<p style="text-align:center;margin-top:20px;font-size:12px;color:var(--text3)">
  &copy; <?= date('Y') ?> SIS &mdash; Student Information System &nbsp;&bull;&nbsp;
  <a href="index.php?page=about">About the Program</a>
</p>

<script>
function togglePw(id, btn) {
  const f = document.getElementById(id);
  f.type = f.type === 'password' ? 'text' : 'password';
  btn.style.color = f.type === 'text' ? 'var(--accent2)' : 'var(--text3)';
}
</script>
