<?php
$videoproject = get_videoproject_by_id( get_the_ID() );
?>


<main data-page="videoproject">

    <!-- Hero -->
    <section class="hero-container">

        <section class="hero-content">
            <!-- Projekttext -->
            <div class="hero-text-container">

                <a class="back-link" href="#">
                    &lt; Zur Bibliothek
                </a>

                <h1 class="project-title">
                    <?= esc_html( $videoproject['title'] ); ?>
                </h1>

                <?php if ( ! empty( $videoproject['lead_text'] ) ) : ?>
                    <div class="lead-text">
                        <?= wpautop( esc_html( $videoproject['lead_text'] ) ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $videoproject['description'] ) ) : ?>
                    <div class="project-text">
                        <?= wp_kses_post( $videoproject['description'] ); ?>
                    </div>
                <?php endif; ?>

                <div class="project-tags">
                   <h3> Rolle:</h3> 
                    <p> <?= esc_html( $videoproject['role'] ); ?></p> 
                </div>

                <div class="project-tags">
                   <h3> Produziert:</h3> 
                    <p> <?= esc_html( $videoproject['production_date'] ); ?></p> 
                </div>

            </div>


            <!-- Projektbild -->
            <div class="hero-image-container">

                <?php if ( ! empty( $videoproject['image'] ) ) : ?>

                    <?php
                    $image_id = $videoproject['image'];
                    $image_alt = get_post_meta(
                        $image_id,
                        '_wp_attachment_image_alt',
                        true
                    );
                    ?>

                    <?= wp_get_attachment_image(
                        $image_id,
                        'large',
                        false,
                        array(
                            'class' => 'hero-image',
                            'alt'   => $image_alt
                        )
                    ); ?>

                <?php endif; ?>
            </div>
        
        </section>
        <a class="next-project-link" href="#">
            Nächstes Projekt &gt;
        </a>
    
    </section>


    <!-- Galerie -->
    <?php if ( ! empty( $videoproject['gallery'] ) ) : ?>

        <section class="gallery-section">

            <h2 class="subtitle">
                <?= esc_html( $videoproject['subtitle'] ); ?>
            </h2>
            <div class="project-info">
                <?= wp_kses_post( $videoproject['project_info'] ); ?>
            </div>



            <div class="project-gallery">

                <?php foreach ( $videoproject['gallery'] as $index => $image ) :

                    $image_url = wp_get_attachment_image_url( $image, 'large' );
                    $full_url  = wp_get_attachment_image_url( $image, 'full' );
                    $image_alt = get_post_meta(
                        $image,
                        '_wp_attachment_image_alt',
                        true
                    );

                    $metadata = wp_get_attachment_metadata( $image );

                    $is_portrait = ! empty( $metadata['height'] )
                        && ! empty( $metadata['width'] )
                        && $metadata['height'] > $metadata['width'];

                ?>

                    <button
                        class="gallery-item <?= $is_portrait ? 'portrait' : 'landscape'; ?>"
                        type="button"
                        data-index="<?= esc_attr( $index ); ?>"
                        data-full="<?= esc_url( $full_url ); ?>"
                        data-alt="<?= esc_attr( $image_alt ); ?>"
                        aria-label="Bild vergrössern"
                    >

                        <img
                            src="<?= esc_url( $image_url ); ?>"
                            alt="<?= esc_attr( $image_alt ); ?>"
                            loading="lazy"
                        >

                    </button>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>

</main>
