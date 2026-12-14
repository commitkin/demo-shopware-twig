<?php declare(strict_types=1);

use Composer\InstalledVersions;
use Ramsey\Uuid\Generator\UnixTimeGenerator;
use Shopware\Core\Framework\Adapter\Twig\Extension\TwigFeaturesWithInheritanceExtension;
use Shopware\Core\Framework\Uuid\Uuid;
use Twig\Environment;
use Twig\Extension\CoreExtension;

// Shopware uses one UUID to name its in-memory template. Twig includes that name in errors.
$generator = new class extends UnixTimeGenerator {
    public function __construct() {}

    public function generate($node = null, ?int $clockSeq = null, ?DateTimeInterface $dateTime = null): string
    {
        return hex2bin('019e91f3d00070008000000000004825');
    }
};
(new ReflectionProperty(Uuid::class, 'generator'))->setValue(null, $generator);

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
