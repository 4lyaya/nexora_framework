<?php Nexora\Core\View::extends('layouts.main'); ?>

<?php Nexora\Core\View::startSection('content'); ?>

<h2 class="text-xl font-semibold mb-4"><?= $title ?></h2>

<?= Nexora\Core\View::renderString('
    <x-card title="User 1">
        <p>Detail info Akmal</p>
    </x-card>

    <x-card title="User 2" />

    <x-card title="User 3">
        <p>Detail info Budi</p>
    </x-card>
'); ?>

<?php Nexora\Core\View::endSection(); ?>