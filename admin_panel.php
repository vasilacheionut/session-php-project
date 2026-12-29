<?php
include 'header.php';

// Verificăm dacă utilizatorul autentificat este administrator
$current_user = null;
foreach ($_SESSION['users'] as $u) {
    if ($u['email'] === $_SESSION['auth']) {
        $current_user = $u;
        break;
    }
}

if (!$current_user || $current_user['role'] !== 'admin') {
    echo "<p style='color:red;'>Acces interzis. Doar administratorii pot accesa această pagină.</p>";
    include 'footer.php';
    exit;
}
?>

<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
<p class="mb-2 text-xs font-semibold uppercase tracking-[0.16em] text-teal-700">Administrare</p>
<h1 class="text-3xl font-semibold tracking-tight text-slate-900">Gestionare utilizatori</h1>
<p class="mt-2 text-sm text-slate-500">Gestionează rolurile conturilor înregistrate.</p>

<div class="mt-6 overflow-x-auto rounded-xl border border-slate-200">
<table>
    <tr>
        <th>Email</th>
        <th>Rol</th>
        <th>Acțiuni</th>
    </tr>

    <?php foreach ($_SESSION['users'] as $index => $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td>
                <?php if ($user['email'] !== $_SESSION['auth']): ?>
                    <form method="post" action="update_role.php" style="display:inline;">
                        <input type="hidden" name="user_index" value="<?= $index ?>">
                        <button class="mr-2" type="submit" name="action" value="promote">Promovează</button>
                        <button class="!bg-slate-600 hover:!bg-slate-700" type="submit" name="action" value="demote">Retrogradează</button>
                    </form>
                <?php else: ?>
                    <em>(Tu)</em>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>
</section>

<?php include 'footer.php'; ?>
