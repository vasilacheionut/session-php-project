<?php 
include 'header.php';

if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

echo '<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">';
echo '<p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Monitorizare</p>';
echo "<h1 class='text-3xl font-semibold tracking-tight text-slate-900'>Activitatea mea</h1>";
echo "<p class='mt-2 text-sm text-slate-500'>Evenimente recente pentru " . htmlspecialchars($_SESSION['auth']) . "</p>";
echo '<div class="mt-6 space-y-3">';

foreach ($_SESSION['logs'] as $log) {
    if ($log['email'] === $_SESSION['auth']) {
        echo "<p class='rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700'><span class='font-medium text-slate-500'>" . htmlspecialchars($log['time']) . "</span><span class='mx-2 text-slate-300'>·</span>" . htmlspecialchars($log['action']) . "</p>";
    }
}
echo "</div>";
echo "<a class='mt-5 inline-flex text-sm font-semibold' href='dashboard.php'>← Înapoi la dashboard</a>";
echo '</section>';

require_once "print_session.php";

include 'footer.php'; 