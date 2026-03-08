<article class="archive-article" itemscope itemtype="http://schema.org/BlogPosting">
    <div <?php post_class(); ?>>                            
        
        <header>
            <h2 class="page-header" itemprop="headline">
                <a href="<?php the_permalink(); ?>" title="<?php echo esc_attr( sprintf( __( 'Permalink to %s', 'maxstore' ), the_title_attribute( 'echo=0' ) ) ); ?>" rel="bookmark">
                    <?php the_title(); ?>
                </a>
            </h2>
        </header>
        <div class="entry-summary" itemprop="text">
            <?php the_content(); ?>
        </div>  
    </div>
</article>
