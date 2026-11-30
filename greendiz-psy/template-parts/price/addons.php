<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$gdpsy_from = "от\u{00A0}";
$gdpsy_addons = array(
	array(
		'key'    => 'pages',
		'title'  => 'Дополнительные страницы',
		'lead'   => 'Больше места для подробностей о вашей практике, в общем стиле сайта.',
		'rows'   => array(
			array( 'label' => 'Простая страница', 'desc' => '1–3 блока: обо мне, описание метода, отзывы', 'price' => gdpsy_price_label( 'page_simple', $gdpsy_from ) ),
			array( 'label' => 'Сложная страница', 'desc' => 'Мини-лендинг, например описание курса', 'price' => gdpsy_price_label( 'page_complex', $gdpsy_from ) ),
		),
		'note'   => 'В Medium до 2 дополнительных страниц небольшого объёма входят в стоимость.',
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить дополнительные страницы для сайта.',
	),
	array(
		'key'    => 'interactive',
		'title'  => 'Дополнительный интерактив',
		'lead'   => 'Тест, упражнение или практика из каталога в стиле вашего сайта.',
		'rows'   => array(
			array( 'label' => '', 'desc' => '', 'price' => gdpsy_price_label( 'toolkit', $gdpsy_from ) ),
		),
		'note'   => 'Для тарифов Medium и Pro. В Medium входят 1–3 интерактива из каталога, остальные считаются дополнительными. От пяти дополнительных действует скидка.',
		'link'   => array( 'url' => get_post_type_archive_link( 'interactive' ) ?: home_url( '/interactive/' ), 'text' => 'Каталог интерактивов' ),
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить дополнительные интерактивы для сайта.',
	),
	array(
		'key'    => 'autopost',
		'title'  => 'Автопубликация',
		'lead'   => 'Анонсы новых статей отправляются в Telegram, VK и MAX.',
		'rows'   => array(
			array( 'label' => '', 'desc' => '', 'price' => gdpsy_price_label( 'autopost' ) ),
		),
		'note'   => 'Для тарифов Medium и Pro.',
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить автопубликацию анонсов.',
	),
	array(
		'key'    => 'mail',
		'title'  => 'Email-рассылка',
		'lead'   => 'Форма подписки и шаблоны писем.',
		'rows'   => array(
			array( 'label' => '', 'desc' => '', 'price' => gdpsy_price_label( 'mail' ) ),
		),
		'note'   => '',
		'preset' => 'Здравствуйте, Анастасия! Хочу обсудить email-рассылку.',
	),
);
$gdpsy_ideas = array(
	array( 'dialog' => 'gz-module-courses', 'title' => 'Курсы и интенсивы', 'text' => 'Оплата программы, доступ к урокам и кабинет участника — идеи для будущего модуля.' ),
	array( 'dialog' => 'gz-module-cabinet', 'title' => 'Кабинет специалиста', 'text' => 'Расписание, учёт оплат и рабочие заметки — изучаю, что было бы полезно собрать в одном месте.' ),
);
?>
<section class="gz-block gz-addons gz-inner" id="gz-addons" aria-labelledby="gz-addons-title">
  <div class="gz-addons-head">
    <h2 class="gz-screen-title" id="gz-addons-title">Дополнительные возможности</h2>
    <p>Подключайте сразу или позже, когда практика до этого дорастёт.</p>
  </div>
  <div class="gz-addon-grid">
<?php foreach ( $gdpsy_addons as $gdpsy_addon ) : $gdpsy_id = 'gz-addon-' . $gdpsy_addon['key']; ?>
    <article class="gz-addon" aria-labelledby="<?php echo esc_attr( $gdpsy_id ); ?>-title">
      <h3 id="<?php echo esc_attr( $gdpsy_id ); ?>-title"><?php echo esc_html( $gdpsy_addon['title'] ); ?></h3>
      <p class="gz-addon-lead"><?php echo esc_html( $gdpsy_addon['lead'] ); ?></p>
      <ul class="gz-addon-rows">
<?php foreach ( $gdpsy_addon['rows'] as $gdpsy_row ) : ?>
        <li>
<?php if ( $gdpsy_row['label'] !== '' ) : ?>
          <div><b><?php echo esc_html( $gdpsy_row['label'] ); ?></b><span><?php echo esc_html( $gdpsy_row['desc'] ); ?></span></div>
<?php endif; ?>
<?php if ( $gdpsy_row['price'] !== '' ) : ?>
          <p class="gz-addon-price"><?php echo esc_html( $gdpsy_row['price'] ); ?></p>
<?php endif; ?>
        </li>
<?php endforeach; ?>
      </ul>
<?php if ( $gdpsy_addon['note'] !== '' ) : ?>
      <p class="gz-addon-note"><?php echo esc_html( $gdpsy_addon['note'] ); ?></p>
<?php endif; ?>
<?php if ( ! empty( $gdpsy_addon['link'] ) ) : ?>
      <a class="gz-inline-link gz-text-action" href="<?php echo esc_url( $gdpsy_addon['link']['url'] ); ?>"><?php echo esc_html( $gdpsy_addon['link']['text'] ); ?></a>
<?php endif; ?>
      <a class="gz-tariff-cta" href="#gz-contact" data-contact-preset="<?php echo esc_attr( $gdpsy_addon['preset'] ); ?>" data-open-dialog="gz-contact-dialog" aria-haspopup="dialog" aria-controls="gz-contact-dialog">Обсудить<?php echo gdpsy_offer_icon( 'arrow' ); ?></a>
    </article>
<?php endforeach; ?>
  </div>
  <div class="gz-addons-ideas">
    <h3 id="gz-ideas-title">Разрабатываю: расскажите, что вам нужно</h3>
    <div class="gz-idea-grid">
<?php foreach ( $gdpsy_ideas as $gdpsy_idea ) : ?>
      <article class="gz-idea">
        <h4><?php echo esc_html( $gdpsy_idea['title'] ); ?></h4>
        <p><?php echo esc_html( $gdpsy_idea['text'] ); ?></p>
        <a class="gz-inline-link gz-text-action" href="#<?php echo esc_attr( $gdpsy_idea['dialog'] ); ?>" data-open-dialog="<?php echo esc_attr( $gdpsy_idea['dialog'] ); ?>" aria-haspopup="dialog" aria-controls="<?php echo esc_attr( $gdpsy_idea['dialog'] ); ?>">Идея и опрос</a>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
