<?php

declare(strict_types=1);

$clover = __DIR__ . '/../coverage/clover.xml';

if (!file_exists($clover)) {
    fwrite(STDERR, "coverage/clover.xml tidak ditemukan. Jalankan composer run test:coverage terlebih dahulu.\n");
    exit(1);
}

$xml = simplexml_load_file($clover);
$metrics = $xml->project->metrics;

$statements = (int) $metrics['statements'];
$coveredStatements = (int) $metrics['coveredstatements'];
$conditionals = (int) $metrics['conditionals'];
$coveredConditionals = (int) $metrics['coveredconditionals'];

$linePct = $statements > 0 ? $coveredStatements / $statements * 100 : 100;
$branchPct = $conditionals > 0 ? $coveredConditionals / $conditionals * 100 : 100;

printf("Statements: %.2f%% (minimal 80%%)\n", $linePct);
printf("Branches  : %.2f%% (minimal 70%%)\n", $branchPct);

if ($linePct < 80 || $branchPct < 70) {
    fwrite(STDERR, "Coverage di bawah threshold.\n");
    exit(1);
}

echo "Coverage threshold terpenuhi.\n";