<?php declare(strict_types=1);

use Composer\InstalledVersions;
use Shopware\Core\Framework\Adapter\Twig\Extension\TwigFeaturesWithInheritanceExtension;
use Twig\Environment;
use Twig\Extension\CoreExtension;

// Observe classes already loaded by the selected test, without autoloading them.
register_shutdown_function(static function (): void {
    $twig = realpath(InstalledVersions::getInstallPath('twig/twig'));
    foreach ([Environment::class, CoreExtension::class, TwigFeaturesWithInheritanceExtension::class] as $class) {
        if (!class_exists($class, false)) {
            throw new RuntimeException("Test did not load $class");
        }
        $path = (new ReflectionClass($class))->getFileName();
        if ($class !== TwigFeaturesWithInheritanceExtension::class && !str_starts_with($path, "$twig/src/")) {
            throw new RuntimeException("Unexpected path for $class");
        }
        printf("Loaded %s sha256=%s\n", $path, hash_file('sha256', $path));
    }
    printf("Twig runtime=%s Composer=%s reference=%s\n", Environment::VERSION,
        InstalledVersions::getPrettyVersion('twig/twig'), InstalledVersions::getReference('twig/twig'));
});
