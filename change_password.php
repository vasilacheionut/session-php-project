<?php
include 'header.php';

if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $changed = false;

    foreach ($_SESSION['users'] as &$user) {
        if ($user['email'] === $_SESSION['auth'] && $user['password'] === $current) {
            $user['password'] = $new;
            $changed = true;

            $_SESSION['logs'][] = [
                'email' => $_SESSION['auth'],
                'action' => 'Schimbare parolă',
                'time' => date('Y-m-d H:i:s')
            ];

            break;
        }
    }

    echo $changed
        ? "<div class='rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-800'>Parolă schimbată cu succes. <a class='font-semibold underline' href='dashboard.php'>Înapoi</a></div>"
        : "<div class='rounded-2xl border border-rose-200 bg-rose-50 p-6 text-rose-800'>Parolă curentă greșită. <a class='font-semibold underline' href='change_password.php'>Încearcă din nou</a></div>";
    exit;
}
?>

<section class="form-container">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Securitate</p>
    <h2>Schimbă parola</h2>
    <form method="post" class="grid max-w-xl gap-5">
        <label class="block">Parola actuală
            <input type="password" name="current" autocomplete="current-password" required placeholder="Parola actuală">
        </label>

        <label class="block">Noua parolă
            <input type="password" name="new" autocomplete="new-password" required placeholder="Noua parolă">
        </label>

        <div><button type="submit">Salvează parola</button></div>
    </form>
</section>

<?php
require_once "print_session.php";
?>
<?php include 'footer.php'; ?>