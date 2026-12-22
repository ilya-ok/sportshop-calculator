<?php
/** UFgrass calculator for standalone pages and product tabs. */
defined( 'ABSPATH' ) || exit;

$calc_id = esc_attr( $calc['id'] );
$product = $product ?? null;
$config = $this->get_calc_js_config( $calc, $product );
$calc_json = wp_json_encode( $config );
$step = $product ? 1 : 3;
$roll = $config['product'] ?? array();
$icon_url = SSC_PLUGIN_URL . 'assets/images/calculator-icons.svg';
$icon = static function ( $name ) use ( $icon_url ) {
	return '<svg class="ssc-ui-icon" aria-hidden="true" focusable="false"><use href="' . esc_url( $icon_url . '#' . $name ) . '"></use></svg>';
};
if ( ! $product ) {
	$subcategories = array();
	foreach ( $calc['subcategory_slugs'] ?? array() as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$subcategories[] = $term;
		}
	}
	$category_view = static function ( $term ) {
		$slug = $term->slug;
		foreach ( array(
			'mini' => array( 'mini-football', 'Мини-футбол' ),
			'futbol' => array( 'football', 'Футбол' ),
			'tennis' => array( 'tennis', 'Теннис' ),
			'hokk' => array( 'hockey', 'Хоккей с мячом' ),
			'golf' => array( 'golf', 'Гольф' ),
			'landshaft' => array( 'grass', 'Ландшафтная трава' ),
		) as $fragment => $view ) {
			if ( false !== strpos( $slug, $fragment ) ) {
				return $view;
			}
		}
		return array( 'grass', $term->name );
	};
	usort( $subcategories, static function ( $a, $b ) use ( $category_view ) {
		$order = array( 'football' => 0, 'mini-football' => 1, 'tennis' => 2, 'hockey' => 3, 'golf' => 4, 'grass' => 5 );
		return $order[ $category_view( $a )[0] ] <=> $order[ $category_view( $b )[0] ];
	} );
}
$phone = $email = '';
if ( class_exists( '\SportShop\Admin\ContactInfo' ) ) {
	$contact = \SportShop\Admin\ContactInfo::get_instance();
	$phone = $contact->get_option( 'header_phone' );
	$email = $contact->get_option( 'header_email' );
}
$canvas_image = $this->make_absolute_url( $calc['canvas_image'] ?? '' );
$has_markup = ! empty( $calc['markup_enabled'] );
?>
<div class="ssc-calculator ssc-calculator--<?php echo $product ? 'product' : 'category'; ?> ssc-calculator--ufgrass" data-calc-id="<?php echo $calc_id; ?>" data-config="<?php echo esc_attr( $calc_json ); ?>">
	<?php if ( ! $product ) : ?>
	<p class="ssc-intro">Рассчитайте количество искусственной травы и комплектующих.</p>
	<section class="ssc-step ssc-step--subcategory ssc-ui-categories" aria-labelledby="ssc-category-heading-<?php echo $calc_id; ?>">
		<h2 class="ssc-section-title" id="ssc-category-heading-<?php echo $calc_id; ?>"><span class="ssc-step-number">01</span>Категория покрытия</h2>
		<div class="ssc-step__content">
			<label class="screen-reader-text" for="ssc-subcategory-<?php echo $calc_id; ?>">Категория покрытия</label>
			<select class="ssc-subcategory-select" id="ssc-subcategory-<?php echo $calc_id; ?>">
				<option value="">— Выберите категорию —</option>
				<?php foreach ( $subcategories as $term ) : ?>
					<option value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></option>
				<?php endforeach; ?>
			</select>
			<div class="ssc-category-tiles" role="group" aria-label="Категория покрытия">
				<?php foreach ( $subcategories as $term ) : $view = $category_view( $term ); ?>
					<button class="ssc-category-tile" type="button" data-category="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false">
						<?php echo $icon( $view[0] ); ?><span><?php echo esc_html( $view[1] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="ssc-step ssc-step--filter ssc-ui-panel" id="ssc-filter-step-<?php echo $calc_id; ?>">
		<h2 class="ssc-section-title" id="ssc-filter-title-<?php echo $calc_id; ?>"><span class="ssc-step-number">02</span>Параметры покрытия</h2>
		<div class="ssc-step__placeholder" id="ssc-filter-placeholder-<?php echo $calc_id; ?>"><p class="ssc-placeholder-text">Выберите категорию покрытия выше.</p></div>
		<div class="ssc-step__content" id="ssc-filter-content-<?php echo $calc_id; ?>" style="display:none">
			<div class="ssc-filter-wrap" id="ssc-filter-wrap-<?php echo $calc_id; ?>" aria-live="polite"></div>
			<button type="button" class="ssc-select-product-btn" id="ssc-select-product-btn-<?php echo $calc_id; ?>" style="display:none" aria-haspopup="dialog">
				<span class="ssc-select-product-btn__label"><span class="ssc-select-product-btn__text">Выберите покрытие</span><span class="ssc-select-product-btn__count" id="ssc-product-count-<?php echo $calc_id; ?>">0</span><span class="ssc-product-count-label">вариантов</span></span><span class="ssc-select-product-btn__arrow"></span>
			</button>
			<div class="ssc-products-list" id="ssc-products-<?php echo $calc_id; ?>" style="display:none"></div>
			<div class="ssc-selected-product" hidden>
				<img class="ssc-selected-product__image" alt="">
				<div class="ssc-selected-product__details"><span>Выбранное покрытие</span><strong class="ssc-selected-product__name"></strong></div>
				<span class="ssc-selected-product__price"></span>
				<button type="button" class="ssc-change-product">Изменить покрытие</button>
			</div>
			<p class="ssc-ui-hint ssc-select-product-hint">Выберите модель для продолжения расчёта.</p>
		</div>
	</section>

	<?php endif; ?>

	<section class="ssc-roll-params-wrap ssc-step ssc-step--roll ssc-ui-panel" id="ssc-roll-<?php echo $calc_id; ?>">
		<h2 class="ssc-section-title"><span class="ssc-step-number"><?php echo esc_html( sprintf( '%02d', $step++ ) ); ?></span>Параметры рулона</h2>
		<div class="ssc-step__content"><div class="ssc-roll-params">
			<?php foreach ( array( 'width' => 'Ширина рулона:', 'length' => 'Длина рулона:' ) as $dimension => $label ) :
				$values = $roll[ $dimension . 's' ] ?? array();
				$is_length = 'length' === $dimension;
				$label_id = $is_length ? 'length' : 'roll';
				?>
				<div class="ssc-roll-row<?php echo $is_length ? ' ssc-length-field' : ''; ?>">
					<span class="ssc-roll-row__label" id="ssc-<?php echo esc_attr( $label_id ); ?>-label-<?php echo $calc_id; ?>"><?php echo esc_html( $label ); ?></span>
					<div class="ssc-width-list<?php echo $values ? ' ssc-width-list--has-data' : ''; ?>" id="ssc-<?php echo esc_attr( $dimension ); ?>-<?php echo $calc_id; ?>">
						<?php if ( count( $values ) > 1 ) : ?>
							<?php foreach ( $values as $index => $value ) : ?>
								<label class="ssc-radio-btn<?php echo 0 === $index ? ' ssc-radio-btn--active' : ''; ?>">
									<input type="radio" name="ssc_<?php echo esc_attr( $dimension ); ?>_<?php echo $calc_id; ?>" value="<?php echo esc_attr( $value ); ?>" <?php checked( 0, $index ); ?>>
									<?php echo esc_html( ssc_attr_display( $value ) . ' м' ); ?>
								</label>
							<?php endforeach; ?>
						<?php elseif ( $values ) : ?>
							<span class="ssc-<?php echo esc_attr( $dimension ); ?>-val"><?php echo esc_html( ssc_attr_display( $values[0] ) . ' м' ); ?></span>
						<?php elseif ( $product || $is_length ) : ?>
							<span class="ssc-<?php echo esc_attr( $dimension ); ?>-val">—</span>
						<?php else : ?>
							<span class="ssc-placeholder">Сначала выберите покрытие</span>
						<?php endif; ?>
					</div>
					<?php if ( $is_length ) : ?><input type="hidden" id="ssc-length-input-<?php echo $calc_id; ?>" value="<?php echo esc_attr( $roll['defaultLength'] ?? 0 ); ?>"><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div></div>
	</section>

	<section class="ssc-dimensions-wrap ssc-step ssc-step--dims ssc-ui-panel">
		<h2 class="ssc-section-title"><span class="ssc-step-number"><?php echo esc_html( sprintf( '%02d', $step++ ) ); ?></span>Размеры площадки</h2>
		<div class="ssc-step__content"><div class="ssc-dims-and-canvas ssc-field-preview">
			<div class="ssc-dims-fields">
				<div class="ssc-dims-inputs">
				<?php foreach ( array( 'length' => 'Длина, м:', 'width' => 'Ширина, м:' ) as $dimension => $label ) : ?>
					<?php if ( 'width' === $dimension ) : ?><span class="ssc-dims-x" aria-hidden="true">×</span><?php endif; ?>
					<div class="ssc-field-group"><label for="ssc-area-<?php echo esc_attr( $dimension . '-' . $calc['id'] ); ?>"><?php echo esc_html( $label ); ?></label><div class="ssc-counter">
						<button type="button" class="ssc-counter__btn ssc-counter__minus" aria-label="Уменьшить <?php echo 'length' === $dimension ? 'длину' : 'ширину'; ?>"><span aria-hidden="true">−</span></button>
						<input id="ssc-area-<?php echo esc_attr( $dimension . '-' . $calc['id'] ); ?>" type="number" class="ssc-counter__val ssc-area-<?php echo esc_attr( $dimension ); ?>" name="ssc_area_<?php echo esc_attr( $dimension . '_' . $calc['id'] ); ?>" value="0" min="0" step="1" inputmode="decimal">
						<button type="button" class="ssc-counter__btn ssc-counter__plus" aria-label="Увеличить <?php echo 'length' === $dimension ? 'длину' : 'ширину'; ?>"><span aria-hidden="true">+</span></button>
					</div></div>
				<?php endforeach; ?>
				</div>
				<div class="ssc-dims-output">
					<span class="ssc-dims-x" aria-hidden="true">=</span><div class="ssc-dims-eq">Площадь: <strong><span class="ssc-area-result">0</span> м²</strong></div>
				</div>
			</div>
			<div class="ssc-canvas-wrap"><?php if ( $canvas_image ) : ?><img class="ssc-canvas-bg" src="<?php echo esc_url( $canvas_image ); ?>" alt="Схема покрытия площадки"><?php endif; ?><canvas class="ssc-canvas" width="730" height="365" aria-label="Предварительная схема раскладки рулонов"></canvas></div>
			<div class="ssc-field-measure ssc-field-measure--width"><span class="ssc-measure-width">— м</span></div>
			<div class="ssc-field-measure ssc-field-measure--length"><span class="ssc-measure-length">— м</span></div>
		</div><p class="ssc-ui-hint ssc-preview-caption">Предварительная схема раскладки рулонов.</p></div>
	</section>

	<?php if ( $has_markup ) : ?>
	<section class="ssc-markup-type-wrap ssc-step ssc-step--markup ssc-ui-panel">
		<h2 class="ssc-section-title"><span class="ssc-step-number"><?php echo esc_html( sprintf( '%02d', $step++ ) ); ?></span>Разметка поля</h2>
		<div class="ssc-step__content"><div class="ssc-markup-type-list">
			<?php foreach ( array( 'none' => 'Без разметки', 'football' => 'Футбол', 'mini-football' => 'Мини-футбол', 'tennis' => 'Теннис', 'hockey' => 'Хоккей' ) as $type => $label ) : ?>
				<label class="ssc-radio-btn<?php echo 'none' === $type ? ' ssc-radio-btn--active' : ''; ?>"><input type="radio" name="ssc_markup_type_<?php echo $calc_id; ?>" value="<?php echo esc_attr( $type ); ?>" <?php checked( 'none', $type ); ?>><span class="ssc-markup-tile-body"><?php echo $icon( $type ); ?><span><?php echo esc_html( $label ); ?></span></span></label>
			<?php endforeach; ?>
		</div><p class="ssc-ui-hint ssc-markup-hint">Разметка учитывается отдельно в итоговом расчёте.</p></div>
	</section>
	<?php endif; ?>

	<section class="ssc-results-wrap ssc-step ssc-step--results" id="ssc-results-section-<?php echo $calc_id; ?>">
		<h2 class="ssc-section-title"><span class="ssc-step-number"><?php echo esc_html( sprintf( '%02d', $step++ ) ); ?></span>Комплектующие и результаты</h2>
		<div class="ssc-step__content">
			<?php include __DIR__ . '/grass-results.php'; ?>
		</div>
	</section>

	<aside class="ssc-help-strip"><?php echo $icon( 'info' ); ?><div><strong>Нужна помощь с расчётом?</strong><p>Поможем подобрать комплектующие и проверить параметры.</p></div>
		<?php if ( $email ) : ?><a class="ssc-help-email" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo $icon( 'mail' ); ?><?php echo esc_html( $email ); ?></a><?php endif; ?>
		<?php if ( $phone ) : ?><a class="ssc-help-phone" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+\d]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
	</aside>

	<?php if ( ! $product ) : ?>
	<div class="ssc-product-dialog" id="ssc-product-dialog-<?php echo $calc_id; ?>" style="display:none" role="dialog" aria-modal="true" aria-labelledby="ssc-product-dialog-title-<?php echo $calc_id; ?>">
		<header class="ssc-product-dialog__header"><h2 id="ssc-product-dialog-title-<?php echo $calc_id; ?>">Выбор покрытия</h2><p class="ssc-product-dialog__subtitle"></p></header>
		<div class="ssc-product-dialog__list"></div>
		<footer class="ssc-product-dialog__footer"><span class="ssc-product-dialog__count"></span><button type="button" class="ssc-product-confirm" disabled>Выбрать покрытие</button></footer>
	</div>
	<?php endif; ?>
	<?php include __DIR__ . '/grass-kp-form.php'; ?>
</div>
