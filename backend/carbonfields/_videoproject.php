<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;
Container::make('post_meta', 'Videoprojekt')
    ->where('post_type', '=', 'videoproject')
    ->add_fields([
        Field::make('image' ,'image' , 'Bild')->set_required()->set_help_text('Preview Bild einfügen'),
        Field::make( 'date', 'production_date', 'Production Date' ),
        Field::make( 'textarea', 'lead_text', 'Lead Text' ),
        Field::make( 'textarea', 'description', 'Description' ),
        Field::make( 'textarea', 'role', 'Rolle' ),
        Field::make ('text', 'project_link', 'Projekt Link' ),
        Field::make( 'textarea', 'subtitle', 'Untertitel' ),
        Field::make('rich_text', 'project_info', 'Projektinformationen')->set_required(),
        Field::make('media_gallery', 'gallery', 'Media Gallery')->set_type(array('image')),
     ]);