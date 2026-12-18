<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')
            // -> example
            ->add_fields('example', 'Beispiel', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('image', 'image', 'Bild')->set_required(),
            ])
            // neues Module: Projektseite
            ->add_fields('overview_projects', 'Übersicht Projekte', [
                Field::make('association', 'selection', 'Auswahl Projekte')
                ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => [
                                'graphicproject',
                                'photographicproject'
                            ]
                        ]
                    ])
            ])

            // neues Module: About-Seite
            ->add_fields('about_page', 'About', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('rich_text', 'about_text', 'About Text')->set_required(),
                Field::make('image', 'about_image', 'Portrait')->set_required(),
            ])


            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);

// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules (): void {
    $modules = carbon_get_the_post_meta('modules');
    if (empty($modules)) {
        return;
    }
    foreach ($modules as $module) {
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) {
            case 'example':
                $module['image'] = get_media_by_id($module['image'], 'full');

            case 'overview_projects':
                $module['selection'] = array_map(function ($item) {
                    return (int) $item['id'];
                }, $module['selection']);
                break;

             case 'about_page':
                $module['about_image'] = get_media_by_id($module['about_image'], 'full');
                break;
                // todo: add data modifications for modules here as a new case
        }
        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );
    }
}
