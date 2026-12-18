<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">&#128218;</div>
        <div><strong>Library</strong><span>Management</span></div>
        <button type="button" class="theme-toggle" id="themeToggle" aria-label="Switch to dark mode" aria-pressed="false">
            <span class="theme-toggle-icon" aria-hidden="true">☀</span>
        </button>
    </div>
    <nav>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/dashboard') || $current === 'index.php' ? 'active' : ''; ?>" href="/dashboard.php"><span>&#9638;</span> Dashboard</a>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/books/') ? 'active' : ''; ?>" href="/books/index.php"><span>&#128212;</span> Manage Books</a>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/students/') ? 'active' : ''; ?>" href="/students/index.php"><span>&#128101;</span> Manage Students</a>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/borrow/') ? 'active' : ''; ?>" href="/borrow/index.php"><span>&#128221;</span> Borrow Books</a>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/returns/') ? 'active' : ''; ?>" href="/returns/index.php"><span>&#8634;</span> Return Books</a>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/overdue/') ? 'active' : ''; ?>" href="/overdue/index.php"><span>&#9888;</span> Overdue Books</a>
        <a class="<?php echo str_contains($_SERVER['SCRIPT_NAME'], '/reports/') ? 'active' : ''; ?>" href="/reports/index.php"><span>&#128202;</span> Reports</a>
    </nav>
</aside>
