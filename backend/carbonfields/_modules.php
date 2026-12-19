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

             // neues Module: Home-Seite
            ->add_fields('home_page', 'Home', [
                Field::make('text', 'hover_text', 'Hover Text')->set_required(),
                Field::make('text', 'item_link', 'Link')
                ->set_attribute('type', 'url')
                ->set_help_text('Bitte eine vollständige URL eingeben.'),
                Field::make('image', 'item_image', 'Gegenstand')->set_required(),
            ])

            // -> Text
            ->add_fields('textbaustein', 'Textbaustein', [
                Field::make('text', 'title_baustein', 'Titel')->set_required(),
                Field::make('rich_text', 'text_baustein', 'Text')->set_required(),
            ])


            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);


// Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules(): void {
    $modules = carbon_get_the_post_meta('modules');

    if (empty($modules)) {
        return;
    }

    // Alle Home-Page-Module sammeln
    $home_items = [];

    foreach ($modules as $module) {
        if ($module['_type'] === 'home_page') {
            // Bild-ID in Bilddaten umwandeln
            if (!empty($module['item_image'])) {
                $module['item_image'] = get_media_by_id(
                    $module['item_image'],
                    'full'
                );
            }

            $home_items[] = $module;
        }
    }

    // Module in der ursprünglichen Reihenfolge ausgeben
    $home_rendered = false;

    foreach ($modules as $module) {

        // Home-Page-Module gemeinsam und nur einmal ausgeben
        if ($module['_type'] === 'home_page') {
            if (!$home_rendered) {
                get_template_part(
                    'frontend/views/modules/home_page',
                    null,
                    [
                        'data' => [
                            'items' => $home_items
                        ]
                    ]
                );

                $home_rendered = true;
            }

            continue;
        }

        // Daten je nach Modultyp bearbeiten
        switch ($module['_type']) {
            case 'example':
                $module['image'] = get_media_by_id(
                    $module['image'],
                    'full'
                );
                break;

            case 'overview_projects':
                $module['selection'] = array_map(function ($item) {
                    return (int) $item['id'];
                }, $module['selection']);
                break;

            case 'about_page':
                $module['about_image'] = get_media_by_id(
                    $module['about_image'],
                    'full'
                );
                break;
        }

        // Passendes Template laden
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );
    }
}
