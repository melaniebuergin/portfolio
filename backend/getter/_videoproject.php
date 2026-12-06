<?php
function get_videoproject_by_id( int $id ): array {
    return [
        'title'   => get_the_title( $id ),
        'image'   => carbon_get_post_meta( $id, 'image' ),
        'production_date'=> carbon_get_post_meta( $id, 'production_date' ),
        'lead_text'      => carbon_get_post_meta( $id, 'lead_text' ),
        'description'    => carbon_get_post_meta( $id, 'description' ),
        'role'           => carbon_get_post_meta( $id, 'role' ),
        'project_link'   => carbon_get_post_meta( $id, 'project_link' ),
        'subtitle'       => carbon_get_post_meta( $id, 'subtitle' ),
        'project_info'   => carbon_get_post_meta( $id, 'project_info' ),
        'gallery' => carbon_get_post_meta( $id, 'gallery' )
    ];
}
?>