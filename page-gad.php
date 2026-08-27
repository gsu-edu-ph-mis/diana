<?php
/**
 * Template Name: GAD
 *
 * The template for displaying pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other "pages" on your WordPress site will use a different template.
 *
 * @package WordPress
 * @subpackage Diana
 * subpackage Diana 1.0
 */

get_header();

$gad_images_url = get_stylesheet_directory_uri() . '/images/gad/';

/*
 * The collage is laid out in two rows: four covers on top, five below.
 * Each row keeps its own tile proportions so the rows line up edge to edge.
 */
$gad_rows = array(
	array(
		'modifier' => 'gad-collage__row--four',
		'items'    => array(
			array(
				'file'  => '01-serbisyo-para-kay-juana.jpg',
				'link'  => 'https://drive.google.com/file/d/1dcwyA84P4ZLXgvae63ZyvhJzI9afKx36/preview',
				'title' => 'Serbisyo Para Kay Juana: Pampering Day to GSU Employees',
				'date'  => 'March 19, 2026',
			),
			array(
				'file'  => '02-nwmc-closing-program.jpg',
				'link'  => 'https://drive.google.com/file/d/1UkUdY2hm5x-L9-JZxL06DE6T0JMh0K5a/preview',
				'title' => 'National Women&#8217;s Month Celebration &#8212; Closing Program',
				'date'  => 'March 31, 2026',
			),
			array(
				'file'  => '03-gad-annual-accomplishment-report-fy-2025.jpg',
				'link'  => 'https://drive.google.com/file/d/1fPisXgWTIb7rRRGpJ2-IvZLxWB8iBaBg/preview',
				'title' => 'GAD Annual Accomplishment Report FY 2025',
				'date'  => 'May 28, 2026',
			),
			array(
				'file'  => '04-forum-on-women-inspiring-women.jpg',
				'link'  => 'https://drive.google.com/file/d/1PFMThyLm0YJsA5jv9YknogBZz6Q6krYB/preview',
				'title' => 'Forum on Women Inspiring Women',
				'date'  => 'March 11, 2026',
			),
		),
	),
	array(
		'modifier' => 'gad-collage__row--five',
		'items'    => array(
			array(
				'file'  => '05-expanded-maternity-leave-orientation.jpg',
				'link'  => 'https://drive.google.com/file/d/1rYSy9sN_AoZoHHCzo5sgAsTIYP9gacm5/preview',
				'title' => 'Orientation on Expanded Maternity Leave Law',
				'date'  => '',
			),
			array(
				'file'  => '06-zumba-fitness.jpg',
				'link'  => 'https://drive.google.com/file/d/11Q-FIfqsvxOTQVooOBcCGseDC_W-4nLH/preview',
				'title' => 'Move With Pride &#8212; Zumba Fitness',
				'date'  => 'June 25, 2026',
			),
			array(
				'file'  => '07-pride-month-forum.jpg',
				'link'  => 'https://drive.google.com/file/d/1ixC1Z4N_A94MsXlNquodvbJOaBvQ2GLC/preview',
				'title' => 'Call of Pride &#8212; Pride Month Forum',
				'date'  => 'June 24, 2026',
			),
			array(
				'file'  => '08-one-billion-rising-2026.jpg',
				'link'  => 'https://drive.google.com/file/d/1wtEjC7xinxg5n0w8aZ5dxqkBOp-TQeNy/preview',
				'title' => 'One Billion Rising 2026',
				'date'  => 'February 13, 2026',
			),
			array(
				'file'  => '09-national-womens-month-celebration.jpg',
				'link'  => 'https://drive.google.com/file/d/1A4RZl_DR4aYi8d8ldcdjLSRiJcln_-fj/preview',
				'title' => 'National Women&#8217;s Month Celebration &#8212; Kick Off Program',
				'date'  => 'March 4, 2026',
			),
		),
	),
);
?>
<div class="section section-page-title">
	<div class="container">
		<h1 class="page-title"><?php single_post_title(); ?></h1>
	</div>
</div>
<div class="site-content">
	<div class="container">
		<main id="main" class="pt-5 pb-5 text-left" role="main">

			<section class="gad-collage" aria-label="GAD accomplishment reports">
				<?php foreach ( $gad_rows as $row ) : ?>
				<div class="gad-collage__row <?php echo esc_attr( $row['modifier'] ); ?>">
					<?php foreach ( $row['items'] as $item ) : ?>
					<?php
					$image_url   = $gad_images_url . $item['file'];
					$plain_title = wp_strip_all_tags( html_entity_decode( $item['title'] ) );
					?>
					<a class="gad-tile"
						href="<?php echo esc_url( $item['link'] ); ?>"
						rel="noopener">
						<img class="gad-tile__image"
							src="<?php echo esc_url( $image_url ); ?>"
							alt="<?php echo esc_attr( $plain_title ); ?>"
							loading="lazy">
						<span class="gad-tile__overlay">
							<span class="gad-tile__title"><?php echo $item['title']; ?></span>
							<?php if ( '' !== $item['date'] ) : ?>
							<span class="gad-tile__date"><?php echo esc_html( $item['date'] ); ?></span>
							<?php endif; ?>
						</span>
					</a>
					<?php endforeach; ?>
				</div>
				<?php endforeach; ?>

				<div class="gad-banner">
					<span class="gad-banner__icon" aria-hidden="true">
						<svg viewBox="0 0 64 64" role="presentation" focusable="false">
							<g fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="30" cy="35" r="13"/>
								<path d="M30 48v12"/>
								<path d="M23 54h14"/>
								<path d="M40 25 53 12"/>
								<path d="M43 12h10v10"/>
							</g>
						</svg>
					</span>
					<span class="gad-banner__sparkle gad-banner__sparkle--left" aria-hidden="true">
						<svg viewBox="0 0 24 24" role="presentation" focusable="false">
							<path fill="currentColor" d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2z"/>
						</svg>
					</span>
					<span class="gad-banner__text">
						<span class="gad-banner__title">Gender and Development (GAD)</span>
						<span class="gad-banner__tagline">Equality. Empowerment. Inclusion.</span>
					</span>
					<span class="gad-banner__sparkle gad-banner__sparkle--right" aria-hidden="true">
						<svg viewBox="0 0 24 24" role="presentation" focusable="false">
							<path fill="currentColor" d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2z"/>
						</svg>
					</span>
					<span class="gad-banner__heart" aria-hidden="true">
						<svg viewBox="0 0 24 24" role="presentation" focusable="false">
							<path fill="currentColor" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
						</svg>
					</span>
				</div>
			</section>

		</main>
	</div><!-- .container -->
</div>
<?php get_footer(); ?>
