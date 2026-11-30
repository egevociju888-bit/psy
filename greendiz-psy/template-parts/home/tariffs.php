<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$gdpsy_annual = gdpsy_money( 'annual' );
$gdpsy_tariffs = array(
	array(
		'key'    => 'mini',
		'badge'  => 'Mini',
		'level'  => 1,
		'title'  => 'Онлайн-визитка',
		'lead'   => 'Самое главное в одном месте',
		'price'  => gdpsy_money( 'mini' ),
		'open'   => false,
		'cta'    => 'Обсудить Mini',
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить тариф Mini «Онлайн-визитка».',
		'items'  => array(
			array( 'icon' => 'link', 'text' => 'Страница-визитка', 'note' => 'Одну ссылку удобно давать в профилях и каналах.' ),
			array( 'icon' => 'layout', 'text' => 'С чем помогаете, подход, о вас, формат и стоимость', 'note' => 'Можно добавить отзывы, образование и супервизии.' ),
			array( 'icon' => 'tag', 'text' => 'Карточка прозрачных цен' ),
			array( 'icon' => 'chat', 'text' => 'Кнопки мессенджеров' ),
			array( 'icon' => 'chart', 'text' => 'Яндекс Метрика и Вебмастер', 'why' => 'Показывает, сколько людей заходило на сайт, откуда они пришли, что читали, сколько дошли до заявки.' ),
			array( 'icon' => 'pen', 'text' => 'Доступ в админку: при желании сами правите тексты и фото' ),
			array( 'icon' => 'life', 'text' => 'Месяц поддержки' ),
		),
	),
	array(
		'key'    => 'medium',
		'badge'  => 'Medium',
		'level'  => 2,
		'title'  => 'Сайт психолога',
		'lead'   => 'Чтобы вас находили, узнавали и записывались',
		'price'  => gdpsy_money( 'medium' ),
		'open'   => true,
		'cta'    => 'Обсудить Medium',
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить тариф Medium «Сайт психолога».',
		'items'  => array(
			array( 'icon' => 'check', 'text' => 'Всё из Mini' ),
			array( 'icon' => 'pages', 'text' => 'До 2 дополнительных страниц небольшого объёма' ),
			array( 'icon' => 'article', 'text' => 'Блог с пятью стартовыми статьями' ),
			array( 'icon' => 'search', 'text' => 'Основы SEO и GEO', 'why' => 'SEO: настройки, благодаря которым сайт могут находить в Google и Яндекс. GEO: когда нейросеть, отвечая человеку, может назвать ваш сайт среди источников.' ),
			array( 'icon' => 'cal', 'text' => 'По желанию: форма заявки на почту и/или виджет записи стороннего сервиса' ),
			array( 'icon' => 'spark', 'text' => 'По желанию: 1–3 интерактива из каталога' ),
		),
	),
	array(
		'key'    => 'pro',
		'badge'  => 'Pro',
		'level'  => 3,
		'title'  => 'Проект под ваши задачи',
		'lead'   => 'Когда нужно что-то особенное',
		'price'  => gdpsy_price_label( 'pro', "от\u{00A0}" ),
		'open'   => false,
		'cta'    => 'Обсудить Pro',
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить тариф Pro «Проект под ваши задачи».',
		'items'  => array(
			array( 'icon' => 'check', 'text' => 'Всё из Medium' ),
			array( 'icon' => 'sliders', 'text' => 'Индивидуальный состав по запросу' ),
			array( 'icon' => 'spark', 'text' => 'Интерактивы под запрос, в том числе новые' ),
			array( 'icon' => 'layers', 'text' => 'Страницы и разделы любого объёма' ),
		),
	),
);
?>
<section class="gz-block gz-tariffs gz-inner" id="gz-tariffs" aria-labelledby="gz-tariffs-title" data-gz-tariffs>
  <div class="gz-screen-meta gz-screen-meta--lead">
    <div class="gz-index">От визитки до большого проекта</div>
    <div class="gz-screen-caption">Легко масштабировать</div>
  </div>
  <h2 class="gz-screen-title" id="gz-tariffs-title">Состав и цена</h2>
  <div class="gz-tariff-grid">
