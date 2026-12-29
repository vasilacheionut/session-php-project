<?php 
include 'header.php';

if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

$loggedUser = null;
foreach ($_SESSION['users'] as $user) {
    if ($user['email'] === $_SESSION['auth']) {
        $loggedUser = $user;
        break;
    }
}

?>

<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Dashboard</p>
    <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Bun venit, <?= htmlspecialchars($_SESSION['auth']) ?></h1>
    <p class="mt-2 text-sm text-slate-500">Aici găsești o imagine de ansamblu asupra contului și sesiunii tale.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        <div class="rounded-xl bg-slate-50 p-5">
            <p class="text-sm font-medium text-slate-500">Rolul contului</p>
            <p class="mt-2 text-lg font-semibold text-slate-900"><?= htmlspecialchars($loggedUser['role']) ?></p>
        </div>
        <div class="rounded-xl bg-slate-50 p-5">
            <p class="text-sm font-medium text-slate-500">Ultima activitate</p>
            <p class="mt-2 text-lg font-semibold text-slate-900"><?= htmlspecialchars($_SESSION['last_active'][$_SESSION['auth']] ?? 'N/A') ?></p>
        </div>
    </div>
</section>

<?php require_once "print_session.php"; ?>
<?php include 'footer.php'; ?>