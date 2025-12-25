<?php

/**
 * Theme Options
 * @package dyat
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit(); // exit if access directly
}
// Control core classes for avoid errors
if (class_exists('CSF')) {

    $allowed_html = dyat()->kses_allowed_html(array('mark'));
    $prefix = 'dyat';
    // Create options
    CSF::createOptions($prefix . '_theme_options', array(
        'menu_title' => esc_html__('Theme Options', 'dyat'),
        'menu_slug' => 'dyat_theme_options',
        'menu_parent' => 'dyat_theme_options',
        'menu_type' => 'submenu',
        'footer_credit' => ' ',
        'menu_icon' => 'fa fa-filter',
        'show_footer' => false,
        'enqueue_webfont' => false,
        'show_search' => true,
        'show_reset_all' => true,
        'show_reset_section' => true,
        'show_all_options' => false,
        'theme' => 'dark',
        'framework_title' => dyat()->get_theme_info('name')
    ));

    /*-------------------------------------------------------
        ** General  Options
    --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('General', 'dyat'),
        'id' => 'general_options',
        'icon' => 'fas fa-cogs',
    ));
    /* Preloader */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Preloader & SVG Enable', 'dyat'),
        'id' => 'theme_general_preloader_options',
        'icon' => 'fa fa-spinner',
        'parent' => 'general_options',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Preloader Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'preloader_enable',
                'title' => esc_html__('Preloader', 'dyat'),
                'type' => 'switcher',
                'desc' => wp_kses(__('you can set <mark>Yes / No</mark> to enable/disable preloader', 'dyat'), $allowed_html),
                'default' => true,
            ),
            array(
                'id' => 'preloader_bg_color',
                'title' => esc_html__('Background Color', 'dyat'),
                'type' => 'color',
                'desc' => wp_kses(__('you can set <mark>overlay color</mark> for preloader background image', 'dyat'), $allowed_html),
                'dependency' => array('preloader_enable', '==', 'true')
            ),
            array(
                'id' => 'enable_svg_upload',
                'type' => 'switcher',
                'title' => esc_html__('Enable Svg Upload ?', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable svg upload you can set ( YES / NO )', 'dyat'),
                'default' => false,
            ),
        )
    ));

    /*-------------------------------------------------------
           ** Typography  Options
    --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'typography',
        'title' => esc_html__('Typography', 'dyat'),
        'icon' => 'fas fa-text-height',
        'parent' => 'general_options',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Body Font Options', 'dyat') . '</h3>',
            ),
            array(
                'type' => 'typography',
                'title' => esc_html__('Typography', 'dyat'),
                'id' => '_body_font',
                'default' => array(
                    'font-family' => 'Inter',
                    'font-size' => '16',
                    'line-height' => '26',
                    'unit' => 'px',
                    'type' => 'google',
                ),
                'color' => false,
                'subset' => false,
                'text_align' => false,
                'text_transform' => false,
                'letter_spacing' => false,
                'line_height' => false,
                'desc' => wp_kses(__('you can set <mark>font</mark> for all html tags (if not use different heading font)', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'body_font_variant',
                'type' => 'select',
                'title' => esc_html__('Load Font Variant', 'dyat'),
                'multiple' => true,
                'chosen' => true,
                'options' => array(
                    '400' => esc_html__('Regular 400', 'dyat'),
                    '500' => esc_html__('Medium 500', 'dyat'),
                    '600' => esc_html__('Semi Bold 600', 'dyat'),
                    '700' => esc_html__('Bold 700', 'dyat'),
                    '800' => esc_html__('Extra Bold 800', 'dyat'),
                ),
                'default' => array('400', '500', '600', '700')
            ),
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Heading Font Options', 'dyat') . '</h3>',
            ),
            array(
                'type' => 'switcher',
                'id' => 'heading_font_enable',
                'title' => esc_html__('Heading Font', 'dyat'),
                'desc' => wp_kses(__('you can set <mark>yes</mark> to select different heading font', 'dyat'), $allowed_html),
                'default' => true
            ),
            array(
                'type' => 'typography',
                'title' => esc_html__('Typography', 'dyat'),
                'id' => 'heading_font',
                'default' => array(
                    'font-family' => 'Inter',
                    'type' => 'google',
                ),
                'color' => false,
                'subset' => false,
                'text_align' => false,
                'text_transform' => false,
                'letter_spacing' => false,
                'font_size' => false,
                'line_height' => false,
                'desc' => wp_kses(__('you can set <mark>font</mark> for  for heading tag .eg: h1,h2mh3,h4,h5,h6', 'dyat'), $allowed_html),
                'dependency' => array('heading_font_enable', '==', 'true')
            ),
            array(
                'id' => 'heading_font_variant',
                'type' => 'select',
                'title' => esc_html__('Load Font Variant', 'dyat'),
                'multiple' => true,
                'chosen' => true,
                'options' => array(
                    '300' => esc_html__('Light 300', 'dyat'),
                    '400' => esc_html__('Regular 400', 'dyat'),
                    '500' => esc_html__('Medium 500', 'dyat'),
                    '600' => esc_html__('Semi Bold 600', 'dyat'),
                    '700' => esc_html__('Bold 700', 'dyat'),
                    '800' => esc_html__('Extra Bold 800', 'dyat'),
                ),
                'default' => array('400', '500', '600', '700'),
                'dependency' => array('heading_font_enable', '==', 'true')
            ),
        )
    ));

    /* Preloader */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Back To Top', 'dyat'),
        'id' => 'theme_general_back_top_options',
        'icon' => 'fa fa-arrow-up',
        'parent' => 'general_options',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Back Top Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'back_top_enable',
                'title' => esc_html__('Back Top', 'dyat'),
                'type' => 'switcher',
                'desc' => wp_kses(__('you can set <mark>Yes / No</mark> to show/hide back to top', 'dyat'), $allowed_html),
                'default' => true,
            ),
            array(
                'id' => 'back_top_icon',
                'title' => esc_html__('Back Top Icon', 'dyat'),
                'type' => 'icon',
                'default' => 'fa fa-angle-up',
                'desc' => wp_kses(__('you can set <mark>icon</mark> for back to top.', 'dyat'), $allowed_html),
                'dependency' => array('back_top_enable', '==', 'true')
            ),
        )
    ));

    /* Preloader */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('sitebar', 'dyat'),
        'id' => 'theme_general_sitebar_options',
        'icon' => 'fa fa-arrow-up',
        'parent' => 'general_options',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Sitebar Option', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'sitebar_logo',
                'type' => 'media',
                'title' => esc_html__('Sitebar Logo', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'sitebar_content_1',
                'type' => 'text',
                'title' => esc_html__('Sitebar content', 'dyat'),
                'default' => esc_html__('We understand better that enim ad minim veniam, consectetur adipis cing elit, sed do', 'dyat'),
            ),
            array(
                'id' => 'sitebar_content_2',
                'type' => 'text',
                'title' => esc_html__('Sitebar content', 'dyat'),
                'default' => esc_html__('We understand better that enim ad minim veniam, consectetur adipi scing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'dyat'),
            ),
            array(
                'id' => 'sitebar_address',
                'type' => 'text',
                'title' => esc_html__('Sitebar Address', 'dyat'),
                'default' => esc_html__('Lavaca Street, Suite 2000', 'dyat'),
            ),
            array(
                'id' => 'sitebar_email',
                'type' => 'text',
                'title' => esc_html__('Sitebar email', 'dyat'),
                'default' => esc_html__('email@evha.com', 'dyat'),
            ),
            array(
                'id' => 'sitebar_email_2',
                'type' => 'text',
                'title' => esc_html__('Sitebar email 2', 'dyat'),
                'default' => esc_html__('email@evha.com', 'dyat'),
            ),
            array(
                'id' => 'sitebar_phone',
                'type' => 'text',
                'title' => esc_html__('Sitebar phone', 'dyat'),
                'default' => esc_html__('(+880) 172570051', 'dyat'),
            ),
            array(
                'id' => 'sitebar_phone_2',
                'type' => 'text',
                'title' => esc_html__('Sitebar phone 2', 'dyat'),
                'default' => esc_html__('(+880) 172570051', 'dyat'),
            ),
            array(
                'id' => 'sitebar_facebook',
                'type' => 'text',
                'title' => esc_html__('Sitebar facebook url', 'dyat'),
                'default' => esc_html__('#', 'dyat'),
            ),
            array(
                'id' => 'sitebar_twitter',
                'type' => 'text',
                'title' => esc_html__('Sitebar twitter url', 'dyat'),
                'default' => esc_html__('#', 'dyat'),
            ),
            array(
                'id' => 'sitebar_instagram',
                'type' => 'text',
                'title' => esc_html__('Sitebar instagram', 'dyat'),
                'default' => esc_html__('#', 'dyat'),
            ),
            array(
                'id' => 'sitebar_linkedin',
                'type' => 'text',
                'title' => esc_html__('Sitebar linkedin', 'dyat'),
                'default' => esc_html__('#', 'dyat'),
            ),
            array(
                'id' => 'sitebar_gallery',
                'type' => 'gallery',
                'title' => esc_html__('Sitebar Gallery', 'dyat'),
            ),
        )
    ));

    /*----------------------------------
        Header & Footer Style
    -----------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Set Header & Footer Type', 'dyat'),
        'id' => 'header_footer_style_options',
        'icon' => 'eicon-banner',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => esc_html__('Global Header Style', 'dyat'),
            ),
            array(
                'id' => 'navbar_type',
                'title' => esc_html__('Navbar Type', 'dyat'),
                'type' => 'image_select',
                'options' => array(
                    '' => DYAT_THEME_SETTINGS_IMAGES . '/header/01.png',
                    'style-01' => DYAT_THEME_SETTINGS_IMAGES . '/header/02.png'
                ),
                'default' => '',
                'desc' => wp_kses(__('you can set <mark>navbar type</mark> it will show in every page except you select specific navbar type form page settings.', 'dyat'), $allowed_html),
            ),
            array(
                'type' => 'subheading',
                'content' => esc_html__('Global Footer Style', 'dyat'),
            ),
            array(
                'id' => 'footer_type',
                'title' => esc_html__('Footer Type', 'dyat'),
                'type' => 'image_select',
                'options' => array(
                    '' => DYAT_THEME_SETTINGS_IMAGES . '/footer/01.png',
                    'style-01' => DYAT_THEME_SETTINGS_IMAGES . '/footer/02.png'
                ),
                'default' => '',
                'desc' => wp_kses(__('you can set <mark>footer type</mark> it will show in every page except you select specific navbar type form page settings.', 'dyat'), $allowed_html),
            ),
        )
    ));

    /* Breadcrumb */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Breadcrumb', 'dyat'),
        'id' => 'breadcrumb_options',
        'icon' => ' eicon-product-breadcrumbs',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Breadcrumb Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'breadcrumb_enable',
                'title' => esc_html__('Breadcrumb', 'dyat'),
                'type' => 'switcher',
                'desc' => wp_kses(__('you can set <mark>Yes / No</mark> to show/hide breadcrumb', 'dyat'), $allowed_html),
                'default' => true,
            ),
            array(
                'id' => 'breadcrumb_bg',
                'title' => esc_html__('Background Image', 'dyat'),
                'type' => 'background',
                'desc' => wp_kses(__('you can set <mark>background</mark> for breadcrumb', 'dyat'), $allowed_html),
                'default' => array(
                    'background-size' => 'cover',
                    'background-position' => 'center bottom',
                    'background-repeat' => 'no-repeat',
                ),
                'background_color' => false,
                'dependency' => array('breadcrumb_enable', '==', 'true')
            ),
            array(
                'id' => 'breadcrumb_bg_color',
                'title' => esc_html__('Breadcrumb Background Color', 'dyat'),
                'type' => 'color',
                'default' => 'rgba(232,0,0, 0.6);',
                'desc' => wp_kses(__('you can set <mark>overlay color</mark> for Breadcrumb background image', 'dyat'), $allowed_html),
                'dependency' => array('breadcrumb_enable', '==', 'true')
            ),
        )
    ));


    /*-------------------------------------------------------
       ** Entire Site Header  Options
   --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'headers_settings',
        'title' => esc_html__('Headers', 'dyat'),
        'icon' => 'fa fa-home'
    ));

    /* Header Style 01 */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Header One', 'dyat'),
        'id' => 'theme_header_one_options',
        'icon' => 'fa fa-image',
        'parent' => 'headers_settings',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Logo Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'header_one_logo',
                'type' => 'media',
                'title' => esc_html__('Logo', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'header_btn_image',
                'type' => 'media',
                'title' => esc_html__('Header button Image', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> Button image</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'header_btn_text',
                'type' => 'text',
                'title' => esc_html__('Header button Text', 'dyat'),
                'default' => 'connect'
            ),
            array(
                'id' => 'header_btn_url',
                'type' => 'text',
                'title' => esc_html__('Header button url', 'dyat'),
                'default' => '#'
            ),
            array(
                'id' => 'header_toogle_content',
                'type' => 'repeater',
                'title' => esc_html__('Header Sidebar Content', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_sidebar_content',
                        'type' => 'text',
                        'title' => esc_html__('Sidebar Content', 'dyat'),
                        'default' => 'we understand better that enim ad minim veniam, consectetur adipiscing enim ad minim elit,'
                    ),
                )
            ),
            array(
                'id' => 'header_contact_title',
                'type' => 'text',
                'title' => esc_html__('Sidebar Contact Title', 'dyat'),
                'default' => 'contact us'
            ),
            array(
                'id' => 'header_contact_us',
                'type' => 'repeater',
                'title' => esc_html__('Header Contact Us', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_contact_icon',
                        'type' => 'icon',
                        'title' => esc_html__('Sidebar Contact Icon', 'dyat'),
                    ),
                    array(
                        'id' => 'header_contact_content',
                        'type' => 'text',
                        'title' => esc_html__('Sidebar Contact Content', 'dyat'),
                        'default' => 'lavaca street, suite 2000'
                    ),
                )
            ),
            array(
                'id' => 'header_social_repeater',
                'type' => 'repeater',
                'title' => esc_html__('Social Repeater', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_social_icon',
                        'type' => 'icon',
                        'title' => esc_html__('Icon', 'dyat'),
                    ),
                    array(
                        'id' => 'header_social_url',
                        'type' => 'text',
                        'title' => esc_html__('Info URL', 'dyat'),
                        'default' => '#'
                    ),
                )
            ),
            array(
                'id' => 'header_search_enable',
                'type' => 'switcher',
                'title' => esc_html__('Enable search', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable search ( YES / NO )', 'dyat'),
                'default' => true,
            ),
        )
    ));

    /* Header Style 02 */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Header Two', 'dyat'),
        'id' => 'theme_header_two_options',
        'icon' => 'fa fa-image',
        'parent' => 'headers_settings',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Navbar Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'header_two_logo',
                'type' => 'media',
                'title' => esc_html__('Logo', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'header_btn_image',
                'type' => 'media',
                'title' => esc_html__('Header button Image', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> Button image</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'header_btn_text',
                'type' => 'text',
                'title' => esc_html__('Header button Text', 'dyat'),
                'default' => 'connect'
            ),
            array(
                'id' => 'header_btn_url',
                'type' => 'text',
                'title' => esc_html__('Header button url', 'dyat'),
                'default' => '#'
            ),
            array(
                'id' => 'header_toogle_content',
                'type' => 'repeater',
                'title' => esc_html__('Header Sidebar Content', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_sidebar_content',
                        'type' => 'text',
                        'title' => esc_html__('Sidebar Content', 'dyat'),
                        'default' => 'we understand better that enim ad minim veniam, consectetur adipiscing enim ad minim elit,'
                    ),
                )
            ),
            array(
                'id' => 'header_contact_title',
                'type' => 'text',
                'title' => esc_html__('Sidebar Contact Title', 'dyat'),
                'default' => 'contact us'
            ),
            array(
                'id' => 'header_contact_us',
                'type' => 'repeater',
                'title' => esc_html__('Header Contact Us', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_contact_icon',
                        'type' => 'icon',
                        'title' => esc_html__('Sidebar Contact Icon', 'dyat'),
                    ),
                    array(
                        'id' => 'header_contact_content',
                        'type' => 'text',
                        'title' => esc_html__('Sidebar Contact Content', 'dyat'),
                        'default' => 'lavaca street, suite 2000'
                    ),
                )
            ),
            array(
                'id' => 'header_social_repeater',
                'type' => 'repeater',
                'title' => esc_html__('Social Repeater', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_social_icon',
                        'type' => 'icon',
                        'title' => esc_html__('Icon', 'dyat'),
                    ),
                    array(
                        'id' => 'header_social_url',
                        'type' => 'text',
                        'title' => esc_html__('Info URL', 'dyat'),
                        'default' => '#'
                    ),
                )
            ),
            array(
                'id' => 'header_search_enable',
                'type' => 'switcher',
                'title' => esc_html__('Enable search', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable search ( YES / NO )', 'dyat'),
                'default' => true,
            ),
        )
    ));

    /* Header Style 03 */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Header Three', 'dyat'),
        'id' => 'theme_header_three_options',
        'icon' => 'fa fa-image',
        'parent' => 'headers_settings',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Navbar Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'header_three_logo',
                'type' => 'media',
                'title' => esc_html__('Logo', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'header_three_search_enable',
                'type' => 'switcher',
                'title' => esc_html__('Enable search', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable search ( YES / NO )', 'dyat'),
                'default' => true,
            ),
            array(
                'id' => 'header_three_rightbar_enable',
                'type' => 'switcher',
                'title' => esc_html__('Enable Right bar', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable Right bar ( YES / NO )', 'dyat'),
                'default' => true,
            ),
            array(
                'id' => 'header_three_social_repeater',
                'type' => 'repeater',
                'title' => esc_html__('Social Repeater', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_three_social_icon',
                        'type' => 'icon',
                        'title' => esc_html__('Icon', 'dyat'),
                    ),
                    array(
                        'id' => 'header_three_social_url',
                        'type' => 'text',
                        'title' => esc_html__('Info URL', 'dyat'),
                        'default' => '#'
                    ),
                )
            ),
        )
    ));

    /* Header Style 04 */
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Header Four', 'dyat'),
        'id' => 'theme_four_three_options',
        'icon' => 'fa fa-image',
        'parent' => 'headers_settings',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Topbar Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'header_four_phone_number',
                'type' => 'text',
                'title' => esc_html__('Phone Number', 'dyat'),
                'default' => esc_html__('(629) 555-0129', 'dyat'),
            ),
            array(
                'id' => 'header_four_email',
                'type' => 'text',
                'title' => esc_html__('Email', 'dyat'),
                'default' => esc_html__('info@example.com', 'dyat'),
            ),
            array(
                'id' => 'header_four_location',
                'type' => 'text',
                'title' => esc_html__('Location', 'dyat'),
                'default' => esc_html__('6391 Elgin St. Celina, 10299', 'dyat'),
            ),
            array(
                'id' => 'header_four_social_repeater',
                'type' => 'repeater',
                'title' => esc_html__('Social Repeater', 'dyat'),
                'fields' => array(
                    array(
                        'id' => 'header_four_social_icon',
                        'type' => 'icon',
                        'title' => esc_html__('Icon', 'dyat'),
                    ),
                    array(
                        'id' => 'header_four_social_url',
                        'type' => 'text',
                        'title' => esc_html__('Info URL', 'dyat'),
                        'default' => '#'
                    ),
                )
            ),
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Navbar Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'header_four_logo',
                'type' => 'media',
                'title' => esc_html__('Logo', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'header_four_search_enable',
                'type' => 'switcher',
                'title' => esc_html__('Enable search', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable search ( YES / NO )', 'dyat'),
                'default' => true,
            ),
            array(
                'id' => 'header_four_rightbar_enable',
                'type' => 'switcher',
                'title' => esc_html__('Enable Right bar', 'dyat'),
                'desc' => esc_html__('If you want to enable or disable Right bar ( YES / NO )', 'dyat'),
                'default' => true,
            ),
        )
    ));

    /*-------------------------------------------------------
           ** Footer  Options
    --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'title' => esc_html__('Footer', 'dyat'),
        'id' => 'footer_options',
        'icon' => ' eicon-footer',
    ));
    CSF::createSection($prefix . '_theme_options', array(
        'parent' => 'footer_options',
        'id' => 'footer_general_options',
        'title' => esc_html__('Footer One', 'dyat'),
        'icon' => 'fa fa-list-ul',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Footer Settings One', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'footer_one_bg_image',
                'type' => 'media',
                'title' => esc_html__('Footer Background Image', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> background image</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Footer Copyright Area Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'copyright_text',
                'title' => esc_html__('Copyright Area Text', 'dyat'),
                'type' => 'textarea',
                'desc' => wp_kses(__('use  <mark>{copy}</mark> for copyright symbol, use <mark>{year}</mark> for current year, ', 'dyat'), $allowed_html)
            ),
            array(
                'id' => 'footer_payment_image',
                'type' => 'media',
                'title' => esc_html__('Footer Payment Image', 'dyat'),
                'library' => 'image',
            ),
        )
    ));

    CSF::createSection($prefix . '_theme_options', array(
        'parent' => 'footer_options',
        'id' => 'footer_two_options',
        'title' => esc_html__('Footer Two', 'dyat'),
        'icon' => 'fa fa-list-ul',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Footer Top Settings', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'footer_two_bg_image',
                'type' => 'media',
                'title' => esc_html__('Footer Background Image', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> background image</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'footer_two_logo',
                'type' => 'media',
                'title' => esc_html__('Logo', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> logo</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'id' => 'footer_phone',
                'title' => esc_html__('Phone Number', 'dyat'),
                'type' => 'text',
            ),
            array(
                'id' => 'footer_email',
                'title' => esc_html__('Email Address', 'dyat'),
                'type' => 'text',
            ),
            array(
                'id' => 'footer_two_menu_image',
                'type' => 'media',
                'title' => esc_html__('Footer Menu Image', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> Menu image</mark> here it will overwrite customizer uploaded image', 'dyat'), $allowed_html),
            ),
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Footer Copyright Area Options', 'dyat') . '</h3>'
            ),
            
            array(
                'id' => 'footer_two_copyright_text',
                'title' => esc_html__('Footer Two Copyright Area Text', 'dyat'),
                'type' => 'textarea',
                'desc' => wp_kses(__('use  <mark>{copy}</mark> for copyright symbol, use <mark>{year}</mark> for current year, ', 'dyat'), $allowed_html)
            ),
            
        )
    ));

    CSF::createSection($prefix . '_theme_options', array(
        'parent' => 'footer_options',
        'id' => 'footer_three_options',
        'title' => esc_html__('Footer Three', 'dyat'),
        'icon' => 'fa fa-list-ul',
        'fields' => array(
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Footer Top Settings', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'footer_three_bg_image',
                'type' => 'media',
                'title' => esc_html__('Footer Background Image', 'dyat'),
                'library' => 'image',
                'desc' => wp_kses(__('you can upload <mark> background image</mark> here it will overwrite customizer uploaded logo', 'dyat'), $allowed_html),
            ),
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('Footer Copyright Area Options', 'dyat') . '</h3>'
            ),
            array(
                'id' => 'footer_three_copyright_text',
                'title' => esc_html__('Footer Two Copyright Area Text', 'dyat'),
                'type' => 'textarea',
                'desc' => wp_kses(__('use  <mark>{copy}</mark> for copyright symbol, use <mark>{year}</mark> for current year, ', 'dyat'), $allowed_html)
            )
        )
    ));
    
    /*-------------------------------------------------------
          ** Blog  Options
    --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'blog_settings',
        'title' => esc_html__('Blog Settings', 'dyat'),
        'icon' => 'fa fa-book'
    ));
    CSF::createSection($prefix . '_theme_options', array(
        'parent' => 'blog_settings',
        'id' => 'blog_post_options',
        'title' => esc_html__('Blog Post', 'dyat'),
        'icon' => 'fa fa-list-ul',
        'fields' => Dyat_Group_Fields::post_meta('blog_post', esc_html__('Blog Page', 'dyat'))
    ));
    CSF::createSection($prefix . '_theme_options', array(
        'parent' => 'blog_settings',
        'id' => 'blog_single_post_options',
        'title' => esc_html__('Single Post', 'dyat'),
        'icon' => 'fa fa-list-alt',
        'fields' => Dyat_Group_Fields::post_meta('blog_single_post', esc_html__('Blog Single Page', 'dyat'))
    ));

    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'shop_settings',
        'title' => esc_html__('Shop Settings', 'dyat'),
        'icon' => 'fas fa-shopping-basket',
    ));
    /*  Product page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'product_shop_page',
        'title' => esc_html__('Product Page', 'dyat'),
        'parent' => 'shop_settings',
        'icon' => 'fas fa-shopping-basket',
        'fields' => Dyat_Group_Fields::page_layout_options(esc_html__('Product Shop Page', 'dyat'), 'product_shop')
    ));
    /*  Product single page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'product_shop_single_page',
        'title' => esc_html__('Product Single Page', 'dyat'),
        'parent' => 'shop_settings',
        'icon' => 'fas fa-shopping-basket',
        'fields' => array(
            array(
                'id' => 'product_shop_single_page_bg_color',
                'type' => 'color',
                'title' => esc_html__('Page Background Color', 'dyat'),
            ),
            array(
                'id' => 'product_shop_single_page_spacing_top',
                'title' => esc_html__('Page Spacing Top', 'dyat'),
                'type' => 'slider',
                'desc' => wp_kses(__('you can set <mark>Padding Top</mark> for page content area.', 'dyat'), $allowed_html),
                'min' => 0,
                'max' => 500,
                'step' => 1,
                'unit' => 'px',
                'default' => 120,
            ),
            array(
                'id' => 'product_shop_single_page_spacing_bottom',
                'title' => esc_html__('Page Spacing Bottom', 'dyat'),
                'type' => 'slider',
                'desc' => wp_kses(__('you can set <mark>Padding Bottom</mark> for page content area.', 'dyat'), $allowed_html),
                'min' => 0,
                'max' => 500,
                'step' => 1,
                'unit' => 'px',
                'default' => 100,
            ),
        ),
    ));

    /*-------------------------------------------------------
          ** Pages & templates Options
   --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'pages_and_template',
        'title' => esc_html__('Pages Settings', 'dyat'),
        'icon' => 'fa fa-files-o'
    ));
    /*  404 page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => '404_page',
        'title' => esc_html__('404 Page', 'dyat'),
        'parent' => 'pages_and_template',
        'icon' => 'fa fa-exclamation-triangle',
        'fields' => array(
            array(
                'id' => 'error_bg_switch',
                'title' => esc_html__('404 Image Enable', 'dyat'),
                'type' => 'switcher',
                'desc' => wp_kses(__('you can set <mark>Yes / No</mark> to show/hide breadcrumb', 'dyat'), $allowed_html),
                'default' => true,
            ),
            array(
                'id' => 'error_bg',
                'title' => esc_html__('404 Image', 'dyat'),
                'type' => 'media',
                'desc' => wp_kses(__('you can set <mark>background</mark> for breadcrumb', 'dyat'), $allowed_html),
                'dependency' => array('error_bg_switch', '==', 'true')
            ),
            array(
                'type' => 'subheading',
                'content' => '<h3>' . esc_html__('404 Page Options', 'dyat') . '</h3>',
            ),
            array(
                'id' => '404_bg_color',
                'type' => 'color',
                'title' => esc_html__('Page Background Color', 'dyat')
            ),
            array(
                'id' => '404_title',
                'title' => esc_html__('Title', 'dyat'),
                'type' => 'text',
                'info' => wp_kses(__('you can change <mark>title</mark> of 404 page', 'dyat'), $allowed_html),
                'attributes' => array('placeholder' => esc_html__('Sorry! The Page Not Found', 'dyat'))
            ),
            array(
                'id' => '404_subtitle',
                'title' => esc_html__('Sub Title', 'dyat'),
                'type' => 'text',
                'info' => wp_kses(__('Page Not Found', 'dyat'), $allowed_html),
                'attributes' => array('placeholder' => esc_html__('Sorry! The Page Not Found', 'dyat'))
            ),
            array(
                'id' => '404_paragraph',
                'title' => esc_html__('Paragraph', 'dyat'),
                'type' => 'textarea',
                'info' => wp_kses(__('you can change <mark>paragraph</mark> of 404 page', 'dyat'), $allowed_html),
                'attributes' => array('placeholder' => esc_html__('Oops! The page you are looking for does not exit. it might been moved or deleted.', 'dyat'))
            ),
            array(
                'id' => '404_button_text',
                'title' => esc_html__('Button Text', 'dyat'),
                'type' => 'text',
                'info' => wp_kses(__('you can change <mark>button text</mark> of 404 page', 'dyat'), $allowed_html),
                'attributes' => array('placeholder' => esc_html__('back to home', 'dyat'))
            ),
            array(
                'id' => '404_spacing_top',
                'title' => esc_html__('Page Spacing Top', 'dyat'),
                'type' => 'slider',
                'desc' => wp_kses(__('you can set <mark>Padding Top</mark> for page content area.', 'dyat'), $allowed_html),
                'min' => 0,
                'max' => 500,
                'step' => 1,
                'unit' => 'px',
                'default' => 120,
            ),
            array(
                'id' => '404_spacing_bottom',
                'title' => esc_html__('Page Spacing Bottom', 'dyat'),
                'type' => 'slider',
                'desc' => wp_kses(__('you can set <mark>Padding Bottom</mark> for page content area.', 'dyat'), $allowed_html),
                'min' => 0,
                'max' => 500,
                'step' => 1,
                'unit' => 'px',
                'default' => 120,
            ),
        )
    ));

    /*  blog page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'blog_page',
        'title' => esc_html__('Blog Page', 'dyat'),
        'parent' => 'pages_and_template',
        'icon' => 'fa fa-indent',
        'fields' => Dyat_Group_Fields::page_layout_options(esc_html__('Blog', 'dyat'), 'blog')
    ));
    /*  blog single page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'blog_single_page',
        'title' => esc_html__('Blog Single Page', 'dyat'),
        'parent' => 'pages_and_template',
        'icon' => 'fa fa-indent',
        'fields' => Dyat_Group_Fields::page_layout_options(esc_html__('Blog Single', 'dyat'), 'blog_single')
    ));
    /*  archive page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'archive_page',
        'title' => esc_html__('Archive Page', 'dyat'),
        'parent' => 'pages_and_template',
        'icon' => 'fa fa-archive',
        'fields' => Dyat_Group_Fields::page_layout_options(esc_html__('Archive', 'dyat'), 'archive')
    ));
    /*  search page options */
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'search_page',
        'title' => esc_html__('Search Page', 'dyat'),
        'parent' => 'pages_and_template',
        'icon' => 'fa fa-search',
        'fields' => Dyat_Group_Fields::page_layout_options(esc_html__('Search', 'dyat'), 'search')
    ));

    /*-------------------------------------------------------
           ** Backup  Options
    --------------------------------------------------------*/
    CSF::createSection($prefix . '_theme_options', array(
        'id' => 'backup',
        'title' => esc_html__('Import / Export', 'dyat'),
        'icon' => 'eicon-export-kit',
        'fields' => array(
            array(
                'type' => 'notice',
                'style' => 'warning',
                'content' => esc_html__('You can save your current options. Download a Backup and Import.', 'dyat'),
            ),
            array(
                'type' => 'backup',
                'title' => esc_html__('Backup & Import', 'dyat')
            )
        )
    ));
}
