<?php 
include 'header.php';

// Căutăm utilizatorul curent
$currentUser = null;
foreach ($_SESSION['users'] as &$user) {
    if ($user['email'] === $_SESSION['auth']) {
        $currentUser = &$user;
        break;
    }
}

// Actualizare profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['name']);
    $newAvatar = trim($_POST['avatar']);
    if (!empty($newName)) $currentUser['name'] = $newName;
    if (!empty($newAvatar)) $currentUser['avatar'] = $newAvatar;
    $success = "Profilul a fost actualizat.";
}
?>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Contul tău</p>
    <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Profilul meu</h1>

    <?php if (isset($success)): ?>
        <p class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <p class="rounded-xl bg-slate-50 p-4 text-sm"><strong class="mb-1 block text-slate-500">Email</strong><?= htmlspecialchars($currentUser['email']) ?></p>
        <p class="rounded-xl bg-slate-50 p-4 text-sm"><strong class="mb-1 block text-slate-500">Nume</strong><?= htmlspecialchars($currentUser['name'] ?? 'Nesetat') ?></p>
        <p class="rounded-xl bg-slate-50 p-4 text-sm"><strong class="mb-1 block text-slate-500">Rol</strong><?= htmlspecialchars($currentUser['role']) ?></p>
        <div class="rounded-xl bg-slate-50 p-4 text-sm"><strong class="mb-3 block text-slate-500">Avatar</strong>
        <?php if (!empty($currentUser['avatar'])): ?>
            <img class="h-20 w-20 rounded-full object-cover" src="<?= htmlspecialchars($currentUser['avatar']) ?>" alt="Avatar">
        <?php else: ?>
            <span class="text-slate-500">(Fără avatar)</span>
        <?php endif; ?>
        </div>
    </div>

    <div class="mt-8 border-t border-slate-100 pt-7">
        <h2 class="text-lg font-semibold text-slate-900">Editează profilul</h2>
        <form method="POST" class="mt-5 grid max-w-xl gap-5">
            <label class="block">Nume
                <input type="text" name="name" value="<?= htmlspecialchars($currentUser['name'] ?? '') ?>" placeholder="Numele tău">
            </label>
            <label class="block">Link Avatar (URL)
                <input type="text" name="avatar" value="<?= htmlspecialchars($currentUser['avatar'] ?? '') ?>" placeholder="https://exemplu.ro/avatar.jpg">
            </label>
            <div><button type="submit">Salvează modificările</button></div>
        </form>
    </div>
    </section>


<?php include 'footer.php'; ?>