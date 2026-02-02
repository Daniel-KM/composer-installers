<?php

namespace Composer\Installers;

class OmekaSInstaller extends BaseInstaller
{
    /** @var array<string, string> */
    protected $locations = array(
        'module' => 'addons/modules/{$name}/',
        'theme'  => 'addons/themes/{$name}/',
    );

    /**
     * Format package name.
     *
     * For package type omeka-s-module, remove Omeka prefixes/suffixes
     * and transform to CamelCase.
     *
     * For package type omeka-s-theme, remove Omeka prefixes/suffixes
     * and keep lowercase with hyphens.
     *
     * @param array<string, string> $vars
     * @return array<string, string>
     */
    public function inflectPackageVars(array $vars): array
    {
        if ($vars['type'] === 'omeka-s-module') {
            return $this->inflectModuleVars($vars);
        }

        if ($vars['type'] === 'omeka-s-theme') {
            return $this->inflectThemeVars($vars);
        }

        return $vars;
    }

    /**
     * @param array<string, string> $vars
     * @return array<string, string>
     */
    protected function inflectModuleVars(array $vars): array
    {
        // Remove Omeka prefixes/suffixes.
        $vars['name'] = $this->pregReplace('/^(omeka-?s?-?)?(module-)?/', '', $vars['name']);
        $vars['name'] = $this->pregReplace('/(-module)?(-omeka-?s?)?$/', '', $vars['name']);

        // Convert kebab-case to CamelCase.
        $vars['name'] = strtr($vars['name'], ['-' => ' ']);
        $vars['name'] = strtr(ucwords($vars['name']), [' ' => '']);

        return $vars;
    }

    /**
     * @param array<string, string> $vars
     * @return array<string, string>
     */
    protected function inflectThemeVars(array $vars): array
    {
        // Remove Omeka prefixes/suffixes.
        $vars['name'] = $this->pregReplace('/^(omeka-?s?-?)?(theme-)?/', '', $vars['name']);
        $vars['name'] = $this->pregReplace('/(-theme)?(-omeka-?s?)?$/', '', $vars['name']);

        return $vars;
    }
}
