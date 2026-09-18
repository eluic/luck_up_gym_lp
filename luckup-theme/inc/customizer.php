<?php
/**
 * Theme Customizer — 全セクション設定
 *
 * @package LuckUp
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {

	/* ============================================================== */
	/*  Panel: LUCK UP GYM 設定                                       */
	/* ============================================================== */
	$wp_customize->add_panel( 'luckup_panel', array(
		'title'    => 'LUCK UP GYM 設定',
		'priority' => 30,
	) );

	/* helper -------------------------------------------------------- */
	$add = function ( $section_id, $section_title, $fields, $priority = 10 )
		use ( $wp_customize ) {

		$wp_customize->add_section( $section_id, array(
			'title'    => $section_title,
			'panel'    => 'luckup_panel',
			'priority' => $priority,
		) );

		foreach ( $fields as $id => $args ) {
			$type     = $args['type'] ?? 'text';
			$default  = $args['default'] ?? '';
			$label    = $args['label'] ?? $id;
			$desc     = $args['description'] ?? '';

			$wp_customize->add_setting( $id, array(
				'default'           => $default,
				'sanitize_callback' => $args['sanitize'] ?? 'sanitize_text_field',
				'transport'         => 'refresh',
			) );

			$control_args = array(
				'label'       => $label,
				'description' => $desc,
				'section'     => $section_id,
				'type'        => $type,
			);

			if ( $type === 'image' ) {
				$wp_customize->add_control( new WP_Customize_Image_Control(
					$wp_customize, $id, array(
						'label'   => $label,
						'section' => $section_id,
					)
				) );
			} elseif ( $type === 'textarea' ) {
				$control_args['type'] = 'textarea';
				$wp_customize->add_control( $id, $control_args );
			} else {
				$wp_customize->add_control( $id, $control_args );
			}
		}
	};

	/* ============================================================== */
	/*  Section 1: LINE / CTA 設定                                     */
	/* ============================================================== */
	$add( 'luckup_cta', 'LINE / CTA 設定', array(
		'luckup_line_url' => array(
			'label'   => 'LINE リンク URL',
			'default' => 'https://line.me/R/ti/p/@624qxjzs?oat_content=url'default' => 'https://lin.ee/xxxxxxxxx'ts=11141516',
		),
		'luckup_cta_text' => array(
			'label'   => 'CTA ボタン文言',
			'default' => 'LINEで無料相談する',
		),
		'luckup_cta_sub_text' => array(
			'label'   => 'CTA サブ文言',
			'default' => '無料体験・カウンセリング受付中',
		),
		'luckup_offer_text' => array(
			'label'    => 'オファー文言',
			'default'  => '🎁 今だけ 入会金無料 ＋ 整体1回プレゼント',
			'sanitize' => 'wp_kses_post',
		),
	), 10 );

	/* ============================================================== */
	/*  Section 2: ファーストビュー                                     */
	/* ============================================================== */
	$add( 'luckup_hero', 'ファーストビュー', array(
		'luckup_hero_image' => array(
			'label' => 'FV 背景画像',
			'type'  => 'image',
		),
		'luckup_hero_catch' => array(
			'label'    => 'キャッチコピー',
			'default'  => '初心者女性でも安心' . "\n" . '3ヶ月で変わるパーソナルジム',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'luckup_hero_sub' => array(
			'label'    => 'サブコピー',
			'default'  => '運動が苦手でも大丈夫。"鍛える×整える"で無理なく理想の身体へ',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	), 20 );

	/* ============================================================== */
	/*  Section 3: お悩み                                              */
	/* ============================================================== */
	$add( 'luckup_concerns', 'お悩みリスト', array(
		'luckup_concern_1' => array( 'label' => 'お悩み①', 'default' => '運動が続かない…' ),
		'luckup_concern_2' => array( 'label' => 'お悩み②', 'default' => '何をすればいいかわからない' ),
		'luckup_concern_3' => array( 'label' => 'お悩み③', 'default' => '食事制限が不安…' ),
		'luckup_concern_4' => array( 'label' => 'お悩み④', 'default' => '年齢とともに体型が崩れてきた' ),
		'luckup_concern_5' => array( 'label' => 'お悩み⑤', 'default' => '肩こり・腰痛がつらい' ),
	), 30 );

	/* ============================================================== */
	/*  Section 4: 強みカード                                          */
	/* ============================================================== */
	for ( $i = 1; $i <= 4; $i++ ) {
		$defaults = array(
			1 => array( 'title' => '初心者・女性が8割', 'desc' => '会員の8割が運動初心者・女性です。一人ひとりのペースに合わせた指導で、無理なくスタートできます。' ),
			2 => array( 'title' => '整体 × トレーニング', 'desc' => '「鍛える」だけでなく「整える」。トレーニングと整体を組み合わせた独自メソッドで、体の不調も改善。' ),
			3 => array( 'title' => '無理な食事制限なし', 'desc' => '極端な食事制限は行いません。生活に寄り添ったアドバイスで、リバウンドしにくい食習慣を身につけます。' ),
			4 => array( 'title' => '通いやすい料金設定', 'desc' => '1回あたり¥4,250〜。パーソナルジムなのにリーズナブル。ペアトレーニングならさらにお得。' ),
		);
		$add( "luckup_strength_{$i}", "強み カード{$i}", array(
			"luckup_strength_{$i}_icon"  => array( 'label' => 'アイコン（SVG or img URL）', 'default' => '' ),
			"luckup_strength_{$i}_title" => array( 'label' => 'タイトル', 'default' => $defaults[ $i ]['title'] ),
			"luckup_strength_{$i}_desc"  => array(
				'label'    => '説明文',
				'default'  => $defaults[ $i ]['desc'],
				'type'     => 'textarea',
				'sanitize' => 'sanitize_textarea_field',
			),
		), 40 + $i );
	}

	/* ============================================================== */
	/*  Section 5: Before / After                                     */
	/* ============================================================== */
	for ( $i = 1; $i <= 3; $i++ ) {
		$add( "luckup_ba_{$i}", "Before/After {$i}", array(
			"luckup_ba_{$i}_label"   => array( 'label' => 'ラベル（例: 30代女性）', 'default' => '' ),
			"luckup_ba_{$i}_result"  => array( 'label' => '結果（例: −5kg / 姿勢改善）', 'default' => '' ),
			"luckup_ba_{$i}_period"  => array( 'label' => '期間（例: 3ヶ月）', 'default' => '' ),
			"luckup_ba_{$i}_before"  => array( 'label' => 'Before 画像', 'type' => 'image' ),
			"luckup_ba_{$i}_after"   => array( 'label' => 'After 画像', 'type' => 'image' ),
			"luckup_ba_{$i}_comment" => array(
				'label'    => 'お客様の声',
				'type'     => 'textarea',
				'sanitize' => 'sanitize_textarea_field',
			),
		), 50 + $i );
	}

	/* ============================================================== */
	/*  Section 6: FAQ                                                */
	/* ============================================================== */
	$faq_defaults = array(
		1 => array( 'q' => '運動初心者でも大丈夫ですか？', 'a' => 'はい、会員の8割が運動初心者です。お客様のレベルに合わせたメニューを作成しますのでご安心ください。' ),
		2 => array( 'q' => '食事制限は厳しいですか？', 'a' => '無理な食事制限は行いません。日常生活に取り入れやすいアドバイスで、健康的に変わっていけます。' ),
		3 => array( 'q' => 'どれくらいで効果を実感できますか？', 'a' => '早い方で1〜2ヶ月で変化を実感されています。3ヶ月で見た目にも大きな変化が現れます。' ),
		4 => array( 'q' => '整体だけの利用もできますか？', 'a' => 'はい、整体のみのご利用も可能です。1回¥5,000で承っております。' ),
		5 => array( 'q' => '駐車場はありますか？', 'a' => 'はい、専用駐車場（9番・10番）をご利用いただけます。' ),
	);
	for ( $i = 1; $i <= 5; $i++ ) {
		$add( "luckup_faq_{$i}", "FAQ {$i}", array(
			"luckup_faq_{$i}_q" => array( 'label' => '質問', 'default' => $faq_defaults[ $i ]['q'] ),
			"luckup_faq_{$i}_a" => array(
				'label'    => '回答',
				'default'  => $faq_defaults[ $i ]['a'],
				'type'     => 'textarea',
				'sanitize' => 'sanitize_textarea_field',
			),
		), 60 + $i );
	}

	/* ============================================================== */
	/*  Section 7: トレーナー                                          */
	/* ============================================================== */
	$add( 'luckup_trainer', 'トレーナー紹介', array(
		'luckup_trainer_name' => array(
			'label'   => '名前',
			'default' => '具志堅 瑛祐',
		),
		'luckup_trainer_role' => array(
			'label'   => '肩書き',
			'default' => 'パーソナルトレーナー / 整体師',
		),
		'luckup_trainer_message' => array(
			'label'    => '想い（メッセージ）',
			'default'  => '健康を通して人生を変えるサポートをしたい',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'luckup_trainer_bio' => array(
			'label'    => 'プロフィール文',
			'default'  => '沖縄県南城市出身。自身の体の悩みをきっかけにトレーニングと整体の道へ。「鍛える」と「整える」の両面からアプローチする独自メソッドで、多くのお客様の理想の身体づくりをサポートしています。',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'luckup_trainer_photo' => array(
			'label' => 'トレーナー写真',
			'type'  => 'image',
		),
		'luckup_trainer_instagram' => array(
			'label'   => 'Instagram URL',
			'default' => 'https://www.instagram.com/luck_up_gym/',
		),
	), 70 );

	/* ============================================================== */
	/*  Section 8: アクセス                                            */
	/* ============================================================== */
	$add( 'luckup_access', 'アクセス情報', array(
		'luckup_address' => array(
			'label'   => '住所',
			'default' => '〒901-1403 沖縄県南城市佐敷佐敷541-1 フラット T102',
		),
		'luckup_hours' => array(
			'label'   => '営業時間',
			'default' => '9:00〜23:00',
		),
		'luckup_closed' => array(
			'label'   => '定休日',
			'default' => '不定休',
		),
		'luckup_parking' => array(
			'label'   => '駐車場',
			'default' => '専用駐車場あり（9番・10番）',
		),
		'luckup_directions' => array(
			'label'    => '道順',
			'default'  => '与那原方面から佐敷小学校を過ぎて2番目の信号を左に曲がり、すぐ右に曲がります。ひとつ目のアパートを過ぎ、ふたつ目のアパートの102号室がジムになっております。',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'luckup_map_embed' => array(
			'label'       => 'Google Map 埋め込みURL',
			'default'     => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3581.8!2d127.77!3d26.35!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjbCsDIxJzAuMCJOIDEyN8KwNDYnMTIuMCJF!5e0!3m2!1sja!2sjp!4v1',
			'description' => 'Google Maps の iframe src を入力',
		),
	), 80 );

	/* ============================================================== */
	/*  Section 9: SEO / OGP                                          */
	/* ============================================================== */
	$add( 'luckup_seo', 'SEO / OGP 設定', array(
		'luckup_meta_description' => array(
			'label'    => 'meta description',
			'default'  => '南城市のパーソナルジム「LUCK UP GYM」。初心者・女性が8割。整体×トレーニングの独自メソッドで、無理なく理想の身体へ。今だけ入会金無料＋整体1回プレゼント。',
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'luckup_ogp_image' => array(
			'label' => 'OGP 画像',
			'type'  => 'image',
		),
	), 90 );

} );
