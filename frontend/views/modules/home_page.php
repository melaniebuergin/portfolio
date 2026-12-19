<?php
$data = $args['data'];
?>
<section data-module="home_page">
    <div class="home-page">

        <div class="home-content">

            <div class="background-table"></div>

            <div class="home-items">
                <?php foreach (($data['items'] ?? []) as $item): ?>
                    <div class="itemgroup">
                        <a href="<?= esc_url($item['item_link'] ?? '') ?>" class="item-link">
                            <?php if (!empty($item['item_image']['src'])): ?>
                                <img
                                    src="<?= esc_url($item['item_image']['src']) ?>"
                                    alt="<?= esc_attr($item['item_image']['alt'] ?? '') ?>"
                                >
                            <?php endif; ?>

                            <div class="hover-text">
                                <p><?= esc_html($item['hover_text'] ?? '') ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>

    </div>
</section>