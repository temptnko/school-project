<?php

return [[
    'ServicesBundle' => 'Symfony\\Component\\DependencyInjection\\Kernel\\ServicesBundle',
    'ConsoleBundle' => 'Symfony\\Component\\Console\\ConsoleBundle',
    'RouterBundle' => 'Symfony\\Component\\Routing\\RouterBundle',
    'CacheBundle' => 'Symfony\\Component\\Cache\\CacheBundle',
    'FrameworkBundle' => 'Symfony\\Bundle\\FrameworkBundle\\FrameworkBundle',
    'TwigBundle' => 'Symfony\\Bundle\\TwigBundle\\TwigBundle',
], [
    'FrameworkBundle' => new \Symfony\Bundle\FrameworkBundle\FrameworkBundle(),
]];
