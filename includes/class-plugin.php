<?php

namespace LahutaRestAPI;


use LahutaRestAPI\Admin\LahutaAdmin;
use LahutaRestAPI\Admin\GalleryCategoryAdmin;
use LahutaRestAPI\Admin\AddNewGallery;
use LahutaRestAPI\Admin\AddNewEvent;
use LahutaRestAPI\Admin\LahutaPluginSettings;
use LahutaRestAPI\PostTypes\GalleryPostType; // Added gallery post type
use LahutaRestAPI\PostTypes\GalleryCategoryTaxonomy; // Added gallery category taxonomy
use LahutaRestAPI\PostTypes\GalleryImagePostType;  // Added gallery image post type (single image details)
use LahutaRestAPI\PostTypes\ArtistEvents; // Added artist events post type
use LahutaRestAPI\REST\LahutaGalleriesWithImages; // Added REST API endpoint for galleries with images
use LahutaRestAPI\REST\LahutaContactApi;
use LahutaRestAPI\REST\LahutaAboutApi;
use LahutaRestAPI\REST\LahutaHomeApi;

defined( 'ABSPATH' ) || exit;

final class Plugin {

    private static ?self $instance = null;

    public static function get_instance(): self {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function init(): void {
        
        // Initialize admin classes
        new LahutaAdmin();
        
        // Initialize jSon endpoints.
        new LahutaGalleriesWithImages();  // REST API endpoint for galleries with images
        new LahutaContactApi();           // REST API endpoint for Contact form
        new LahutaAboutApi();             // REST API endpoint for About page settings
        new LahutaHomeApi();              // REST API endpoint for Home page settings

        $gallery_category_admin = new GalleryCategoryAdmin();
        $gallery_category_admin->register();

        $add_new_gallery = new AddNewGallery();
        $add_new_gallery->register();

        $plugin_settings = new LahutaPluginSettings();
        $plugin_settings->register();

        $add_new_event = new AddNewEvent();
        $add_new_event->register();

        // Initialize other classes
        $gallery_post_type = new GalleryPostType();
        $gallery_post_type->register();

        $gallery_category_taxonomy = new GalleryCategoryTaxonomy();
        $gallery_category_taxonomy->register();
    
        $gallery_image_post_type = new GalleryImagePostType();
        $gallery_image_post_type->register();

        $artist_events_post_type = new ArtistEvents();
        $artist_events_post_type->register();
      
    }
}