<?php foreach ( $gdpsy_tariffs as $gdpsy_tariff ) : $gdpsy_key = $gdpsy_tariff['key']; ?>
    <article class="gz-tariff gz-tariff--<?php echo esc_attr( $gdpsy_key ); ?><?php echo $gdpsy_tariff['open'] ? ' is-open' : ''; ?>" aria-labelledby="gz-tariff-<?php echo esc_attr( $gdpsy_key ); ?>-title">
      <div class="gz-tariff-head">
        <span class="gz-tariff-badge"><?php echo esc_html( $gdpsy_tariff['badge'] ); ?><span class="gz-tariff-level" aria-hidden="true"><?php for ( $gdpsy_i = 1; $gdpsy_i <= 3; $gdpsy_i++ ) : ?><i<?php echo $gdpsy_i <= $gdpsy_tariff['level'] ? ' class="is-on"' : ''; ?>></i><?php endfor; ?></span></span>
        <h3 id="gz-tariff-<?php echo esc_attr( $gdpsy_key ); ?>-title"><?php echo esc_html( $gdpsy_tariff['title'] ); ?></h3>
        <p class="gz-tariff-lead"><?php echo esc_html( $gdpsy_tariff['lead'] ); ?></p>
        <?php if ( $gdpsy_tariff['price'] !== '' ) : ?><p class="gz-tariff-price"><?php echo esc_html( $gdpsy_tariff['price'] ); ?></p><?php endif; ?>
        <button class="gz-tariff-toggle" type="button" aria-expanded="<?php echo $gdpsy_tariff['open'] ? 'true' : 'false'; ?>" aria-controls="gz-tariff-<?php echo esc_attr( $gdpsy_key ); ?>-panel" hidden>Что входит</button>
      </div>
      <div class="gz-tariff-panel" id="gz-tariff-<?php echo esc_attr( $gdpsy_key ); ?>-panel">
<?php foreach ( $gdpsy_tariff['items'] as $gdpsy_n => $gdpsy_item ) : $gdpsy_why_id = 'gz-tariff-' . $gdpsy_key . '-why-' . $gdpsy_n; ?>
        <div class="gz-tariff-item"><?php echo gdpsy_offer_icon( $gdpsy_item['icon'] ); ?><div><?php echo esc_html( $gdpsy_item['text'] ); ?>
<?php if ( ! empty( $gdpsy_item['note'] ) ) : ?>
          <span class="gz-tariff-note"><?php echo esc_html( $gdpsy_item['note'] ); ?></span>
<?php endif; ?>
<?php if ( ! empty( $gdpsy_item['why'] ) ) : ?>
          <button class="gz-tariff-why" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $gdpsy_why_id ); ?>" hidden>Зачем</button>
          <div class="gz-tariff-why-note" id="<?php echo esc_attr( $gdpsy_why_id ); ?>"><div><span class="gz-tariff-note"><?php echo esc_html( $gdpsy_item['why'] ); ?></span></div></div>
<?php endif; ?>
        </div></div>
<?php endforeach; ?>
      </div>
      <div class="gz-tariff-foot">
        <a class="gz-tariff-cta" href="#gz-contact" data-contact-preset="<?php echo esc_attr( $gdpsy_tariff['preset'] ); ?>" data-open-dialog="gz-contact-dialog" aria-haspopup="dialog" aria-controls="gz-contact-dialog"><?php echo esc_html( $gdpsy_tariff['cta'] ); ?><?php echo gdpsy_offer_icon( 'arrow' ); ?></a>
      </div>
    </article>
<?php endforeach; ?>
  </div>
  <p class="gz-tariff-upgrade"><?php echo gdpsy_offer_icon( 'up' ); ?><span>При переходе с Mini на Medium без изменений дизайна оплачиваются только новые функции.</span></p>
  <ul class="gz-tariff-terms">
    <li><?php echo gdpsy_offer_icon( 'globe' ); ?><div><b><?php echo $gdpsy_annual !== '' ? esc_html( 'Домен и хостинг ~' . $gdpsy_annual . ' в год' ) : 'Домен и хостинг'; ?></b><span>оформляются на ваше имя, доступы у вас</span></div></li>
    <li><?php echo gdpsy_offer_icon( 'ext' ); ?><div><b>Сторонние сервисы</b><span>запись и оплата оплачиваются отдельно и в работу не входят</span></div></li>
    <li><?php echo gdpsy_offer_icon( 'pie' ); ?><div><b>Предоплата 50%</b><span>остальное по готовности</span></div></li>
  </ul>
</section>
