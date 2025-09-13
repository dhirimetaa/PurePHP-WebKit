<header>
  <nav>
    <a href="/">Home</a> |
    <?php if (function_exists('is_admin') && is_admin()): ?>
    <a href="/layout-selector">Layout</a> |
    <?php endif; ?>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="/profile">Profile</a> |
      <a href="/logout">Logout</a>
    <?php else: ?>
      <a href="/login">Login</a> |
      <a href="/register">Register</a>
    <?php endif; ?>
  </nav>
</header>
