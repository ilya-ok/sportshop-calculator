<?php defined( 'ABSPATH' ) || exit; ?>
<div class="ssc-results ssc-ufgrass-results" id="ssc-results-<?php echo $calc_id; ?>" aria-live="polite">
	<div class="ssc-summary-cards">
		<div class="ssc-summary-card"><?php echo $icon( 'roll' ); ?><span>Рулонов в раскладке:<strong class="ssc-res-rolls">— шт</strong></span></div>
		<div class="ssc-summary-card"><?php echo $icon( 'seams' ); ?><span>Длина швов:<strong class="ssc-summary-seams">— м.п.</strong></span><span class="ssc-res-seams" hidden></span></div>
		<div class="ssc-summary-card"><?php echo $icon( 'layers' ); ?><span>Площадь:<strong class="ssc-res-area">— м²</strong></span></div>
	</div>
	<p class="ssc-res-row-leftover ssc-leftover-note" style="display:none">Остаток материала: <span class="ssc-res-leftover"></span></p>
	<div class="ssc-estimate ssc-results--table">
		<div class="ssc-estimate-heading"><span>Материал</span><span>Количество</span><span class="ssc-estimate-product" hidden>Товар</span><span>Стоимость</span></div>
		<div class="ssc-result-row ssc-result-row--cost"><span class="ssc-result-label">Искусственная трава</span><span class="ssc-result-sub"><span class="ssc-result-val ssc-res-area">— м²</span></span><span class="ssc-result-price ssc-res-grass-cost">— ₽</span></div>
		<div class="ssc-result-row ssc-result-row--cost ssc-res-row-markup-area" style="display:none"><span class="ssc-result-label">Разметка поля</span><span class="ssc-result-sub"><span class="ssc-result-val ssc-res-markup-area-val">— м²</span></span><span class="ssc-result-price ssc-res-markup-cost">— ₽</span></div>
		<?php foreach ( array( 'tape' => 'Шовная лента', 'glue' => 'Клей' ) as $material => $label ) :
			$product_url = $calc[ $material . '_product_url' ] ?? '';
			if ( 0 === strpos( $product_url, '/' ) ) {
				$product_url = home_url( $product_url );
			}
			$product_url = esc_url( $product_url, array( 'http', 'https' ) );
			$product_text = $calc[ $material . '_product_text' ] ?? '';
			?>
		<div class="ssc-result-row ssc-result-row--extra ssc-result-row--cost ssc-res-<?php echo esc_attr( $material ); ?>-base">
			<span class="ssc-result-label"><label class="ssc-checkbox-label"><input type="checkbox" class="ssc-<?php echo esc_attr( $material ); ?>-check"><?php echo esc_html( $label ); ?></label></span>
			<span class="ssc-result-sub"><span class="ssc-material-base"><span class="ssc-result-label-sub ssc-<?php echo esc_attr( $material ); ?>-sub-label" style="display:none">Основные швы:</span> <span class="ssc-result-val ssc-res-<?php echo esc_attr( $material ); ?>-base-val"></span></span><span class="ssc-res-<?php echo esc_attr( $material ); ?>-markup" style="display:none"><span class="ssc-result-label-sub"> / Разметка:</span> <span class="ssc-result-val ssc-res-<?php echo esc_attr( $material ); ?>-markup-val"></span></span></span>
			<?php if ( '' !== $product_url ) : ?>
				<a class="ssc-result-product" href="<?php echo $product_url; ?>" hidden><?php echo esc_html( '' !== $product_text ? $product_text : $label ); ?></a>
			<?php endif; ?>
			<span class="ssc-result-price ssc-res-<?php echo esc_attr( $material ); ?>-base-cost">— ₽</span>
		</div>
		<?php endforeach; ?>
		<?php foreach ( array( 'sand' => 'Кварцевый песок', 'rubber' => 'Резиновая крошка' ) as $material => $label ) : ?>
			<?php if ( empty( $calc[ $material . '_enabled' ] ) ) { continue; } ?>
			<div class="ssc-result-row ssc-result-row--extra ssc-result-row--cost ssc-res-row-<?php echo esc_attr( $material ); ?>">
				<span class="ssc-result-label"><label class="ssc-checkbox-label"><input type="checkbox" class="ssc-<?php echo esc_attr( $material ); ?>-check"><?php echo esc_html( $label ); ?></label></span>
				<span class="ssc-result-sub"><span class="ssc-result-val ssc-res-<?php echo esc_attr( $material ); ?>">— кг</span></span><span class="ssc-result-price ssc-res-<?php echo esc_attr( $material ); ?>-cost">— ₽</span>
			</div>
		<?php endforeach; ?>
		<div class="ssc-total"><span>Итого:<small>Предварительный расчёт</small></span><span class="ssc-res-total">— ₽</span></div>
	</div>
</div>
