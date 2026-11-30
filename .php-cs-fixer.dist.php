<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use drupol\PhpCsFixerConfigsPhp\Config\Php82;

$config = new Php82();
$rules = $config->getRules();

$rules = $config->getRules();

$rules['return_assignment'] = false;
$rules['operator_linebreak'] = [
    'only_booleans' => true,
];

return (new Config())
    ->setRiskyAllowed(true)
    ->setRules($rules)
    ->setFinder(
        (new Finder())
            ->in(__DIR__)            
    )
;
