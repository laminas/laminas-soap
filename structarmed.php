<?php

declare(strict_types=1);

use Boundwize\StructArmed\Architecture;
use Boundwize\StructArmed\Preset\Preset;
use Boundwize\StructArmed\Rule\Rules\Class_\MustBeFinalRule;

return Architecture::define()
    ->skipPaths([
        __DIR__ . '/test/_files',
        __DIR__ . '/test/TestAsset',
    ])
    ->layer('tests', 'test')
    ->withPresets(Preset::PSR4(), Preset::CODEQUALITY())
    ->rule(
        'tests_classes.must_be_final',
        new MustBeFinalRule(layer: 'tests')
    )
    ->layer('Exception', 'src/Exception')
    ->layer('DiscoveryStrategy', 'src/AutoDiscover/DiscoveryStrategy')
    ->layer('AutoDiscover', ['src/AutoDiscover.php', 'src/AutoDiscover'], 'src/AutoDiscover/DiscoveryStrategy')
    ->layer('ComplexTypeStrategy', 'src/Wsdl/ComplexTypeStrategy')
    ->layer('DocumentationStrategy', 'src/Wsdl/DocumentationStrategy')
    ->layer('Wsdl', ['src/Wsdl.php', 'src/Wsdl'], [
        'src/Wsdl/ComplexTypeStrategy',
        'src/Wsdl/DocumentationStrategy',
    ])
    ->layer('Server', ['src/Server.php', 'src/Server'])
    ->layer('Client', ['src/Client.php', 'src/Client'])
    ->ruleset([
        'Exception'             => [],
        'DiscoveryStrategy'     => [],
        'DocumentationStrategy' => [],
        'Wsdl'                  => ['ComplexTypeStrategy', 'Exception'],
        'ComplexTypeStrategy'   => ['+Wsdl', 'DocumentationStrategy'],
        'AutoDiscover'          => ['DiscoveryStrategy', '+Wsdl'],
        'Server'                => ['Exception'],
        'Client'                => ['+Server'],
    ]);
