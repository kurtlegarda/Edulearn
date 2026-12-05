<?php
require_once "db.php";
if (!isset($pageTitle))  $pageTitle  = 'EduLearn Portal';
if (!isset($role))       $role       = 'student';  
if (!isset($activePage)) $activePage = 'dashboard';
if (!isset($contentView)) $contentView = null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="../assets/css/portal.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/portal.js" defer></script>
</head>

<body>
<div class="portal-app">

    <header class="portal-header">
        <div class="header-left">
            <div class="header-logo">
                <img src="../assets/images/logo.png" alt="EduLearn Logo">
                <div class="header-logo-text">
                    <span class="header-logo-title">EduLearn</span>
                    <span class="header-logo-subtitle">Online Examination System</span>
                </div>
            </div>
        </div>

        <div class="header-right">
            <div class="header-time" id="headerTime">--:-- --</div>

            <div class="header-user" id="userMenu">
                <div class="header-avatar">
                    <?php echo strtoupper(substr($role, 0, 1)); ?>
                </div>

                <div class="header-user-info">
                    <span class="header-user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <span class="header-user-role"><?php echo ucfirst($role); ?></span>
                </div>

                <span class="header-user-caret">▾</span>

                <div class="header-user-dropdown" id="userDropdown">
    			<a href="includes/reset_pass.php" class="dropdown-item">Change Password</a>
    			<a href="../login/logout.php" class="dropdown-item logout">Logout</a>
		</div>

            </div>
        </div>
    </header>

    <div class="portal-main">

        <aside class="portal-sidebar expanded" id="portalSidebar">

            <div class="sidebar-top">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <span id="sidebarToggleIcon">«</span>
                </button>

                <div class="sidebar-role">
                    <span class="sidebar-role-label">Signed in as</span>
                    <span class="sidebar-role-value"><?php echo ucfirst($role); ?></span>
                </div>
            </div>

<nav class="sidebar-nav">

<?php if ($role === 'admin'): ?>

    <p class="sidebar-section-label">Admin</p>

    <a href="admin.php"
       class="sidebar-link <?= ($activePage === 'dashboard' ? 'active' : '') ?>">
        <span class="sidebar-icon">D</span>
        <span class="sidebar-label">Dashboard</span>
    </a>

    <a href="admin_faculty.php"
       class="sidebar-link <?= ($activePage === 'faculty' ? 'active' : '') ?>">
        <span class="sidebar-icon">F</span>
        <span class="sidebar-label">Manage Faculty</span>
    </a>

    <a href="admin_students.php"
       class="sidebar-link <?= ($activePage === 'students' ? 'active' : '') ?>">
        <span class="sidebar-icon">S</span>
        <span class="sidebar-label">Manage Students</span>
    </a>

    <a href="admin_subjects.php"
       class="sidebar-link <?= ($activePage === 'subjects' ? 'active' : '') ?>">
        <span class="sidebar-icon">M</span>
        <span class="sidebar-label">Manage Subjects</span>
    </a>

<?php elseif ($role === 'faculty'): ?>

    <p class="sidebar-section-label">Faculty</p>

    <a href="faculty.php"
       class="sidebar-link <?= ($activePage === 'dashboard' ? 'active' : '') ?>">
        <span class="sidebar-icon">D</span>
        <span class="sidebar-label">Dashboard</span>
    </a>

    <a href="faculty_subjects.php"
       class="sidebar-link <?= ($activePage === 'subjects' ? 'active' : '') ?>">
        <span class="sidebar-icon">S</span>
        <span class="sidebar-label">My Subjects</span>
    </a>

    <a href="faculty_results.php"
       class="sidebar-link <?= ($activePage === 'results' ? 'active' : '') ?>">
        <span class="sidebar-icon">R</span>
        <span class="sidebar-label">Exam Results</span>
    </a>

<?php elseif ($role === 'student'): ?>

    <p class="sidebar-section-label">Student</p>

    <a href="student.php"
       class="sidebar-link <?= ($activePage === 'dashboard' ? 'active' : '') ?>">
        <span class="sidebar-icon">D</span>
        <span class="sidebar-label">Dashboard</span>
    </a>

    <a href="student_exams.php"
       class="sidebar-link <?= ($activePage === 'student_exams' ? 'active' : '') ?>">
        <span class="sidebar-icon">E</span>
        <span class="sidebar-label">Exams & Results</span>
    </a>

<?php endif; ?>

</nav>

        </aside>
        <main class="portal-content">
            <header class="content-header">

<?php
$cleanTitle = preg_replace("/\s*–.*/", "", $pageTitle); 
?>
<h1 class="content-title"><?= htmlspecialchars($cleanTitle) ?></h1>

    <?php if (isset($breadcrumbs) && !empty($breadcrumbs)): ?>
        <div class="breadcrumb-bar" style="margin-top:4px; font-size:13px; color:#666;">
            <?php foreach ($breadcrumbs as $i => $b): ?>
                <?php if (!empty($b['href'])): ?>
                    <a href="<?= $b['href'] ?>" style="color:#d9534f; text-decoration:none;">
                        <?= htmlspecialchars($b['label']) ?>
                    </a>
                <?php else: ?>
                    <span><?= htmlspecialchars($b['label']) ?></span>
                <?php endif; ?>

                <?php if ($i < count($breadcrumbs) - 1): ?>
                    <span style="margin:0 4px;">›</span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p class="content-subtitle">
<?php
if (!empty($pageDescription)) {
    echo htmlspecialchars($pageDescription);
} else {

    if ($role === 'admin') {

        if ($activePage === 'dashboard') {
            echo 'Overview of faculty, students, subjects, and exams.';
        } elseif ($activePage === 'faculty') {
            echo 'Manage faculty accounts and information.';
        } elseif ($activePage === 'students') {
            echo 'Manage student accounts and enrollment.';
        } elseif ($activePage === 'subjects') {
            echo 'Create subjects and assign faculty & students.';
        } else {
            echo 'Admin tools for managing the portal.';
        }

    } elseif ($role === 'faculty') {

        if ($activePage === 'dashboard') {
            echo 'Overview of your subjects, exams, and pending checks.';
        } elseif ($activePage === 'subjects') {
            echo 'View your assigned subjects and manage their exams.';
        } elseif ($activePage === 'results') {
            echo 'Review completed exams and grade pending submissions.';
        } else {
            echo 'Manage your teaching tasks and exam activities.';
        }

    } else { //student

        if ($activePage === 'dashboard') {
            echo 'Summary of your exams, performance, and progress.';
        } elseif ($activePage === 'student_exams') {
            echo 'View available exams and monitor your results.';
        } else {
            echo 'Access your exams and track your scores.';
        }
    }
}
?>
</p>

</header>

            <section class="content-body">
                <?php
                if ($contentView && file_exists($contentView)) {
                    include $contentView;
                } else {
                    echo "<p style='font-size:14px;color:#555;'>No content view linked yet.</p>";
                }
                ?>
            </section>
        </main>

    </div>

    <footer class="portal-footer">
        <span>© 2025 EduLearn. All rights reserved.</span>
    </footer>

</div>
</body>
</html>
