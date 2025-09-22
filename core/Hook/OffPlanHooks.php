<?php

namespace App\Hook;

class OffPlanHooks
{
    protected static $config;

    /**
     * Method initialize
     *
     *
     * @return void
     */
    public static function initialize($config)
    {
        static::$config = $config;
        
        // Your activation code here
        //  register_activation_hook(__FILE__, self::plugin_activation());
        
       
    }



    /**
     * Method plugin_activation
     *
     * @return void
     */
    // public static function plugin_activation() 
    // {
    
    //     $pageTitle = 'Validator';
    //     $pageSlug = 'validator'; // Define your page slug
    //     $pageContent = '[WEBSITE_VALIDATOR]';
    //     $authorId = 1;

    //     // Check if the page already exists
    //     $page = get_page_by_title($pageTitle);

    //     if (!$page) {
    //         self::createPage($pageTitle, $pageSlug, $pageContent, $authorId);
    //     }
    // }


    /**
     * Method createPage
     *
     * @param $title $title [Title of the page]
     * @param $content $content [Content of the page]
     * @param $authorId $authorId [Auther of the page]
     *
     * @return void
     */
    // private static function createPage($title, $slug, $content, $authorId)
    // {
    //     $pageId = wp_insert_post(array(
    //         'post_title'     => $title,
    //         'post_name'      => $slug,
    //         'post_content'   => $content,
    //         'post_status'    => 'publish',
    //         'post_type'      => 'page',
    //         'post_author'    => $authorId
    //     ));
    // }
}
