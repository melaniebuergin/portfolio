<?php
$data = $args['data'];
js_log($data)
?>


<section data-module="about_page">

    <div class="about-page">
        <!-- Zurück-Link -->
            <a href="<?= esc_url(home_url('/')) ?>" class="back-link">
            &lt; Zurück zum Schreibtisch
            </a>

            <!-- Titel -->
            <h1 class="about-title">
                <span>About</span>
                <small>Me</small>
            </h1>

        <div class="aboutgrid">

            <div class="group-textarea">
               <div class="paper-background"
                    style="background-image: url('https://portfolio.melaniesue.ch/wp-content/uploads/2026/12/papier-scaled.png');">
                </div>

                <div class="about-textarea">
                    <h1><?= $data['title'] ?></h1>
                    <p><?= $data['about_text'] ?></p>
                </div> 
            </div>
            
            

            <div>
                <img src="<?= $data['about_image']['src'] ?>" alt="<?= $data['about_image']['alt'] ?>" />
            </div>
            
        </div>
    </div>


</section>

