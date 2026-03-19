<?php
// custom post type 
function cvd_custom_post(){
    $services_label = array(
        'name' => __('Services', 'textdomain'),
        'singular_name' => __('Service', 'textdomain'),
        'add_new' => __('Add Service', 'textdomain'),
        'edit_item' => __('Edit Service', 'textdomain'),
        'add_new_item' => __('Add New Service', 'textdomain'),
        'all_items' => __('Services', 'textdomain')
    );

    $services_args = array(
        'labels' => $services_label,
        'public' => true,
        'capability_type' => 'post',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail')
    );

    register_post_type('services', $services_args);
    
    $trends_label = array(
        'name' => __('Trends', 'textdomain'),
        'singular_name' => __('Trend', 'textdomain'),
        'add_new' => __('Add Trend', 'textdomain'),
        'edit_item' => __('Edit Trend', 'textdomain'),
        'add_new_item' => __('Add New Trend', 'textdomain'),
        'all_items' => __('Trends', 'textdomain')
    );

    $trends_args = array(
        'labels' => $trends_label,
        'public' => true,
        'capability_type' => 'post',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail')
    );

    register_post_type('trends', $trends_args);

    $projects_label = array(
        'name' => __('Projects', 'textdomain'),
        'singular_name' => __('Project', 'textdomain'),
        'add_new' => __('Add Project', 'textdomain'),
        'edit_item' => __('Edit Project', 'textdomain'),
        'add_new_item' => __('Add New Project', 'textdomain'),
        'all_items' => __('Projects', 'textdomain')
    );

    $projects_args = array(
        'labels' => $projects_label,
        'public' => true,
        'capability_type' => 'post',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail')
    );

    register_post_type('projects', $projects_args);
    
    $servicespg_label = array(
        'name' => __('Servicespg', 'textdomain'),
        'singular_name' => __('servicepg', 'textdomain'),
        'add_new' => __('Add servicepg', 'textdomain'),
        'edit_item' => __('Edit servicepg', 'textdomain'),
        'add_new_item' => __('Add New servicepg', 'textdomain'),
        'all_items' => __('Servicespg', 'textdomain')
    );

    $servicespg_args = array(
        'labels' => $servicespg_label,
        'public' => true,
        'capability_type' => 'post',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail')
    );

    register_post_type('servicespg', $servicespg_args);

    $updates_label = array(
        'name' => __('Updates', 'textdomain'),
        'singular_name' => __('update', 'textdomain'),
        'add_new' => __('Add update', 'textdomain'),
        'edit_item' => __('Edit update', 'textdomain'),
        'add_new_item' => __('Add New update', 'textdomain'),
        'all_items' => __('Updates', 'textdomain')
    );

    $updates_args = array(
        'labels' => $updates_label,
        'public' => true,
        'capability_type' => 'post',
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'author')
    );

    register_post_type('updates', $updates_args);
}
add_action('init', 'cvd_custom_post');