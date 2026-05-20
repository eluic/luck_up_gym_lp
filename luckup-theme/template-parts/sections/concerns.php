<?php
/**
 * Section: Concerns — お悩みパート
 *
 * SVG line-art icons in circular backgrounds (reference style)
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── お悩みデータ（テキスト + SVGアイコン） ── */
$concerns_data = array(
	1 => array(
		'default' => '運動が続かない…',
		'svg'     => '<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
			<path d="M20 44c0-6 4-11 12-11s12 5 12 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<circle cx="32" cy="24" r="6" stroke="currentColor" stroke-width="2"/>
			<path d="M18 36l-4 4m0 0l-4-4m4 4V28" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M46 36l4 4m0 0l4-4m-4 4V28" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M26 50h12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="2 3"/>
		</svg>',
	),
	2 => array(
		'default' => '何をすればいいかわからない',
		'svg'     => '<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
			<circle cx="32" cy="22" r="6" stroke="currentColor" stroke-width="2"/>
			<path d="M22 44c0-6 4-11 10-11s10 5 10 11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M38 16c1-2 2-3 4-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M26 16c-1-2-2-3-4-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<circle cx="48" cy="14" r="2.5" stroke="currentColor" stroke-width="1.5"/>
			<text x="47" y="17.5" font-size="5" font-weight="bold" fill="currentColor" text-anchor="middle" font-family="sans-serif">?</text>
			<circle cx="16" cy="14" r="2.5" stroke="currentColor" stroke-width="1.5"/>
			<text x="16" y="17.5" font-size="5" font-weight="bold" fill="currentColor" text-anchor="middle" font-family="sans-serif">?</text>
			<circle cx="32" cy="8" r="2.5" stroke="currentColor" stroke-width="1.5"/>
			<text x="32" y="11.5" font-size="5" font-weight="bold" fill="currentColor" text-anchor="middle" font-family="sans-serif">?</text>
		</svg>',
	),
	3 => array(
		'default' => '食事制限が不安…',
		'svg'     => '<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
			<ellipse cx="32" cy="40" rx="14" ry="7" stroke="currentColor" stroke-width="2"/>
			<path d="M18 40V36c0-3 6-6 14-6s14 3 14 6v4" stroke="currentColor" stroke-width="2"/>
			<path d="M26 36c1-4 3-7 6-7s5 3 6 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			<line x1="32" y1="26" x2="32" y2="22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			<path d="M29 24l3-3 3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			<line x1="24" y1="50" x2="40" y2="50" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M20 14l4 4m0-4l-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			<path d="M40 14l4 4m0-4l-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
		</svg>',
	),
	4 => array(
		'default' => '年齢とともに体型が崩れてきた',
		'svg'     => '<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
			<circle cx="24" cy="18" r="5" stroke="currentColor" stroke-width="2"/>
			<path d="M16 42c0-5 3-9 8-9s8 4 8 9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M19 42c0 0 1 4 5 4s5-4 5-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			<path d="M36 20h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M48 20l-3-3m3 3l-3 3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			<circle cx="44" cy="34" r="5" stroke="currentColor" stroke-width="2" stroke-dasharray="3 2"/>
			<path d="M38 50c0-4 2-7 6-7s6 3 6 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-dasharray="3 2"/>
			<path d="M34 48l-2 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
		</svg>',
	),
	5 => array(
		'default' => '肩こり・腰痛がつらい',
		'svg'     => '<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
			<circle cx="32" cy="16" r="6" stroke="currentColor" stroke-width="2"/>
			<path d="M32 22v12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M32 34l-6 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M32 34l6 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M22 28l10 2 10-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M22 28l-4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<path d="M42 28l4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			<circle cx="21" cy="24" r="2" fill="none" stroke="currentColor" stroke-width="1.5"/>
			<path d="M19 22l-2-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			<circle cx="43" cy="24" r="2" fill="none" stroke="currentColor" stroke-width="1.5"/>
			<path d="M45 22l2-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
			<circle cx="32" cy="34" r="2" fill="none" stroke="currentColor" stroke-width="1.5"/>
			<path d="M34 34l2 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
		</svg>',
	),
);

$concerns = array();
foreach ( $concerns_data as $i => $item ) {
	$text = luckup_get( "luckup_concern_{$i}", $item['default'] );
	if ( $text ) {
		$concerns[] = array(
			'text' => $text,
			'svg'  => $item['svg'],
		);
	}
}
?>

<section class="concerns" id="concerns" aria-label="こんなお悩みありませんか？">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Your Concerns</p>
			<h2 class="section-header__title">こんなお悩み<br class="sp-only">ありませんか？</h2>
		</div>

		<ul class="concerns__list" role="list">
			<?php foreach ( $concerns as $index => $concern ) : ?>
			<li class="concerns__item fade-up" style="--delay:<?php echo $index * 0.1; ?>s">
				<div class="concerns__icon-wrap">
					<?php echo $concern['svg']; ?>
				</div>
				<span class="concerns__text"><?php echo esc_html( $concern['text'] ); ?></span>
			</li>
			<?php endforeach; ?>
		</ul>

		<p class="concerns__closing fade-up">
			<strong>1つでも当てはまる方は、ぜひご覧ください</strong>
		</p>
	</div>
</section>
