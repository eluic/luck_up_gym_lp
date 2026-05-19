<?php
/**
 * Section: FAQ — よくある質問
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$faq_defaults = array(
	1 => array( 'q' => '運動初心者でも大丈夫ですか？', 'a' => 'はい、会員の8割が運動初心者です。お客様のレベルに合わせたメニューを作成しますのでご安心ください。' ),
	2 => array( 'q' => '食事制限は厳しいですか？', 'a' => '無理な食事制限は行いません。日常生活に取り入れやすいアドバイスで、健康的に変わっていけます。' ),
	3 => array( 'q' => 'どれくらいで効果を実感できますか？', 'a' => '早い方で1〜2ヶ月で変化を実感されています。3ヶ月で見た目にも大きな変化が現れます。' ),
	4 => array( 'q' => '整体だけの利用もできますか？', 'a' => 'はい、整体のみのご利用も可能です。1回¥5,000で承っております。' ),
	5 => array( 'q' => '駐車場はありますか？', 'a' => 'はい、専用駐車場（9番・10番）をご利用いただけます。' ),
);
?>

<section class="faq" id="faq" aria-label="よくある質問">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">FAQ</p>
			<h2 class="section-header__title">よくある質問</h2>
		</div>

		<div class="faq__list" role="list">
			<?php for ( $i = 1; $i <= 5; $i++ ) :
				$q = esc_html( luckup_get( "luckup_faq_{$i}_q", $faq_defaults[ $i ]['q'] ) );
				$a = esc_html( luckup_get( "luckup_faq_{$i}_a", $faq_defaults[ $i ]['a'] ) );
				if ( ! $q ) continue;
			?>
			<details class="faq__item fade-up" style="--delay:<?php echo ( $i - 1 ) * 0.06; ?>s">
				<summary class="faq__question" role="listitem">
					<span class="faq__q-mark" aria-hidden="true">Q</span>
					<span class="faq__q-text"><?php echo $q; ?></span>
					<span class="faq__toggle" aria-hidden="true"></span>
				</summary>
				<div class="faq__answer">
					<span class="faq__a-mark" aria-hidden="true">A</span>
					<p><?php echo $a; ?></p>
				</div>
			</details>
			<?php endfor; ?>
		</div>
	</div>
</section>
