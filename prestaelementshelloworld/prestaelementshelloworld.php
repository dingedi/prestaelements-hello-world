<?php
/**
 * Presta Elements Hello World
 *
 * @author    Dingedi.com
 * @copyright Dingedi.com
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPL-3.0-or-later
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class Prestaelementshelloworld extends Module
{
    public function __construct()
    {
        $this->name = 'prestaelementshelloworld';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Dingedi.com';
        $this->ps_versions_compliancy = ['min' => '1.7.4.0', 'max' => _PS_VERSION_];

        parent::__construct();

        $this->displayName = $this->l('Presta Elements Hello World');
        $this->description = $this->l('Example of a widget for Presta Elements.');
    }

    public function install()
    {
        return parent::install() && $this->registerHook('actionPrestaElementsInit');
    }

    public function hookActionPrestaElementsInit()
    {
        add_action('elementor/widgets/register', function ($widgetsManager) {
            require_once __DIR__ . '/widgets/HelloWorld.php';

            $widgetsManager->register(new \PrestaElementsHelloWorld\HelloWorld());
        });
    }
}
