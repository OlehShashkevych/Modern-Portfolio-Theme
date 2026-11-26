<?php
get_header();

$heading = theme_t(
    'Проєкти', 
    'Projects', 
    'Проекты'
);

$subheading = theme_t(
    'Вибрані роботи, де я виступав ключовим учасником.', 
    'Selected works where I played a key role.', 
    'Избранные работы, в которых я был ключевым участником.'
);
?>

<section class="breakout relative min-h-[50vh] md:min-h-[60vh] flex flex-col items-center justify-center pt-32 md:pt-48 pb-12 md:pb-20 text-center overflow-hidden mb-8 md:mb-12">
    <!-- Particles Container -->
    <div id="hero-particles" class="absolute inset-0 z-0 pointer-events-none"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-6">
        <h1 class="text-4xl md:text-6xl lg:text-[72px] font-[450] text-ag-black leading-[1.1] md:leading-[1.2] mb-6 tracking-tight" data-reveal="letters">
            <?php echo esc_html( $heading ); ?>
        </h1>
        <p class="text-[16px] font-normal text-gray-500 leading-relaxed max-w-2xl mx-auto" data-reveal="rise">
            <?php echo esc_html( $subheading ); ?>
        </p>
    </div>
</section>

<div class="py-12 md:py-24 relative z-20">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-6">
        <?php if ( have_posts() ) : ?>
            <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-16">
                <?php 
                $i = 0;
                while ( have_posts() ) : the_post(); 
                    shashkevych_render_project_card( ($i % 5) + 1 );
                    $i++;
                endwhile; 
                ?>
            </div>

            <?php
            global $wp_query;
            $current_page = max( 1, (int) get_query_var( 'paged' ) );
            $max_pages    = (int) $wp_query->max_num_pages;
            $per_page     = (int) $wp_query->get( 'posts_per_page' ) ?: (int) get_option( 'posts_per_page', 10 );
            $current_lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language( 'slug' ) : '';
            $label_more   = theme_t( 'Показати ще', 'Load more', 'Показать ещё' );
            $label_load   = theme_t( 'Завантаження...', 'Loading...', 'Загрузка...' );
            if ( $max_pages > $current_page ) :
            ?>
            <div class="mt-16 md:mt-20 flex justify-center" id="projects-load-more-wrap">
                <button
                    type="button"
                    id="projects-load-more"
                    class="btn-animated border-0 cursor-pointer disabled:opacity-60 disabled:pointer-events-none"
                    data-page="<?php echo esc_attr( $current_page ); ?>"
                    data-max-pages="<?php echo esc_attr( $max_pages ); ?>"
                    data-per-page="<?php echo esc_attr( $per_page ); ?>"
                    data-lang="<?php echo esc_attr( $current_lang ); ?>"
                    data-label-default="<?php echo esc_attr( $label_more ); ?>"
                    data-label-loading="<?php echo esc_attr( $label_load ); ?>"
                >
                    <span class="btn-animated-bg"></span>
                    <span class="btn-animated-content">
                        <span class="btn-animated-text">
                            <span class="js-load-more-label"><?php echo esc_html( $label_more ); ?></span>
                            <span class="js-load-more-label"><?php echo esc_html( $label_more ); ?></span>
                        </span>
                        <span class="btn-animated-icon">
                            <svg width="12" height="12" viewBox="0 0 14 14" fill="none" aria-hidden="true" class="opacity-80"><path d="M7 1V13M2 8L7 13L12 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <svg width="12" height="12" viewBox="0 0 14 14" fill="none" aria-hidden="true" class="opacity-80"><path d="M7 1V13M2 8L7 13L12 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </span>
                </button>
            </div>
            <?php endif; ?>

        <?php else : ?>
            <p class="text-gray-500 text-lg text-center"><?php echo theme_t('Нічого не знайдено', 'Nothing Found', 'Ничего не найдено'); ?></p>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
