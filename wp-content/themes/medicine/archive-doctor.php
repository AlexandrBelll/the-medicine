<?php
/**
 * Шаблон архива для типа записей "Врачи"
 *
 * @package medicine-theme
 */

get_header(); ?>
<main id="primary" class="site-main">
		<?php
		$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

		$query_args = array(
			'post_type'      => 'doctor',        // Кастомный тип записи
			'posts_per_page' => 9,               // Всего 9 записей на страницу
			'paged'          => $paged,          // Текущая страница
		);

		$doctor_query = new WP_Query($query_args);

		if ($doctor_query->have_posts()) : ?>

			<header class="page-header">
				<?php
				the_archive_title('<h1 class="page-title">', '</h1>');
				the_archive_description('<div class="archive-description">', '</div>');
				?>
			</header><!-- .page-header -->

			<div class="doctor-list">
				<?php
				while ($doctor_query->have_posts()) : $doctor_query->the_post();

					echo '<article class="doctor-card">';
					echo '<a href="' . get_permalink() . '">';

					if (has_post_thumbnail()) {
						echo get_the_post_thumbnail(get_the_ID(), 'medium');
					}

					echo '<h3>' . get_the_title() . '</h3>';

					$specials = get_the_terms(get_the_ID(), 'specialization');
					$specializations = '';
					if ($specials && !is_wp_error($specials)):
						foreach ($specials as $term) {
							$specializations .= $term->name . ', ';
						}
						$specializations = rtrim($specializations, ', ');
					endif;
					echo '</a>';
				
						echo '<div class="doctor-card__description">';
							echo '<span class="specialization">' . $specializations . '</span>';

							$experience = get_post_meta(get_the_ID(), 'doctor_experience', true);
							$price_from = get_post_meta(get_the_ID(), 'doctor_price_from', true);
							$rating = get_post_meta(get_the_ID(), 'doctor_rating', true);
							echo '<span class="experience">' . __('Стаж: ') . $experience . ' лет</span>';
							echo '<span class="price-from">' . __('Цена от: ') . $price_from . ' ₽</span>';
							echo '<span class="rating">' . __('Рейтинг: ') . $rating . ' ★</span>';
						echo '</div>';
					echo '</article>';

				endwhile;
				?>
			</div>

			<?php the_posts_pagination(array(
				'prev_text' => __('Предыдущая', 'medicine-theme'),
				'next_text' => __('Следующая', 'medicine-theme'),
			));

			wp_reset_postdata();

		else : ?>

			<p><?php _e('Врачей не найдено.', 'medicine-theme'); ?></p>

		<?php endif; ?>
	</main>
</main><!-- #main -->

<?php
get_footer();