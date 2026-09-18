<?php
/**
 * Header
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$line_url  = esc_url( luckup_get( 'luckup_line_url', 'https://line.me/R/ti/p/@624qxjzs?oat_content=urlluckup_get( 'luckup_line_url', '#' )ts=11141516' ) );
$cta_text  = esc_html( luckup_get( 'luckup_cta_text', 'LINEで無料相談する' ) );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="format-detection" content="telephone=no">
<?php if ( is_front_page() ) : ?>
<meta name="description" content="<?php echo esc_attr( luckup_get( 'luckup_meta_description', '南城市のパーソナルジム LUCK UP GYM' ) ); ?>">
<?php endif; ?>

<!-- OGP -->
<meta property="og:type" content="<?php echo is_front_page() ? 'website' : 'article'; ?>">
<meta property="og:title" content="<?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?>">
<meta property="og:description" content="<?php echo esc_attr( luckup_get( 'luckup_meta_description', '' ) ); ?>">
<meta property="og:url" content="<?php echo esc_url( home_url( $_SERVER['REQUEST_URI'] ) ); ?>">
<meta property="og:image" content="<?php echo esc_url( luckup_get( 'luckup_ogp_image', LUCKUP_URI . '/assets/img/ogp.jpg' ) ); ?>">
<meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
<meta property="og:locale" content="ja_JP">
<meta name="twitter:card" content="summary_large_image">

<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ======== HEADER ======== -->
<header class="site-header" id="site-header" role="banner">
	<div class="header__inner">
		<!-- Logo -->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo" aria-label="LUCK UP GYM ホーム">
			<?php if ( has_custom_logo() ) :
				the_custom_logo();
			else : ?>
				<span class="header__logo-text">
					<span class="header__logo-main">LUCK UP</span>
					<span class="header__logo-sub">GYM</span>
				</span>
			<?php endif; ?>
		</a>

		<!-- Desktop Navigation -->
		<nav class="header__nav" id="header-nav" role="navigation" aria-label="メインメニュー">
			<ul class="header__nav-list">
				<li><a href="#hero">ホーム</a></li>
				<li><a href="#strengths">特徴</a></li>
				<li><a href="#pricing">料金</a></li>
				<li><a href="#flow">流れ</a></li>
				<li><a href="#access">アクセス</a></li>
			</ul>
		</nav>

		<!-- Header CTA -->
		<a href="<?php echo $line_url; ?>" class="header__cta btn btn--line" target="_blank" rel="noopener noreferrer">
			<svg class="icon-line" viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.104-.51-.281l-2.443-3.283v2.937c0 .349-.282.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.27.173-.51.43-.596.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.346 0 .631.285.631.63v4.771zm-5.741 0c0 .349-.285.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.63H4.917c-.345 0-.63-.281-.63-.63V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
			<?php echo $cta_text; ?>
		</a>

		<!-- Mobile Menu Toggle -->
		<button class="header__burger" id="burger-btn" type="button"
				aria-label="メニューを開く" aria-expanded="false" aria-controls="mobile-menu">
			<span></span><span></span><span></span>
		</button>
	</div>

	<!-- Mobile Menu -->
	<div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="モバイルメニュー" hidden>
		<div class="mobile-menu__overlay" id="mobile-overlay"></div>
		<div class="mobile-menu__panel">
			<button class="mobile-menu__close" id="mobile-close" type="button" aria-label="メニューを閉じる">&times;</button>
			<nav aria-label="モバイルナビゲーション">
				<ul class="mobile-menu__list">
					<li><a href="#hero">ホーム</a></li>
					<li><a href="#strengths">特徴</a></li>
					<li><a href="#pricing">料金</a></li>
					<li><a href="#flow">流れ</a></li>
					<li><a href="#access">アクセス</a></li>
				</ul>
			</nav>
			<a href="<?php echo $line_url; ?>" class="btn btn--line btn--full mobile-menu__cta" target="_blank" rel="noopener noreferrer">
				<svg class="icon-line" viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.104-.51-.281l-2.443-3.283v2.937c0 .349-.282.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.27.173-.51.43-.596.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.346 0 .631.285.631.63v4.771zm-5.741 0c0 .349-.285.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.63H4.917c-.345 0-.63-.281-.63-.63V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
				<?php echo $cta_text; ?>
			</a>
		</div>
	</div>
</header>

<!-- Mobile Fixed CTA Bar -->
<div class="fixed-cta" id="fixed-cta" role="complementary" aria-label="お問い合わせバー">
	<a href="<?php echo $line_url; ?>" class="fixed-cta__btn" target="_blank" rel="noopener noreferrer">
		<svg class="icon-line" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.104-.51-.281l-2.443-3.283v2.937c0 .349-.282.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.27.173-.51.43-.596.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.346 0 .631.285.631.63v4.771zm-5.741 0c0 .349-.285.63-.631.63-.345 0-.627-.281-.627-.63V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.63H4.917c-.345 0-.63-.281-.63-.63V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
		<span><?php echo $cta_text; ?></span>
	</a>
	<a href="#pricing" class="fixed-cta__sub">無料体験を予約する</a>
</div>
