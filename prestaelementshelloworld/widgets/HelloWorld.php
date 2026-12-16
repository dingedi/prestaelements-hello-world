<?php
/**
 * Presta Elements Hello World
 *
 * @author    Dingedi.com
 * @copyright Dingedi.com
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPL-3.0-or-later
 */

namespace PrestaElementsHelloWorld;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

if (!defined('_PS_VERSION_')) {
    exit;
}

class HelloWorld extends Widget_Base
{
    public function get_name()
    {
        return 'hello-world';
    }

    public function get_title()
    {
        return 'Hello World';
    }

    public function get_icon()
    {
        return 'eicon-t-letter';
    }

    public function get_categories()
    {
        return ['basic'];
    }

    protected function register_controls()
    {
        $this->start_controls_section('content_section', [
            'label' => 'Content',
        ]);

        $this->add_control('title', [
            'label' => 'Title',
            'type' => Controls_Manager::TEXT,
            'default' => 'Hello World',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_section', [
            'label' => 'Title',
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('title_color', [
            'label' => 'Color',
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .hello-world' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .hello-world',
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        echo '<h2 class="hello-world">' . esc_html($this->get_settings_for_display('title')) . '</h2>';
    }

    protected function content_template()
    {
        ?>
        <h2 class="hello-world">{{ settings.title }}</h2>
        <?php
    }
}
