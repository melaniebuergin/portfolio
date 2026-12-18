<?php
$graphicproject = get_graphicproject_by_id( get_the_ID() );
?>

<main data-page="graphicproject">

    <!-- Hero -->
    <section class="hero-container">
        <section class="hero-content">
            <!-- Projekttext -->
            <div class="hero-text-container">

                <a class="back-link" href="projekte">
                    &lt; Zur Bibliothek
                </a>

                <h1 class="project-title">
                    <?= esc_html( $graphicproject['title'] ); ?>
                </h1>

                <?php if ( ! empty( $graphicproject['lead_text'] ) ) : ?>
                    <div class="lead-text">
                        <?= wpautop( esc_html( $graphicproject['lead_text'] ) ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $graphicproject['description'] ) ) : ?>
                    <div class="project-text">
                        <?= wp_kses_post( $graphicproject['description'] ); ?>
                    </div>
                <?php endif; ?>

            </div>


            <!-- Projektbild -->
            <div class="hero-image-container">

                <?php if ( ! empty( $graphicproject['production_date'] ) ) : ?>
                    <p class="production-date">
                        <?= esc_html( $graphicproject['production_date'] ); ?>
                    </p>
                <?php endif; ?>

                <?php if ( ! empty( $graphicproject['image'] ) ) : ?>

                    <?php
                    $image_id = $graphicproject['image'];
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
            if ( $next_project ) :
        ?>
        <a href="<?= esc_url( get_permalink( $next_project->ID ) ); ?>" class="next-project-link">
            Zum nächsten Projekt >
        </a>

        <?php endif; ?>

    </section>



    <!-- Galerie -->
    <?php if ( ! empty( $graphicproject['gallery'] ) ) : ?>

        <section class="gallery-section">

            <div class="paper-background"
                style="background-image: url('https://portfolio.melaniesue.ch/wp-content/uploads/2026/12/papier-scaled.png');">
            </div>

            <div class="project-info">
                <h2 class="subtitle">
                    <?= esc_html( $graphicproject['subtitle'] ); ?>
                </h2>

                 <p>
                  <?= wp_kses_post( $graphicproject['project_info'] ); ?>
                 </p>
            </div>


            <div class="project-gallery">

                <?php foreach ( $graphicproject['gallery'] as $index => $image ) :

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
