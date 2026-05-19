<?php
/**
 * Structured Data — LocalBusiness + FAQPage
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_head', function () {
	if ( ! is_front_page() ) return;

	/* ---- LocalBusiness ---- */
	$local = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'HealthAndBeautyBusiness',
		'name'        => 'LUCK UP GYM',
		'description' => esc_html( luckup_get( 'luckup_meta_description',
			'南城市のパーソナルジム「LUCK UP GYM」。整体×トレーニングで初心者女性も安心。' ) ),
		'url'         => home_url( '/' ),
		'telephone'   => '',
		'image'       => esc_url( luckup_get( 'luckup_ogp_image', LUCKUP_URI . '/assets/img/ogp.jpg' ) ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '佐敷佐敷541-1 フラット T102',
			'addressLocality' => '南城市',
			'addressRegion'   => '沖縄県',
			'postalCode'      => '901-1403',
			'addressCountry'  => 'JP',
		),
		'geo' => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => 26.350,
			'longitude' => 127.770,
		),
		'openingHoursSpecification' => array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
			'opens'     => '09:00',
			'closes'    => '23:00',
		),
		'priceRange'   => '¥4,250〜',
		'areaServed'   => array(
			'@type' => 'City',
			'name'  => '南城市',
		),
		'hasOfferCatalog' => array(
			'@type' => 'OfferCatalog',
			'name'  => 'パーソナルトレーニング',
			'itemListElement' => array(
				array(
					'@type' => 'Offer',
					'name'  => 'パーソナルトレーニング 3ヶ月コース',
					'price' => '37600',
					'priceCurrency' => 'JPY',
				),
				array(
					'@type' => 'Offer',
					'name'  => 'パーソナルトレーニング 6ヶ月コース',
					'price' => '108000',
					'priceCurrency' => 'JPY',
				),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $local, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

	/* ---- FAQPage ---- */
	$faqs = array();
	for ( $i = 1; $i <= 5; $i++ ) {
		$q = luckup_get( "luckup_faq_{$i}_q" );
		$a = luckup_get( "luckup_faq_{$i}_a" );
		if ( $q && $a ) {
			$faqs[] = array(
				'@type'          => 'Question',
				'name'           => esc_html( $q ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => esc_html( $a ),
				),
			);
		}
	}
	if ( $faqs ) {
		$faq_schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $faqs,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 5 );
