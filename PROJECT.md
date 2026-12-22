# Sportshop Calculator — карта компонента

Проверено по локальным файлам 18.12.2026 (прежде всего рабочий дубль sportshop-gazon); версия иной установки может отличаться. Пути ниже относительно папки компонента. Перед изменением открыть только относящийся к задаче справочник, затем код.

Режим товара и категории, шорткод [ssc_calculator], UFgrass layout="ufgrass". Формулы сохранять при UI-правках. WooCommerce, pdfMake, данные атрибутов и пользовательской цены.
- sportshop-calculator.php, includes/class-ssc-frontend.php: render_shortcode(), render_category_calculator(), render_product_calculator(), render_calculator_core(), render_result_rows(), ajax_load_products(), ajax_load_category_attrs(), ajax_send_kp().
- assets/js/calculator.js — расчёты (рулоны, остатки, швы, материалы); assets/css/calculator-ufgrass.css — новый layout, templates/grass-calculator.php, grass-results.php, grass-kp-form.php — шаблоны.
- includes/class-ssc-admin.php, assets/js/admin.js — page=ssc-calculators (поля ссылок клея/ленты); class-ssc-calc-cards-admin.php, class-ssc-calc-card-widget.php — виджеты; опции ssc_calculators, ssc_calc_card_rules.
- Таблица выбора покрытия UFgrass: настройка `product_display_attrs` в `ssc_calculators`, `ajax_load_products()` формирует заголовки и значения; стили `.ssc-product-attributes-table` в `assets/css/calculator-ufgrass.css`.
Точечные справочники DOCS/CLAUDE-{admin,ajax,cache,data,formulas,frontend,gotchas}.md и DOCS/UFGRASS-REDESIGN.md (новая версия/история). Старый локальный маршрут /kalkulyator-iskusstvennogo-gazona/, новый /kalkulyator-iskusstvennogo-gazona-2/, production /kalkulyator/ по релизу. Проверить оба layout, выбор товара, размеры/разметку, смену ширины, итог и материалы; не отправлять КП при простой проверке.
