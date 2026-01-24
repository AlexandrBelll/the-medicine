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
        'post_type'      => 'doctor',      
        'posts_per_page' => 9,              
        'paged'          => $paged,         
    );

    if (!empty($_GET['specialization'])) {
        $query_args['tax_query'][] = array(
            'taxonomy' => 'specialization',
            'field'    => 'slug',
            'terms'    => $_GET['specialization']
        );
    }

    if (!empty($_GET['city'])) {
        $query_args['tax_query'][] = array(
            'taxonomy' => 'city',
            'field'    => 'slug',
            'terms'    => $_GET['city']
        );
    }

	if (!empty($_GET['sort'])) {
		switch ($_GET['sort']) {
			case 'rating_desc':
				$query_args['meta_key'] = 'doctor_rating';
				$query_args['orderby'] = 'meta_value_num';
				$query_args['order'] = 'DESC';
				break;
			case 'rating_asc':
				$query_args['meta_key'] = 'doctor_rating';
				$query_args['orderby'] = 'meta_value_num';
				$query_args['order'] = 'ASC';
				break;
			case 'price_asc':
				$query_args['meta_key'] = 'doctor_price_from';
				$query_args['orderby'] = 'meta_value_num';
				$query_args['order'] = 'ASC';
				break;
			case 'price_desc':
				$query_args['meta_key'] = 'doctor_price_from';
				$query_args['orderby'] = 'meta_value_num';
				$query_args['order'] = 'DESC';
				break;
			case 'experience_desc':
				$query_args['meta_key'] = 'doctor_experience';
				$query_args['orderby'] = 'meta_value_num';
				$query_args['order'] = 'DESC';
				break;
			case 'experience_asc':
				$query_args['meta_key'] = 'doctor_experience';
				$query_args['orderby'] = 'meta_value_num';
				$query_args['order'] = 'ASC';
				break;
		}
	}

    $doctor_query = new WP_Query($query_args);

    if ($doctor_query->have_posts()) : ?>

        <header class="page-header">
            <?php
            the_archive_title('<h1 class="page-title">', '</h1>');
            the_archive_description('<div class="archive-description">', '</div>');
            ?>
        </header><!-- .page-header -->

		<form method="GET" action="<?php echo esc_url(get_post_type_archive_link('doctor')); ?>" class="filter-form">
			<div class="filters">
				<input type="hidden" name="post_type" value="doctor"/>
				<label for="specialization-filter">Специализация:</label>
				<select name="specialization" id="specialization-filter">
					<option value="">Любая</option>
					<?php
					$terms = get_terms([
						'taxonomy' => 'specialization',
						'hide_empty' => false,
					]);
					foreach ($terms as $term) : ?>
						<option value="<?php echo $term->slug; ?>" <?php selected(isset($_GET['specialization']) && $_GET['specialization'] == $term->slug); ?>>
							<?php echo $term->name; ?>
						</option>
					<?php endforeach; ?>
				</select>

				<label for="city-filter">Город:</label>
				<select name="city" id="city-filter">
					<option value="">Любой</option>
					<?php
					$cities = get_terms([
						'taxonomy' => 'city',
						'hide_empty' => false,
					]);
					foreach ($cities as $city) : ?>
						<option value="<?php echo $city->slug; ?>" <?php selected(isset($_GET['city']) && $_GET['city'] == $city->slug); ?>>
							<?php echo $city->name; ?>
						</option>
					<?php endforeach; ?>
				</select>

				<label for="sort-filter">Сортировка:</label>
				<select name="sort" id="sort-filter">
					<option value="" <?php selected(!isset($_GET['sort'])); ?>>Любая</option>
					<optgroup label="Рейтинг">
						<option value="rating_desc" <?php selected(isset($_GET['sort']) && $_GET['sort'] == 'rating_desc'); ?>>
							По рейтингу ↓
						</option>
						<option value="rating_asc" <?php selected(isset($_GET['sort']) && $_GET['sort'] == 'rating_asc'); ?>>
							По рейтингу ↑
						</option>
					</optgroup>
					<optgroup label="Цена">
						<option value="price_asc" <?php selected(isset($_GET['sort']) && $_GET['sort'] == 'price_asc'); ?>>
							По цене ↑
						</option>
						<option value="price_desc" <?php selected(isset($_GET['sort']) && $_GET['sort'] == 'price_desc'); ?>>
							По цене ↓
						</option>
					</optgroup>
					<optgroup label="Стаж">
						<option value="experience_desc" <?php selected(isset($_GET['sort']) && $_GET['sort'] == 'experience_desc'); ?>>
							По стажу ↓
						</option>
						<option value="experience_asc" <?php selected(isset($_GET['sort']) && $_GET['sort'] == 'experience_asc'); ?>>
							По стажу ↑
						</option>
					</optgroup>
				</select>

				<button type="submit">Применить фильтры</button>
			</div>
		</form>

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

        <?php

        $pagination_args = [];
        if (isset($_GET['specialization'])) {
            $pagination_args['specialization'] = $_GET['specialization'];
        }
        if (isset($_GET['city'])) {
            $pagination_args['city'] = $_GET['city'];
        }
        if (isset($_GET['sort'])) {
            $pagination_args['sort'] = $_GET['sort'];
        }


        the_posts_pagination(array_merge([
            'prev_text' => __('Предыдущая', 'medicine-theme'),
            'next_text' => __('Следующая', 'medicine-theme'),
        ], $pagination_args));

        wp_reset_postdata();

    else : ?>

        <p><?php _e('Врачей не найдено.', 'medicine-theme'); ?></p>

    <?php endif; ?>
	

</main><!-- #main -->

<?php
get_footer();