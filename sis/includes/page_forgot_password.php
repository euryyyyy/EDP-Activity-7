<div style="text-align:center;margin-bottom:32px">
  <div style="display:inline-flex;width:52px;height:52px;background:var(--accent);border-radius:14px;align-items:center;justify-content:center;font-family:var(--font-head);font-weight:800;font-size:24px;color:#fff;margin-bottom:16px">S</div>
  <h1 style="font-family:var(--font-head);font-size:24px;font-weight:700;color:var(--text)">Password Recovery</h1>
  <p style="font-size:13px;color:var(--text2);margin-top:4px">Reset your account password</p>
</div>

<div class="card">
  <?php if (isset($_SESSION['reset_msg'])): ?>
    <div class="alert alert-success">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      <?= htmlspecialchars($_SESSION['reset_msg']) ?>
    </div>
    <?php unset($_SESSION['reset_msg']); ?>
  <?php endif; ?>

  <?php if (isset($_SESSION['reset_error'])): ?>
    <div class="alert alert-error">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      <?= htmlspecialchars($_SESSION['reset_error']) ?>
    </div>
    <?php unset($_SESSION['reset_error']); ?>
  <?php endif; ?>

  <h2 style="font-family:var(--font-head);font-size:18px;font-weight:600;margin-bottom:6px">Reset your password</h2>
  <p style="font-size:13px;color:var(--text2);margin-bottom:24px">Enter your email, answer your security question, then set a new password.</p>

  <form method="POST">
    <input type="hidden" name="action" value="forgot_password">

    <div class="field">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="you@example.com" required>
    </div>

    <div style="background:var(--surface2);border-radius:var(--radius);padding:16px;margin-bottom:18px">
      <strong style="color:var(--text);display:block;margin-bottom:4px;font-size:13px">Security Verification</strong>
      <p style="font-size:12px;color:var(--text2);margin-bottom:14px">Answer the security question linked to your account.</p>
      <div class="field" style="margin-bottom:0">
        <label for="secq">Security Question Answer</label>
        <input type="text" id="secq" name="security_answer" placeholder="Your answer to your security question" required>
      </div>
    </div>

    <div style="background:var(--surface2);border-radius:var(--radius);padding:16px;margin-bottom:18px">
      <strong style="color:var(--text);display:block;margin-bottom:14px;font-size:13px">New Password</strong>
      <div class="field">
        <label for="new_password">New Password</label>
        <div style="position:relative">
          <input type="password" id="new_password" name="new_password" placeholder="At least 6 characters" required style="padding-right:44px">
          <button type="button" onclick="togglePw('new_password',this)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text3);cursor:pointer;padding:4px">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
          </button>
        </div>
      </div>
      <div class="field" style="margin-bottom:0">
        <label for="confirm_password">Confirm New Password</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>
      </div>
    </div>

    <button type="submit" class="btn" style="width:100%;justify-content:center;padding:12px">
      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
      Reset Password
    </button>
  </form>

  <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border);text-align:center">
    <a href="index.php?page=login" style="font-size:13px;display:inline-flex;align-items:center;gap:6px">
      <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M15 19l-7-7 7-7"/></svg>
      Back to login
    </a>
  </div>
</div>

<p style="text-align:center;margin-top:20px;font-size:12px;color:var(--text3)">
  &copy; <?= date('Y') ?> SIS &mdash; Student Information System
</p>

<script>
function togglePw(id, btn) {
  const f = document.getElementById(id);
  f.type = f.type === 'password' ? 'text' : 'password';
  btn.style.color = f.type === 'text' ? 'var(--accent2)' : 'var(--text3)';
}
</script>
