<?php
/**
 * Theme Metabox Options
 * @package dyat
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit(); // exit if access directly
}

if (class_exists('CSF')) {

    $allowed_html = dyat()->kses_allowed_html(array('mark'));

    $prefix = 'dyat';

    /*-------------------------------------
        Post Format Options
    -------------------------------------*/
    CSF::createMetabox($prefix . '_post_video_options', array(
        'title' => esc_html__('Video Post Format Options', 'dyat'),
        'post_type' => 'post',
        'post_formats' => 'video'
    ));
    CSF::createSection($prefix . '_post_video_options', array(
        'fields' => array(
            array(
                'id' => 'video_url',
                'type' => 'text',
                'title' => esc_html__('Enter Video URL', 'dyat'),
                'desc' => wp_kses(__('enter <mark>video url</mark> to show in frontend', 'dyat'), $allowed_html)
            )
        )
    ));
    CSF::createMetabox($prefix . '_post_gallery_options', array(
        'title' => esc_html__('Gallery Post Format Options', 'dyat'),
        'post_type' => 'post',
        'post_formats' => 'gallery'
    ));
    CSF::createSection($prefix . '_post_gallery_options', array(
        'fields' => array(
            array(
                'id' => 'gallery_images',
                'type' => 'gallery',
                'title' => esc_html__('Select Gallery Photos', 'dyat'),
                'desc' => wp_kses(__('select <mark>gallery photos</mark> to show in frontend', 'dyat'), $allowed_html)
            )
        )
    ));

    /*-------------------------------------
      Page Container Options
    -------------------------------------*/
    CSF::createMetabox($prefix . '_page_container_options', array(
        'title' => esc_html__('Page Options', 'dyat'),
        'post_type' => array('page'),
    ));
    CSF::createSection($prefix . '_page_container_options', array(
        'title' => esc_html__('Layout & Colors', 'dyat'),
        'icon' => 'fa fa-columns',
        'fields' => Dyat_Group_Fields::page_layout()
    ));
    CSF::createSection($prefix . '_page_container_options', array(
        'title' => esc_html__('Header Footer & Breadcrumb', 'dyat'),
        'icon' => 'fa fa-header',
        'fields' => Dyat_Group_Fields::Page_Container_Options('header_options')
    ));
    CSF::createSection($prefix . '_page_container_options', array(
        'title' => esc_html__('Width & Padding', 'dyat'),
        'icon' => 'fa fa-file-o',
        'fields' => Dyat_Group_Fields::Page_Container_Options('container_options')
    ));

    
    //	Service Meta Box
    CSF::createMetabox($prefix . '_service_options', array(
        'title' => esc_html__('Service Options', 'dyat'),
        'post_type' => 'service',
    ));
    CSF::createSection($prefix . '_service_options', array(
        'fields' => array(
            array(
                'id' => 'service_icon',
                'type' => 'media',
                'title' => esc_html__('Icon', 'dyat'),
                'desc' => wp_kses(__('Select Your Icon', 'dyat'), $allowed_html)
            ),
            array(
                'id' => 'height_bid',
                'type' => 'text',
                'title' => esc_html__('Height Bid', 'dyat'),
                'desc' => wp_kses(__('Select Your Height Bid', 'dyat'), $allowed_html)
            ),
            array(
                'id' => 'bid_price',
                'type' => 'text',
                'title' => esc_html__('Bid Price', 'dyat'),
                'desc' => wp_kses(__('Select Your Height Bid', 'dyat'), $allowed_html)
            ),
            array(
                'id' => 'bid_curency',
                'type' => 'text',
                'title' => esc_html__('Bid Curency', 'dyat'),
                'desc' => wp_kses(__('Select Your Height Bid Curency', 'dyat'), $allowed_html)
            ),
        )
    ));

    /*-------------------------------------
     Team Options
    -------------------------------------*/
    CSF::createMetabox($prefix . '_team_options', array(
        'title' => esc_html__('Team Options', 'dyat'),
        'post_type' => array('team'),
        'priority' => 'high'
    ));
    
    CSF::createSection($prefix . '_team_options', array(
        'title' => esc_html__('Team Info', 'dyat'),
        'id' => 'dyat-info',
        'fields' => array(
            array(
                'id' => 'designation',
                'type' => 'text',
                'title' => esc_html__('Designation', 'dyat'),
            ),
            array(
                'id' => 'team_icon',
                'type' => 'media',
                'title' => esc_html__('Icon', 'dyat'),
                'desc' => wp_kses(__('Select Your Icon', 'dyat'), $allowed_html)
            ),
            array(
                'id' => 'description',
                'type' => 'textarea',
                'title' => esc_html__('Description', 'dyat'),
                'default' => esc_html__('This category focuses on the design and construction of buildings and the This  category focuses on the design and construction of buildings and  arrangement of furniture and decorative elements within themarrangement', 'dyat'),
            ),
        )
    ));
    CSF::createSection($prefix . '_team_options', array(
        'title' => esc_html__('Social Info', 'dyat'),
        'id' => 'social-info',
        'fields' => array(
            array(
                'id' => 'social-icons',
                'type' => 'repeater',
                'title' => esc_html__('Social Info', 'dyat'),
                'fields' => array(

                    array(
                        'id' => 'title',
                        'type' => 'text',
                        'title' => esc_html__('Title', 'dyat')
                    ),
                    array(
                        'id' => 'icon',
                        'type' => 'icon',
                        'title' => esc_html__('Icon', 'dyat')
                    ),
                    array(
                        'id' => 'url',
                        'type' => 'text',
                        'title' => esc_html__('URL', 'dyat')
                    ),

                ),
            ),
        )
    ));

    //	Project Meta Box
    CSF::createMetabox($prefix . '_project_options', array(
        'title' => esc_html__('Project Options', 'dyat'),
        'post_type' => 'project',
    ));

    CSF::createSection($prefix . '_project_options', array(
        'fields' => array(
            array(
                'id' => 'project_subtitle',
                'type' => 'text',
                'title' => esc_html__('Project Subtitle', 'dyat'),
                'default' => esc_html__('Development Coaches', 'dyat'),
            ),
            array(
                'id' => 'project_icon',
                'type' => 'media',
                'title' => esc_html__('Icon', 'dyat'),
                'desc' => wp_kses(__('Select Your Icon', 'dyat'), $allowed_html)
            ),
        )
    ));
}//endif