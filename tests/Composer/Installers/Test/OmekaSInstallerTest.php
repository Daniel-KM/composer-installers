<?php

namespace Composer\Installers\Test;

use Composer\Installers\OmekaSInstaller;
use Composer\Package\Package;

class OmekaSInstallerTest extends TestCase
{
    /**
     * @var OmekaSInstaller
     */
    private $installer;

    public function setUp(): void
    {
        $this->installer = new OmekaSInstaller(
            new Package('vendor/omeka-s-module-common', '1.0.0', '1.0.0'),
            $this->getComposer(),
            $this->getMockIO()
        );
    }

    /**
     * @dataProvider packageNameInflectionProvider
     */
    public function testInflectPackageVars(string $type, string $name, string $expected): void
    {
        $this->assertEquals(
            $this->installer->inflectPackageVars(array(
                'name' => $name,
                'type' => $type
            )),
            array(
                'name' => $expected,
                'type' => $type
            )
        );
    }

    /**
     * @return array<int, array<int, string>>
     */
    public function packageNameInflectionProvider(): array
    {
        // Full combinations tested:
        // - case
        // - prefixes: omeka-s-module-, omeka-s-, omekas-, omeka-, module-
        // - suffixes: -module, -omeka-s, -omekas, -omeka.
        return array(
            // Modules: CamelCase conversion.
            array(
                'omeka-s-module',
                'value-suggest',
                'ValueSuggest',
            ),
            // Modules: prefix removal (omeka-s-module-).
            array(
                'omeka-s-module',
                'omeka-s-module-common',
                'Common',
            ),
            // Modules: suffix removal (-module).
            array(
                'omeka-s-module',
                'bulk-import-module',
                'BulkImport',
            ),
            // Modules: both prefix and suffix (module- and -omeka-s).
            array(
                'omeka-s-module',
                'module-lessonplans-omeka-s',
                'Lessonplans',
            ),

            // Themes: lowercase with hyphens preserved.
            array(
                'omeka-s-theme',
                'thanks-roy',
                'thanks-roy',
            ),
            // Themes: prefix removal (omeka-s-theme-).
            array(
                'omeka-s-theme',
                'omeka-s-theme-repository',
                'repository',
            ),
            // Themes: suffix removal, only last -theme removed.
            array(
                'omeka-s-theme',
                'my-custom-theme-theme',
                'my-custom-theme',
            ),
        );
    }
}
