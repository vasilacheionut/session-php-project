<?php
if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

$currentEmail = $_SESSION['auth'];
$currentUser = null;

foreach ($_SESSION['users'] as $user) {
    if ($user['email'] === $currentEmail) {
        $currentUser = $user;
        break;
    }
}

if (!$currentUser) {
    echo "Utilizator invalid.";
    exit;
}

$role = $currentUser['role'];
?>
<nav class="flex flex-wrap items-center gap-1" aria-label="Navigare principală">
    <a href="dashboard.php">Dashboard</a>
    <a href="logs.php">Jurnal</a>
    <a href="activity_log.php">Activitate</a>
    <a href="profile.php">Profil</a>
    <a href="change_password.php">Parolă</a>
    <?php if ($role === 'admin'): ?>
        <a href="admin_panel.php">Administrare</a>
    <?php endif; ?>
    <span class="ml-1 hidden border-l border-slate-700 pl-3 text-xs text-slate-400 xl:inline">
        <?= htmlspecialchars($currentEmail) ?>
        <span class="ml-1 rounded-full bg-slate-800 px-2 py-1 text-teal-300"><?= $role === 'admin' ? 'Admin' : 'Utilizator' ?></span>
    </span>
    <a href="logout.php" class="!text-rose-300 hover:!bg-rose-950 hover:!text-rose-200">Ieșire</a>
</nav>
