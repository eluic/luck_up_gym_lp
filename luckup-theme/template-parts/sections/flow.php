<?php
/**
 * Section: Flow — 入会の流れ
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$steps = array(
	array(
		'icon'  => '<svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2"><rect x="8" y="6" width="32" height="36" rx="4"/><path d="M16 16h16M16 24h16M16 32h8"/><circle cx="36" cy="36" r="8" fill="#06C755" stroke="none"/><path d="M32 36h8M36 32v8" stroke="#fff" stroke-width="2"/></svg>',
		'title' => 'LINEで無料相談',
		'desc'  => 'まずはLINEでお気軽にご連絡ください。目標やお悩みをお聞かせください。',
	),
	array(
		'icon'  => '<svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2"><circle cx="24" cy="24" r="18"/><path d="M24 14v10l6 4"/><path d="M38 8l4-4M10 8L6 4" stroke-linecap="round"/></svg>',
		'title' => '無料カウンセリング',
		'desc'  => 'ご来店いただき、体の状態や目標を詳しくヒアリング。最適なプランをご提案します。',
	),
	array(
		'icon'  => '<svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 36V24l-4 4"/><path d="M24 36V16l-4 4"/><path d="M36 36V8l-4 4"/><line x1="6" y1="40" x2="42" y2="40" stroke-linecap="round"/></svg>',
		'title' => '無料体験トレーニング',
		'desc'  => '実際のトレーニングを体験。あなたに合った内容で安心してスタートできます。',
	),
	array(
		'icon'  => '<svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2"><path d="M24 4l4 8h8l-6 6 2 8-8-4-8 4 2-8-6-6h8z" fill="#C8A84E" stroke="none" opacity=".3"/><path d="M24 4l4 8h8l-6 6 2 8-8-4-8 4 2-8-6-6h8z"/><path d="M10 38h28M14 42h20"/></svg>',
		'title' => '入会・スタート',
		'desc'  => '納得いただけたらご入会。あなた専用のプログラムでトレーニング開始です！',
	),
);
?>

<section class="flow" id="flow" aria-label="入会の流れ">
	<div class="container">
		<div class="section-header fade-up">
			<p class="section-header__en">Flow</p>
			<h2 class="section-header__title">入会の流れ</h2>
		</div>

		<ol class="flow__steps">
			<?php foreach ( $steps as $index => $step ) : ?>
			<li class="flow__step fade-up" style="--delay:<?php echo $index * 0.1; ?>s">
				<div class="flow__step-icon" aria-hidden="true">
					<?php echo $step['icon']; ?>
				</div>
				<div class="flow__step-num" aria-hidden="true">STEP <?php echo $index + 1; ?></div>
				<h3 class="flow__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
				<p class="flow__step-desc"><?php echo esc_html( $step['desc'] ); ?></p>
			</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
