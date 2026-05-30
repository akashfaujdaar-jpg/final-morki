<?php
/**
 * Morki Theme index.php Fallback Template
 * Default layout for generic posts, page loops, and archives.
 *
 * @package Morki_Theme
 */

get_header(); 
?>

<div class="bg-surface py-12 border-b border-border/60">
  <div class="container mx-auto px-4">
    <header class="mb-10 text-center max-w-xl mx-auto">
      <span class="text-primary text-xs font-bold tracking-wider uppercase"><?php _e( 'Morki Electronics', 'morki-theme' ); ?></span>
      <h1 class="text-3xl md:text-5xl font-extrabold text-navy mt-1 tracking-tight">
        <?php 
        if ( is_archive() ) {
          the_archive_title();
        } elseif ( is_search() ) {
          printf( __( 'Search Results for: %s', 'morki-theme' ), '<span>' . get_search_query() . '</span>' );
        } else {
          _e( 'Latest Maker Updates', 'morki-theme' );
        }
        ?>
      </h1>
      <p class="text-muted-foreground mt-3 text-sm md:text-base leading-relaxed">
        <?php 
        if ( is_archive() ) {
          the_archive_description();
        } else {
          _e( 'Stay up to date with new modules, drone tutorials, and engineering supplies from our team.', 'morki-theme' );
        }
        ?>
      </p>
    </header>

    <!-- Post Grid Loops -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
          
          <article <?php post_class( 'group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover transition-all duration-300 flex flex-col' ); ?>>
            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" class="block relative aspect-video bg-secondary overflow-hidden shrink-0">
                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-102 transition-transform duration-500' ) ); ?>
              </a>
            <?php else : ?>
              <div class="aspect-video bg-navy flex items-center justify-center text-white/10 shrink-0">
                <!-- Zap default placeholder -->
                <svg class="w-12 h-12" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
              </div>
            <?php endif; ?>

            <div class="p-6 flex flex-col flex-grow">
              <span class="text-[10px] font-bold text-primary uppercase tracking-widest mb-2">
                <?php the_category( ', ' ); ?>
              </span>
              <h2 class="font-bold text-lg text-navy line-clamp-2 leading-snug group-hover:text-primary transition-colors mb-3">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <div class="text-sm text-muted-foreground leading-relaxed mb-6 line-clamp-3">
                <?php the_excerpt(); ?>
              </div>
              
              <div class="flex items-center justify-between mt-auto pt-4 border-t border-border/60 text-xs text-muted-foreground">
                <span class="font-medium"><?php echo get_the_date(); ?></span>
                <a href="<?php the_permalink(); ?>" class="text-primary font-bold hover:underline flex items-center gap-1.5 transition-colors">
                  <?php _e( 'Read Article', 'morki-theme' ); ?>
                  <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
              </div>
            </div>
          </article>

        <?php endwhile; ?>
      <?php else : ?>
        
        <!-- Empty Post State Layout -->
        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-border/80 p-8 max-w-md mx-auto shadow-sm">
          <div class="w-16 h-16 rounded-full bg-secondary text-primary/60 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
          </div>
          <h3 class="font-bold text-navy text-lg"><?php _e( 'No posts found', 'morki-theme' ); ?></h3>
          <p class="text-sm text-muted-foreground mt-2 leading-relaxed">
            <?php _e( 'We couldn\'t find any articles published matching this index section. Check back soon!', 'morki-theme' ); ?>
          </p>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-2 mt-6 bg-navy hover:bg-primary text-white font-bold text-xs px-5 py-2.5 rounded-full transition-all duration-200 shadow-sm">
            <?php _e( 'Return Home', 'morki-theme' ); ?>
          </a>
        </div>

      <?php endif; ?>
    </div>

    <!-- Navigation Pagination loops -->
    <div class="flex justify-center mt-12">
      <?php 
      the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => __( '← Previous', 'morki-theme' ),
        'next_text' => __( 'Next →', 'morki-theme' ),
        'class'     => 'pagination'
      ) );
      ?>
    </div>

  </div>
</div>

<?php 
get_footer(); 
?>
