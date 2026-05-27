<?php

/**
 * Plugin Name: Elementor Post Info Custom Separators
 * Description: Adds custom separator options for terms in Elementor's Post Info widget.
 * Version: 1.0.0
 * Author: Kostas Chasiotis
 * Author URI: https://kostaschasiotis.com
 * Text Domain: elementor-post-info-custom-separators
 * Requires at least: 6.0
 * Tested up to: 7.0
 * Requires PHP: 8.0
 * Requires Plugins: elementor
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (! defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Plugin;
use Elementor\Widget_Base;

/**
 * Add custom separator controls to Elementor's Post Info widget.
 *
 * The controls are added inside the Post Info widget's `icon_list` repeater and
 * are displayed only when the selected item type is "Terms".
 *
 * The plugin does not hard-require Elementor Pro. If the `post-info` widget is
 * not registered in the current Elementor installation, this code simply does
 * nothing.
 */
add_action(
    'elementor/element/post-info/section_icon/before_section_end',
    function ($element): void {
        if (! class_exists(Plugin::class) || ! class_exists(Controls_Manager::class)) {
            return;
        }

        $control_data = Plugin::instance()->controls_manager->get_control_from_stack(
            $element->get_unique_name(),
            'icon_list'
        );

        if (is_wp_error($control_data) || empty($control_data['fields']) || ! is_array($control_data['fields'])) {
            return;
        }

        $terms_separator_field = [
            'name'      => 'elementor_pics_terms_separator',
            'label'     => esc_html__('Terms Separator', 'elementor-post-info-custom-separators'),
            'type'      => Controls_Manager::SELECT,
            'default'   => 'comma',
            'options'   => [
                'comma'  => esc_html__('Comma', 'elementor-post-info-custom-separators'),
                'br'     => esc_html__('New Line', 'elementor-post-info-custom-separators'),
                'slash'  => esc_html__('Slash', 'elementor-post-info-custom-separators'),
                'pipe'   => esc_html__('Pipe', 'elementor-post-info-custom-separators'),
                'space'  => esc_html__('Space', 'elementor-post-info-custom-separators'),
                'none'   => esc_html__('None', 'elementor-post-info-custom-separators'),
                'custom' => esc_html__('Custom', 'elementor-post-info-custom-separators'),
            ],
            'condition' => [
                'type' => 'terms',
            ],
        ];

        $custom_separator_field = [
            'name'        => 'elementor_pics_custom_terms_separator',
            'label'       => esc_html__('Custom Separator', 'elementor-post-info-custom-separators'),
            'type'        => Controls_Manager::TEXT,
            'default'     => '',
            'placeholder' => ' · ',
            'condition'   => [
                'type'                            => 'terms',
                'elementor_pics_terms_separator' => 'custom',
            ],
        ];

        $updated_fields = [];
        $fields_inserted = false;

        foreach ($control_data['fields'] as $field) {
            $updated_fields[] = $field;

            /**
             * Insert the new fields immediately after the Type dropdown.
             */
            if (isset($field['name']) && 'type' === $field['name']) {
                $updated_fields[] = $terms_separator_field;
                $updated_fields[] = $custom_separator_field;
                $fields_inserted = true;
            }
        }

        /**
         * Fallback: if Elementor changes the internal field name in the future,
         * append the controls instead of failing silently.
         */
        if (! $fields_inserted) {
            $updated_fields[] = $terms_separator_field;
            $updated_fields[] = $custom_separator_field;
        }

        $control_data['fields'] = $updated_fields;

        $element->update_control('icon_list', $control_data);
    },
    10
);

/**
 * Convert a separator setting into safe frontend HTML.
 *
 * @param array<string, mixed> $item Elementor Post Info repeater item.
 *
 * @return string
 */
function elementor_pics_get_terms_separator(array $item): string
{
    $separator = $item['elementor_pics_terms_separator'] ?? 'comma';

    return match ($separator) {
        'br'     => '<br>',
        'slash'  => ' / ',
        'pipe'   => ' | ',
        'space'  => ' ',
        'none'   => '',
        'custom' => wp_kses(
            $item['elementor_pics_custom_terms_separator'] ?? '',
            [
                'br'   => [],
                'span' => [
                    'class' => [],
                ],
            ]
        ),
        default  => ', ',
    };
}

/**
 * Replace Elementor's default comma separator between rendered term items.
 *
 * Supports both linked and unlinked term output:
 *
 * Linked:
 * <a class="elementor-post-info__terms-list-item">Term One</a>, <a ...>Term Two</a>
 *
 * Unlinked:
 * <span class="elementor-post-info__terms-list-item">Term One</span>, <span ...>Term Two</span>
 */
add_filter(
    'elementor/widget/render_content',
    function (string $content, Widget_Base $widget): string {
        if ('post-info' !== $widget->get_name()) {
            return $content;
        }

        $settings = $widget->get_settings_for_display();

        if (empty($settings['icon_list']) || ! is_array($settings['icon_list'])) {
            return $content;
        }

        $term_items = array_values(
            array_filter(
                $settings['icon_list'],
                static function ($item): bool {
                    return isset($item['type']) && 'terms' === $item['type'];
                }
            )
        );

        if (empty($term_items)) {
            return $content;
        }

        /**
         * Use the first Terms item separator.
         *
         * This is intentionally simple and reliable. It avoids matching the outer
         * terms-list wrapper, because unlinked terms are nested spans and wrapper
         * regex can stop too early.
         */
        $separator = elementor_pics_get_terms_separator($term_items[0]);

        if (', ' === $separator) {
            return $content;
        }

        /**
         * Replace commas only when they appear between two term items.
         *
         * This handles both:
         * </a>, <a class="elementor-post-info__terms-list-item">
         * </span>, <span class="elementor-post-info__terms-list-item">
         */
        $updated_content = preg_replace(
            '/(<\/(?:a|span)>)\s*,\s*(<(?:a|span)\b[^>]*class="[^"]*\belementor-post-info__terms-list-item\b[^"]*"[^>]*>)/is',
            '$1' . $separator . '$2',
            $content
        );

        return is_string($updated_content) ? $updated_content : $content;
    },
    20,
    2
);
