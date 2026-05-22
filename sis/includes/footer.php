<?php
$inner_pages = ['dashboard','reports','user_management'];
if (in_array($page, $inner_pages) && isset($_SESSION['logged_in'])): ?>
  </div><!-- /.page-body -->
</div><!-- /.main-content -->
</div><!-- /.layout -->
<?php else: ?>
  </div><!-- /.max-width container -->
</div><!-- /.full-height flex -->
<?php endif; ?>
</body>
</html>
