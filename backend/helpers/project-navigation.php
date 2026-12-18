
<?php

/* Nächstes Projekt innerhalb desselben Post Types ermitteln. */

function portfolio_get_next_project() {

    $current_id = get_the_ID();

    if ( ! $current_id ) {
        return null;
    }

    // Alle Grafik- und Fotografieprojekte chronologisch abrufen
    $project_ids = get_posts( array(
        'post_type'      => array(
            'graphicproject',
            'photographicproject',
        ),
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array(
            'date' => 'ASC',
            'ID'   => 'ASC',
        ),
        'fields'         => 'ids',
    ) );

    $project_ids = array_map( 'intval', $project_ids );

    if ( empty( $project_ids ) ) {
        return null;
    }

    // Aktuelles Projekt in der Liste finden
    $current_index = array_search(
        (int) $current_id,
        $project_ids,
        true
    );

    if ( $current_index === false ) {
        return null;
    }

    // Nächstes Projekt ermitteln, am Ende wieder zum ersten springen
    $next_index = ( $current_index + 1 ) % count( $project_ids );

    return get_post( $project_ids[ $next_index ] );
}