<?php
$photographicproject = get_photographicproject_by_id( get_the_ID() );
?>


<main data-page="photographicproject">

    <!-- Hero -->
    <section class="hero-container">

        <section class="hero-content">
            <!-- Projekttext -->
            <div class="hero-text-container">

                <a class="back-link" href="projekte">
                    &lt; Zur Bibliothek
                </a>

                <h1 class="project-title">
                    <?= esc_html( $photographicproject['title'] ); ?>
                </h1>

                <?php if ( ! empty( $photographicproject['lead_text'] ) ) : ?>
                    <div class="lead-text">
                        <?= wpautop( esc_html( $photographicproject['lead_text'] ) ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $photographicproject['text'] ) ) : ?>
                    <div class="project-text">
                        <?= wp_kses_post( $photographicproject['text'] ); ?>
                    </div>
                <?php endif; ?>

            </div>


            <!-- Projektbild -->
            <div class="hero-image-container">

                <?php if ( ! empty( $photographicproject['production_date'] ) ) : ?>
                    <p class="production-date">
                        <?= esc_html( $photographicproject['production_date'] ); ?>
                    </p>
                <?php endif; ?>

                <?php if ( ! empty( $photographicproject['image'] ) ) : ?>

                    <?php
                    $image_id = $photographicproject['image'];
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

        <?php
            $next_project = portfolio_get_next_project();
            if ( $next_project ) :?>
                <a href="<?= esc_url( get_permalink( $next_project->ID ) ); ?>" class="next-project-link">
                    Zum nächsten Projekt >
                </a>
        <?php endif; ?>
    
    </section>


    <!-- Galerie -->
    <?php if ( ! empty( $photographicproject['gallery'] ) ) : ?>

        <section class="photo-gallery-section">

            <h2 class="photo-gallery-title">Galerie</h2>

            <div class="photo-gallery">

                <?php foreach ( $photographicproject['gallery'] as $index => $image ) :

                    $image_url = wp_get_attachment_image_url( $image, 'large' );
                    $full_url  = wp_get_attachment_image_url( $image, 'full' );
                    $image_alt = get_post_meta( $image, '_wp_attachment_image_alt', true );

                    $metadata = wp_get_attachment_metadata( $image );

                    $is_portrait = ! empty( $metadata['height'] )
                        && ! empty( $metadata['width'] )
                        && $metadata['height'] > $metadata['width'];

                ?>

                    <button
                        class="photo-gallery-item <?= $is_portrait ? 'photo-portrait' : 'photo-landscape'; ?>"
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

        <!-- Photo Lightbox -->
        <div class="photo-lightbox" id="photo-gallery-lightbox" aria-hidden="true">

        <button class="photo-lightbox-close" type="button" aria-label="Lightbox schliessen"> 
            &times;
        </button>

        <button class="photo-lightbox-prev" type="button" aria-label="Vorheriges Bild">
            &#10094;
        </button>

        <div class="photo-lightbox-content">
            <img src="" alt="" id="photo-lightbox-image">
        </div>

        <button
            class="photo-lightbox-next"
            type="button"
            aria-label="Nächstes Bild">
            &#10095;
        </button>

    </div>

    <?php endif; ?>
</main>
