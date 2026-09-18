<?php
/**
 * Section: Pricing — 料金表
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$line_url   = esc_url( luckup_get( 'luckup_line_url', 'https://line.me/R/ti/p/@624qxjzs?oat_content=urlluckup_get( 'luckup_line_url', '#' )ts=11141516' ) );
$cta_text   = esc_html( luckup_get( 'luckup_cta_text', 'LINEで無料相談する' ) );
$offer      = luckup_get( 'luckup_offer_text', '🎁 今だけ 入会金無料 ＋ 整体1回プレゼント' );
?>

<section class="pricing" id="pricing" aria-label="料金メニュー">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Price</p>
			<h2 class="section-header__title">料金メニュー</h2>
		</div>

		<!-- 入会金 -->
		<div class="pricing__admission fade-up">
			<div class="pricing__admission-inner">
				<span class="pricing__admission-label">入会金</span>
				<span class="pricing__admission-price"><s>¥10,000</s></span>
				<span class="pricing__admission-free offer-badge">🎁 今だけ入会金<strong>無料</strong></span>
			</div>
		</div>

		<!-- Tabs -->
		<div class="pricing__tabs fade-up" role="tablist" aria-label="料金プラン切り替え">
			<button class="pricing__tab is-active" role="tab" aria-selected="true"
					aria-controls="tab-personal" id="tab-btn-personal" type="button">
				パーソナル
			</button>
			<button class="pricing__tab" role="tab" aria-selected="false"
					aria-controls="tab-pair" id="tab-btn-pair" type="button">
				ペア
			</button>
			<button class="pricing__tab" role="tab" aria-selected="false"
					aria-controls="tab-other" id="tab-btn-other" type="button">
				単発・その他
			</button>
		</div>

		<!-- Tab Panels -->
		<div class="pricing__panels">

			<!-- Personal Training -->
			<div class="pricing__panel is-active" id="tab-personal" role="tabpanel" aria-labelledby="tab-btn-personal">
				<p class="pricing__panel-label">マンツーマン指導</p>
				<div class="pricing__cards">

					<article class="price-card fade-up">
						<div class="price-card__header">
							<h3 class="price-card__name">3ヶ月コース</h3>
							<p class="price-card__sessions">全8回</p>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">37,600</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__per">1回あたり <strong>¥4,700</strong></p>
						</div>
					</article>

					<article class="price-card price-card--recommended fade-up" style="--delay:.1s">
						<div class="price-card__badge">おすすめ</div>
						<div class="price-card__header">
							<h3 class="price-card__name">6ヶ月コース</h3>
							<p class="price-card__sessions">全24回</p>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">108,000</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__per">1回あたり <strong>¥4,500</strong></p>
							<p class="price-card__saving">¥4,800 お得！</p>
						</div>
					</article>

					<article class="price-card fade-up" style="--delay:.2s">
						<div class="price-card__header">
							<h3 class="price-card__name">12ヶ月コース</h3>
							<p class="price-card__sessions">全48回</p>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">204,000</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__per">1回あたり <strong>¥4,250</strong></p>
							<p class="price-card__saving">¥21,600 お得！</p>
						</div>
					</article>

				</div>
			</div>

			<!-- Pair Training -->
			<div class="pricing__panel" id="tab-pair" role="tabpanel" aria-labelledby="tab-btn-pair" hidden>
				<p class="pricing__panel-label">お一人あたりの料金</p>
				<div class="pricing__cards">

					<article class="price-card fade-up">
						<div class="price-card__header">
							<h3 class="price-card__name">3ヶ月コース</h3>
							<p class="price-card__sessions">全8回</p>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">25,200</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__per">1回あたり <strong>¥3,150</strong></p>
						</div>
					</article>

					<article class="price-card price-card--recommended fade-up" style="--delay:.1s">
						<div class="price-card__badge">おすすめ</div>
						<div class="price-card__header">
							<h3 class="price-card__name">6ヶ月コース</h3>
							<p class="price-card__sessions">全24回</p>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">72,000</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__per">1回あたり <strong>¥3,000</strong></p>
							<p class="price-card__saving">¥3,600 お得！</p>
						</div>
					</article>

					<article class="price-card fade-up" style="--delay:.2s">
						<div class="price-card__header">
							<h3 class="price-card__name">12ヶ月コース</h3>
							<p class="price-card__sessions">全48回</p>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">139,200</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__per">1回あたり <strong>¥2,900</strong></p>
							<p class="price-card__saving">¥12,000 お得！</p>
						</div>
					</article>

				</div>
			</div>

			<!-- Other -->
			<div class="pricing__panel" id="tab-other" role="tabpanel" aria-labelledby="tab-btn-other" hidden>
				<div class="pricing__cards pricing__cards--other">

					<article class="price-card fade-up">
						<div class="price-card__header">
							<h3 class="price-card__name">ビジター（1回）</h3>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">7,500</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__note">入会不要でお試しいただけます</p>
						</div>
					</article>

					<article class="price-card fade-up" style="--delay:.1s">
						<div class="price-card__header">
							<h3 class="price-card__name">整体（1回）</h3>
						</div>
						<div class="price-card__body">
							<p class="price-card__total">¥<span class="price-card__amount">5,000</span><span class="price-card__tax">（税込）</span></p>
							<p class="price-card__note">整体のみのご利用も可能です</p>
						</div>
					</article>

				</div>
			</div>

		</div><!-- /.pricing__panels -->

		<!-- CTA after pricing -->
		<div class="section-cta fade-up">
			<p class="offer-badge offer-badge--lg"><?php echo wp_kses_post( $offer ); ?></p>
			<a href="<?php echo $line_url; ?>" class="btn btn--line btn--lg" target="_blank" rel="noopener noreferrer">
				<svg class="icon-line" viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.104-.51-.281l-2.443-3.283v2.937c0 .349-.282.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.27.173-.51.43-.596.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.346 0 .631.285.631.63v4.771zm-5.741 0c0 .349-.285.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.63H4.917c-.345 0-.63-.281-.63-.63V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
				まずは無料で相談する
			</a>
		</div>
	</div>
</section>
