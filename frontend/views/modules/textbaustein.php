<?php
$data = $args['data'];
?>

<section data-module="textbaustein">
    <h1 class="title">
        <?= esc_html($data['title_baustein']) ?>
    </h1>

    <div class="text">
        <?= wp_kses_post($data['text_baustein']) ?>
    </div>
</section>
