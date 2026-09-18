<?php
/**
 * Section: Access — アクセス
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$address    = esc_html( luckup_get( 'luckup_address', '〒901-1403 沖縄県南城市佐敷佐敷541-1 フラット T102' ) );
$hours      = esc_html( luckup_get( 'luckup_hours', '9:00〜23:00' ) );
$closed     = esc_html( luckup_get( 'luckup_closed', '不定休' ) );
$parking    = esc_html( luckup_get( 'luckup_parking', '専用駐車場あり（9番・10番）' ) );
$directions = esc_html( luckup_get( 'luckup_directions', '与那原方面から佐敷小学校を過ぎて2番目の信号を左に曲がり、すぐ右に曲がります。ひとつ目のアパートを過ぎ、ふたつ目のアパートの102号室がジムになっております。' ) );
$map_url    = luckup_get( 'luckup_map_embed', '' );
?>

<section class="access" id="access" aria-label="アクセス">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Access</p>
			<h2 class="section-header__title">アクセス</h2>
		</div>

		<div class="access__inner">
			<div class="access__info fade-up">
				<dl class="access__list">
					<div class="access__row">
						<dt>
							<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
							住所
						</dt>
						<dd><?php echo $address; ?></dd>
					</div>
					<div class="access__row">
						<dt>
							<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
							営業時間
						</dt>
						<dd><?php echo $hours; ?></dd>
					</div>
					<div class="access__row">
						<dt>
							<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
							定休日
						</dt>
						<dd><?php echo $closed; ?></dd>
					</div>
					<div class="access__row">
						<dt>
							<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="23 7 16 12 16 3"/></svg>
							駐車場
						</dt>
						<dd><?php echo $parking; ?></dd>
					</div>
				</dl>

				<?php if ( $directions ) : ?>
				<div class="access__directions">
					<h3>道順</h3>
					<p><?php echo nl2br( $directions ); ?></p>
				</div>
				<?php endif; ?>
			</div>

			<div class="access__map fade-up" style="--delay:.15s">
				<?php if ( $map_url ) : ?>
				<iframe src="<?php echo esc_url( $map_url ); ?>"
						width="100%" height="100%" style="border:0;" allowfullscreen=""
						loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
						title="LUCK UP GYM 地図"></iframe>
				<?php else : ?>
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3580.844462576469!2d127.7940596!3d26.1691945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd8d7e6e66f4ebdd%3A0x72e3d35507687616!2sLUCK%20UP%20GYM!5e0!3m2!1sja!2sjp!4v1789699881378!5m2!1sja!2sjp"
						width="100%" height="100%" style="border:0;" allowfullscreen=""
						loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
						title="LUCK UP GYM 地図"></iframe>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
