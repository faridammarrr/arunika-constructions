<?php
$pageTitle = $pageTitle ?? 'Arunika Construction';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="dist/output.css">
</head>
<body class="font-sans antialiased">
<header class="relative z-20 border-b border-slate-200 bg-white">
    <div class="mx-auto flex min-h-[76px] max-w-7xl items-center justify-between gap-6 px-6 sm:px-10 lg:px-12">
        <a href="#home" class="flex shrink-0 items-center gap-3" aria-label="Arunika Construction, ke halaman utama">
            <span class="flex h-10 w-10 items-center justify-center bg-[#101D2C] text-sm font-semibold tracking-tight text-white">A</span>
            <span class="leading-tight">
                <span class="block text-sm font-semibold tracking-tight text-[#101D2C] sm:text-base">Arunika</span>
                <span class="mt-0.5 block text-[9px] font-medium uppercase tracking-[0.2em] text-slate-500 sm:text-[10px]">Construction</span>
            </span>
        </a>

        <button
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center border border-slate-200 text-[#101D2C] transition hover:border-orange-500 hover:text-orange-600 md:hidden"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="primary-navigation"
            data-menu-toggle
        >
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
            </svg>
        </button>

        <nav id="primary-navigation" aria-label="Navigasi utama" class="absolute left-0 top-full hidden w-full border-b border-slate-200 bg-white px-6 py-5 shadow-lg shadow-slate-900/5 md:static md:flex md:w-auto md:items-center md:border-0 md:bg-transparent md:p-0 md:shadow-none">
            <ul class="flex flex-col gap-1 md:flex-row md:items-center md:gap-8">
                <li><a class="block py-2 text-sm font-medium text-slate-600 transition hover:text-orange-600" href="#home">Home</a></li>
                <li><a class="block py-2 text-sm font-medium text-slate-600 transition hover:text-orange-600" href="#about">About</a></li>
                <li><a class="block py-2 text-sm font-medium text-slate-600 transition hover:text-orange-600" href="#services">Services</a></li>
                <li><a class="block py-2 text-sm font-medium text-slate-600 transition hover:text-orange-600" href="#projects">Projects</a></li>
                <li><a class="block py-2 text-sm font-medium text-slate-600 transition hover:text-orange-600" href="#contact">Contact</a></li>
                <li class="pt-3 md:hidden">
                    <a href="#contact" class="inline-flex min-h-12 w-full items-center justify-center bg-orange-500 px-5 text-sm font-semibold text-white transition hover:bg-orange-600">Konsultasi Proyek</a>
                </li>
            </ul>
        </nav>

        <a href="#contact" class="hidden min-h-11 shrink-0 items-center justify-center bg-[#101D2C] px-5 text-sm font-semibold text-white transition duration-300 hover:bg-orange-500 md:inline-flex">
            Konsultasi Proyek
        </a>
    </div>
</header>
