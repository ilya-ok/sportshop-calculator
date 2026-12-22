<?php defined( 'ABSPATH' ) || exit; ?>
<div class="ssc-kp-btn-wrap"><button type="button" class="ssc-kp-btn">Оформить КП (PDF)</button><button type="button" class="ssc-kp-test-btn">Скачать PDF (тест)</button><div class="ssc-kp-error" style="display:none">Введите данные для расчёта</div></div>
<div class="ssc-modal" id="ssc-modal-<?php echo $calc_id; ?>" style="display:none">
	<div class="ssc-modal__overlay ssc-modal-close"></div>
	<div class="ssc-modal__box"><button type="button" class="ssc-modal__close ssc-modal-close" aria-label="Закрыть">×</button><h3>Получить коммерческое предложение</h3><p class="ssc-modal__desc">Заполните форму — мы отправим вам КП с подробным расчётом.</p>
		<form class="ssc-kp-form">
			<input type="hidden" name="ssc_calc_id" value="<?php echo $calc_id; ?>"><input type="hidden" name="ssc_nonce" value="<?php echo esc_attr( wp_create_nonce( 'ssc_frontend_nonce' ) ); ?>">
			<?php foreach ( array( 'product-name' => 'product_name', 'area' => 'area', 'rolls' => 'rolls', 'seams' => 'seams', 'glue' => 'glue', 'tape' => 'tape', 'total' => 'total' ) as $class => $name ) : ?>
				<input type="hidden" class="ssc-form-<?php echo esc_attr( $class ); ?>" name="<?php echo esc_attr( $name ); ?>" value="">
			<?php endforeach; ?>
			<?php foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign' ) as $name ) : ?><input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo isset( $_COOKIE[ $name ] ) ? esc_attr( wp_unslash( $_COOKIE[ $name ] ) ) : ''; ?>"><?php endforeach; ?>
			<div class="ssc-form-field"><input type="text" name="client_name" placeholder="Ваше имя" required class="ssc-input" aria-label="Ваше имя"></div>
			<div class="ssc-form-field"><input type="tel" name="client_phone" placeholder="Телефон" required class="ssc-input" aria-label="Телефон"></div>
			<div class="ssc-form-field"><input type="email" name="client_email" placeholder="Email" required class="ssc-input" aria-label="Email"></div>
			<button type="submit" class="ssc-submit-btn">Скачать КП (PDF)</button><div class="ssc-form-success" style="display:none">Заявка отправлена! КП загружается.</div>
			<p class="ssc-form-privacy">Отправляя данные, вы соглашаетесь с <a href="<?php echo esc_url( home_url( '/politika/' ) ); ?>" target="_blank" rel="noopener">политикой конфиденциальности</a>.</p>
		</form>
	</div>
</div>
