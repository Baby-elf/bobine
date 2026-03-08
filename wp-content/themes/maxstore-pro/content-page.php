<!-- start content container -->
<div class="row rsrc-content">    

    <article class="col-md-<?php maxstore_pro_main_content_width(); ?> rsrc-main" itemscope itemtype="http://schema.org/BlogPosting">        
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>  
            
            <div <?php post_class( 'rsrc-post-content' ); ?>>                            
                <div class="entry-content" itemprop="articleBody">                              
                    <?php the_content(); ?>   <!-- 只显示正文 -->                          
                </div>                               
            </div>        

        <?php endwhile; ?>        
        <?php else: ?>            
            <?php get_template_part( 'content', 'none' ); ?>        
        <?php endif; ?>    
    </article>    

</div>
<!-- end content container -->
