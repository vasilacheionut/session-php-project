<?php 
include 'header.php';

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

$isAdmin = $currentUser['role'] === 'admin';
$logs = $_SESSION['logs'] ?? [];

// 🔽 Export loguri
if (isset($_POST['export'])) {
    $exportLogs = array_filter($logs, function($log) use ($isAdmin, $currentEmail) {
        return $isAdmin || $log['email'] === $currentEmail;
    });

    $content = "Jurnal de activitate - export\n\n";
    foreach ($exportLogs as $log) {
        $content .= "[{$log['time']}] {$log['email']} - {$log['action']}\n";
    }

    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="logs_export.txt"');
    header('Content-Length: ' . strlen($content));
    echo $content;
    exit;
}

// 🔽 Șterge toate logurile (doar admin)
if (isset($_POST['clear_logs']) && $isAdmin) {
    $_SESSION['logs'][] = [
        'email' => $currentEmail,
        'action' => 'ȘTERGEREA TUTUROR LOGURILOR',
        'time' => date('Y-m-d H:i:s')
    ];

    // Păstrăm doar logul care anunță ștergerea
    $_SESSION['logs'] = [end($_SESSION['logs'])];

    header('Location: logs.php');
    exit;
}
?>

<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Monitorizare</p>
    <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Jurnal de activitate</h1>
    <p class="mt-2 text-sm text-slate-500"><?= $isAdmin ? 'Istoricul evenimentelor pentru toți utilizatorii.' : 'Istoricul activității contului tău.' ?></p>

<div class="my-6 flex flex-wrap gap-3">
    <form method="post">
        <button type="submit" name="export">Exportă jurnalul</button>
    </form>

<?php if ($isAdmin): ?>
    <form method="post" onsubmit="return confirm('Sigur vrei să ștergi toate logurile?');">
        <button class="!bg-rose-600 hover:!bg-rose-700" type="submit" name="clear_logs">Șterge toate logurile</button>
    </form>
<?php endif; ?>
</div>

<div class="overflow-x-auto rounded-xl border border-slate-200">
<table>
    <tr>
        <th>Email</th>
        <th>Acțiune</th>
        <th>Data/Ora</th>
    </tr>

    <?php foreach ($logs as $log): ?>
        <?php if ($isAdmin || $log['email'] === $currentEmail): ?>
            <tr>
                <td><?= htmlspecialchars($log['email']) ?></td>
                <td><?= htmlspecialchars($log['action']) ?></td>
                <td><?= $log['time'] ?></td>
            </tr>
        <?php endif; ?>
    <?php endforeach; ?>
</table>
</div>

<a class="mt-5 inline-flex text-sm font-semibold" href="dashboard.php">← Înapoi la dashboard</a>
</section>

<?php include 'footer.php'; ?>
