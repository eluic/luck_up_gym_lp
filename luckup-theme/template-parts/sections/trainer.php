<?php
/**
 * Section: Trainer — トレーナー紹介
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$name      = esc_html( luckup_get( 'luckup_trainer_name', '具志堅 瑛祐' ) );
$role      = esc_html( luckup_get( 'luckup_trainer_role', 'パーソナルトレーナー / 整体師' ) );
$message   = esc_html( luckup_get( 'luckup_trainer_message', '健康を通して人生を変えるサポートをしたい' ) );
$bio       = esc_html( luckup_get( 'luckup_trainer_bio', '' ) );
$photo     = esc_url( luckup_get( 'luckup_trainer_photo', LUCKUP_URI . '/assets/img/trainer.jpg' ) );
$instagram = esc_url( luckup_get( 'luckup_trainer_instagram', 'https://www.instagram.com/luck_up_gym/' ) );
?>

<section class="trainer" id="trainer" aria-label="トレーナー紹介">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Trainer</p>
			<h2 class="section-header__title">トレーナー紹介</h2>
		</div>

		<div class="trainer__inner">
			<div class="trainer__photo fade-up">
				<img src="<?php echo $photo; ?>"
					 alt="トレーナー <?php echo $name; ?>"
					 loading="lazy" width="480" height="600">
			</div>

			<div class="trainer__info fade-up" style="--delay:.15s">
				<p class="trainer__role"><?php echo $role; ?></p>
				<h3 class="trainer__name"><?php echo $name; ?></h3>

				<blockquote class="trainer__message">
					<p>「<?php echo $message; ?>」</p>
				</blockquote>

				<?php if ( $bio ) : ?>
				<p class="trainer__bio"><?php echo nl2br( $bio ); ?></p>
				<?php endif; ?>

				<?php if ( $instagram ) : ?>
				<a href="<?php echo $instagram; ?>" class="trainer__sns" target="_blank" rel="noopener noreferrer">
					<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
					Instagramをフォロー
				</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
