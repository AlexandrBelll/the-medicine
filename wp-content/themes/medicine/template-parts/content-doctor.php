<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package medicine-theme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header><!-- .entry-header -->

	<?php if(has_post_thumbnail()): ?>
        <figure>
            <?php the_post_thumbnail('medium'); ?> 
        </figure>
    <?php endif; ?>
    
    <p><?php the_excerpt(); ?></p> 
    
	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'medicine' ),
				'after'  => '</div>',
			)
		);
		?>


        <div class="meta-info">
            <strong>Стаж:</strong> <?php echo get_post_meta(get_the_ID(), 'doctor_experience', true); ?> лет<br />
            <strong>Минимальная стоимость приема:</strong> <?php echo get_post_meta(get_the_ID(), 'doctor_price_from', true); ?> рублей<br />
            <strong>Рейтинг:</strong> <?php echo get_post_meta(get_the_ID(), 'doctor_rating', true); ?> ★<br />
        </div>
        

        <div class="tax-info">
            <strong>Специализация:</strong> <?php echo get_the_term_list(get_the_ID(), 'specialization', '', ', '); ?><br />
            <strong>Город:</strong> <?php echo get_the_term_list(get_the_ID(), 'city', '', ', '); ?>
        </div>
        

	</div><!-- .entry-content -->

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'medicine' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->