<?php
/**
 * Plugin Name:       Show Other Pages
 * Description:       Выводит содержимое других страниц через шорткоды [show-page] и [show-pages]
 * Version:           0.2
 * Author:            Andrey Chigisheff
 * License:           GPL-2.0-or-later
 * Text Domain:       show-other-pages
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Основная функция шорткода
 */
function sop_shortcode($atts) {
    $atts = shortcode_atts([
        'id'      => 0,
        'slug'    => '',
        'ids'     => '',           // "12,34,56"
        'slugs'   => '',           // "kontakty,team,faq"
        'title'   => 'yes',        // 'yes' / 'no'
        'excerpt' => 'no',         // 'yes' / 'no'
        'more'    => 'no',         // 'yes' — показывать "Читать далее"
    ], $atts, 'show-page');

    $output = '';

    // Подготовка списка ID
    $page_ids = [];

    if ($atts['id']) {
        $page_ids[] = intval($atts['id']);
    } elseif ($atts['slug']) {
        $page = get_page_by_path(trim($atts['slug']));
        if ($page) {
            $page_ids[] = $page->ID;
        }
    } elseif ($atts['ids']) {
        $page_ids = array_map('intval', array_filter(explode(',', $atts['ids'])));
    } elseif ($atts['slugs']) {
        $slugs = array_map('trim', explode(',', $atts['slugs']));
        foreach ($slugs as $slug) {
            $page = get_page_by_path($slug);
            if ($page) {
                $page_ids[] = $page->ID;
            }
        }
    }

    if (empty($page_ids)) {
        return '<!-- Show Other Pages: не указаны id/slug/ids/slugs -->';
    }

    $args = [
        'post_type'      => 'page',
        'post__in'       => $page_ids,
        'post_status'    => 'publish',
        'orderby'        => 'post__in', // сохраняем порядок из атрибута
        'posts_per_page' => -1,
    ];

    $pages = get_posts($args);

    foreach ($pages as $page) {
        $output .= sop_render_single_page($page, $atts);
    }

    return $output;
}

add_shortcode('show-page', 'sop_shortcode');
add_shortcode('show-pages', 'sop_shortcode');

/**
 * Вывод одной страницы
 */
function sop_render_single_page($page, $atts) {
    $show_title   = $atts['title'] === 'yes';
    $use_excerpt  = $atts['excerpt'] === 'yes';
    $show_more    = $atts['more'] === 'yes';

    $content = '';

    if ($show_title) {
        $content .= '<h2 class="sop-page-title">' . esc_html(get_the_title($page)) . '</h2>';
    }

    if ($use_excerpt) {
        $text = get_the_excerpt($page);
        $content .= '<div class="sop-page-excerpt">' . wp_kses_post($text) . '</div>';

        if ($show_more) {
            $content .= '<p><a href="' . esc_url(get_permalink($page)) . '" class="sop-read-more">Читать далее →</a></p>';
        }
    } else {
        $content_raw = apply_filters('the_content', $page->post_content);
        $content .= '<div class="sop-page-content">' . $content_raw . '</div>';
    }

    return '<div class="sop-page-block" data-page-id="' . esc_attr($page->ID) . '">' 
         . $content 
         . '</div>';
}