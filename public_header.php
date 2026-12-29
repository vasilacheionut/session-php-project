<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f172a">
    <title>Session — Bun venit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="relative isolate flex min-h-screen flex-col overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute -left-40 -top-40 h-96 w-96 rounded-full bg-teal-500/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 -right-28 h-[32rem] w-[32rem] rounded-full bg-cyan-500/10 blur-3xl"></div>
        <header class="relative z-10">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-6 sm:px-6">
                <a href="login.php" class="inline-flex items-center gap-3 text-white hover:text-white">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-400 text-lg font-bold text-slate-950">S</span>
                    <span class="text-sm font-semibold tracking-[0.16em]">SESSION</span>
                </a>
                <div class="flex items-center gap-2 text-sm">
                    <a class="rounded-lg px-3 py-2 text-slate-300 hover:bg-white/10 hover:text-white" href="login.php">Autentificare</a>
                    <a class="rounded-lg bg-white px-3 py-2 font-semibold text-slate-900 hover:bg-teal-50" href="register.php">Creează cont</a>
                </div>
            </div>
        </header>
        <main class="relative z-10 mx-auto flex w-full max-w-6xl flex-1 items-center justify-center px-4 py-10 sm:px-6 sm:py-14">
            <div class="grid w-full max-w-5xl items-center gap-10 lg:grid-cols-2 lg:gap-16">
                <section class="hidden lg:block">
                    <p class="mb-4 inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-teal-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-teal-300"></span>
                        Sesiunea ta, într-un singur loc
                    </p>
                    <h1 class="max-w-lg text-5xl font-semibold leading-tight tracking-tight text-white">Bine ai venit în spațiul tău.</h1>
                    <p class="mt-5 max-w-md text-base leading-7 text-slate-400">Autentifică-te pentru a-ți gestiona profilul, activitatea și setările contului.</p>
                    <div class="mt-10 flex items-center gap-3 text-sm text-slate-400">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-teal-200">✓</span>
                        O experiență simplă și sigură
                    </div>
                </section>
                <div class="w-full max-w-md justify-self-center">
                    <div class="mb-5 lg:hidden">
                        <p class="text-sm font-semibold text-teal-200">Sesiunea ta, într-un singur loc</p>
                    </div>
