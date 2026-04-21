<?php get_header(); ?>

<!--  БЛОК 1: ГЛАВНЫЙ ЭКРАН -->
<section class="hero">
    <video autoplay muted loop playsinline>
        <source src="<?php the_field('hero_video'); ?>" type="video/mp4">
    </video>
    <div class="container">
        <h1><?php the_field('hero_title'); ?></h1>
        <p><?php the_field('hero_subtitle'); ?></p>
        <a href="#form" class="btn"><?php the_field('hero_btn_text'); ?></a>
    </div>
</section>

<!-- БЛОК 2: О НАС -->
<section class="about">
    <div class="container about-grid">
        <div>
            <h2><?php the_field('about_title'); ?></h2>
            <p><?php the_field('about_text'); ?></p>
            <p style="margin-top:15px;"><?php the_field('about_info'); ?></p>
        </div>
        <div class="about-img">
            <img src="<?php echo the_field('about_img'); ?>" alt="Фото мышки">
        </div>
    </div>
</section>

<!-- БЛОК 3: ФОРМА ЗАПИСИ -->
<section class="booking">
    <div class="container">
        <h2 style="text-align:center;"><?php the_field('form_title'); ?></h2>
        <p style="text-align:center; margin-bottom:30px; opacity:0.8;"><?php the_field('form_text'); ?></p>
        <form class="form-wrap">
            <input type="text" placeholder="Ваше имя" required>
            <input type="tel" placeholder="Телефон" required>
            <textarea rows="4" placeholder="Комментарий (цвет, доставка)"></textarea>
            <button type="submit" class="btn">Отправить заявку</button>
        </form>
    </div>
</section>

<!-- БЛОК 4: НОВОСТИ -->
<section class="news">
    <div class="container">
        <h2>Новости бренда</h2>
        <div class="news-grid">
            <article class="news-card">
                <h3><?php the_field('news_title_1'); ?></h3>
                <p><?php the_field('news_text_1'); ?></p>
            </article>
            <article class="news-card">
                <h3><?php the_field('news_title_2'); ?></h3>
                <p><?php the_field('news_text_2'); ?></p>
            </article>
            <article class="news-card">
                <h3><?php the_field('news_title_3'); ?></h3>
                <p><?php the_field('news_text_3'); ?></p>
            </article>
        </div>
    </div>
</section>

<!-- БЛОК 5: ПОЧЕМУ МЫ -->
<section class="why-us">
    <div class="container">
        <h2 style="text-align:center;"><?php the_field('why_title'); ?></h2>
        <div class="features-grid">
            <div class="feature-item">
                <span class="feature-icon"><img src="<?php the_field('why_icon_1'); ?>" alt=""></span>
                <p><?php the_field('why_text_1'); ?></p>
            </div>
            <div class="feature-item">
                <span class="feature-icon"><img src="<?php the_field('why_icon_2'); ?>" alt=""></span>
                <p><?php the_field('why_text_2'); ?></p>
            </div>
            <div class="feature-item">
                <span class="feature-icon"><img src="<?php the_field('why_icon_3'); ?>" alt=""></span>
                <p><?php the_field('why_text_3'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- БЛОК 6: ПАРТНЁРЫ -->
<section class="partners">
    <div class="container">
        <h2 style="text-align:center;">Наши партнёры</h2>
        <div class="partners-grid">
            <div class="partner-logo"><?php the_field('partner_1'); ?></div>
            <div class="partner-logo"><?php the_field('partner_2'); ?></div>
            <div class="partner-logo"><?php the_field('partner_3'); ?></div>
            <div class="partner-logo"><?php the_field('partner_4'); ?></div>
        </div>
    </div>
</section>

<?php get_footer(); ?>