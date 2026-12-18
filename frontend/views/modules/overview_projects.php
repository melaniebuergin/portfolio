
<?php
$data = $args['data'];
?>

<section data-module="overview_projects">

    <div class="project-overview">

        <!-- Zurück-Link -->
        <a href="<?= esc_url(home_url('/')) ?>" class="back-link">
         &lt; Zurück zum Schreibtisch
        </a>

        <!-- Titel -->
        <h1 class="project-library-title">
            <span>Projekt-</span>
            <small>Bibliothek</small>
        </h1>

        <!-- Projektkarten -->
        <div class="projectgrid">

            <?php foreach ($data['selection'] as $project_id): ?>

                <?php
                // Projekttyp ermitteln
                $post_type = get_post_type($project_id);

                // Passenden Getter verwenden
                if ($post_type === 'graphicproject') {
                    $project = get_graphicproject_by_id($project_id);
                } elseif ($post_type === 'photographicproject') {
                    $project = get_photographicproject_by_id($project_id);
                } else {
                    continue;
                }
                ?>

                <?php if (!empty($project)): ?>

                    <a href="<?= esc_url(get_permalink($project_id)) ?>"class="projectcard">

                        <?php if (!empty($project['image'])): ?>
                            <?php
                            $image_id = (int) $project['image'];

                            echo wp_get_attachment_image(
                                $image_id,
                                'large',
                                false,
                                ['class' => 'project-image']
                            );
                            ?>
                        <?php endif; ?>

                        <div class="projectcard-info">

                            <p class="projectcard-title">
                                <?= esc_html($project['title']) ?>
                            </p>

                            <?php if (!empty($project['production_date'])): ?>
                                <p class="projectcard-date">
                                    <?= esc_html(date_i18n(
                                        'd.m.Y',
                                        strtotime($project['production_date'])
                                    )) ?>
                                </p>
                            <?php endif; ?>

                        </div>

                    </a>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </div>

</section>
