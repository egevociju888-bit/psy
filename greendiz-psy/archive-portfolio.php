<?php
get_header();
global $wp_query;
$items = array_values( array_filter( $wp_query->posts, function ( $post ) {
	return in_array( gdpsy_field( 'case-type', $post->ID ), array( 'project', 'consept' ), true ) && has_post_thumbnail( $post );
} ) );
$type = gdpsy_case_filter();
$offers = gdpsy_archive_offers();
$offer = $offers[ $type ];
$count = count( array_filter( $items, function ( $post ) use ( $type ) {
	return $type === 'all' || gdpsy_field( 'case-type', $post->ID ) === $type;
} ) );
?>
<main id="gz-main">
<div class="gz-inner"><div class="gz-breadcrumbs"><?php get_template_part( 'template-parts/breadcrumbs', null, array( 'items' => array(
	array( 'title' => 'Главная', 'url' => home_url( '/' ) ),
	array( 'title' => 'Примеры сайтов', 'url' => '' ),
) ) ); ?><span>Разные практики — разный характер</span></div></div>
<section class="gz-archive gz-inner" aria-labelledby="gz-archive-title" data-offers="<?php echo esc_attr( wp_json_encode( $offers ) ); ?>">
<div class="gz-archive-intro"><h1 id="gz-archive-title">Примеры сайтов</h1><p>Реальные проекты и авторские концепты для разных практик. Посмотрите, какой подход близок вам.</p></div>
<div class="gz-archive-toolbar"><nav class="gz-archive-types" aria-label="Тип работы">
<?php foreach ( array( 'all' => 'Все', 'project' => 'Проекты', 'consept' => 'Концепты' ) as $key => $label ) : ?>
<a href="<?php echo esc_url( $key === 'all' ? gdpsy_archive_url() : add_query_arg( 'case-type', $key, gdpsy_archive_url() ) ); ?>" data-case-filter="<?php echo esc_attr( $key ); ?>"<?php echo $type === $key ? ' aria-current="true"' : ''; ?> aria-controls="gz-archive-grid"><?php echo esc_html( $label ); ?></a>
<?php endforeach; ?>
</nav><p class="gz-archive-count" id="gz-archive-status" role="status" aria-live="polite" aria-atomic="true">Показано работ: <?php echo absint( $count ); ?></p></div>
<div class="gz-archive-layout">
<aside class="gz-archive-side" aria-label="Подбор и помощь с выбором">
<section class="gz-archive-quiz" id="gz-archive-picker" aria-labelledby="gz-archive-picker-title"<?php echo $type === 'project' ? ' hidden' : ''; ?>><h2 id="gz-archive-picker-title">Не знаете, что вам нужно?</h2><p>5 вопросов — рекомендация сразу, без контактов</p><button class="gz-primary gz-button gz-button--white" type="button" data-open-dialog="gz-quiz" aria-haspopup="dialog" aria-controls="gz-quiz">Пройти подбор</button></section>
<section class="gz-archive-quiz" id="gz-archive-custom" aria-labelledby="gz-archive-custom-title"<?php echo $type !== 'project' ? ' hidden' : ''; ?>><h2 id="gz-archive-custom-title">Сайт под вашу практику</h2><p>Дизайн каждого сайта индивидуальный. Пять вопросов подскажут подходящий тариф.</p><button class="gz-primary gz-button gz-button--white" type="button" data-open-dialog="gz-quiz" aria-haspopup="dialog" aria-controls="gz-quiz">Пройти подбор</button></section>
</aside>
<div class="gz-archive-results" id="gz-archive-results">
<div class="gz-archive-grid is-entering" id="gz-archive-grid"<?php echo $count === 0 ? ' hidden' : ''; ?>>
<?php $gdpsy_position = 0; foreach ( $items as $item ) : $case_type = gdpsy_field( 'case-type', $item->ID ); $info = gdpsy_portfolio_info( $item->ID ); $gdpsy_shown = $type === 'all' || $type === $case_type; ?>
<?php $gdpsy_kicker = $case_type === 'consept' ? implode( ' · ', gdpsy_concept_tag_list( $item->ID ) ) : gdpsy_text( $info['speczializacziya'] ?? '' ); ?>
<article class="gz-work" data-case-type="<?php echo esc_attr( $case_type ); ?>"<?php echo $gdpsy_shown ? ' style="--gz-card-index:' . min( 8, $gdpsy_position++ ) . '"' : ' hidden'; ?>>
<a class="gz-archive-card" href="<?php echo esc_url( get_permalink( $item ) ); ?>" aria-labelledby="gz-archive-card-<?php echo absint( $item->ID ); ?>">
<div class="gz-archive-preview"><?php echo get_the_post_thumbnail( $item, 'large', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ); ?></div><div class="gz-work-caption"><div class="gz-archive-card-meta"><span><?php echo $case_type === 'consept' ? 'Концепт' : 'Проект'; ?></span></div>
<h2 id="gz-archive-card-<?php echo absint( $item->ID ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></h2>
<?php if ( $gdpsy_kicker !== '' ) : ?><p class="gz-work-kicker"><?php echo esc_html( $gdpsy_kicker ); ?></p><?php endif; ?>
<?php if ( gdpsy_text( $info['opisanie'] ?? '' ) !== '' ) : ?><p class="gz-work-detail"><?php echo esc_html( gdpsy_text( $info['opisanie'] ) ); ?></p><?php endif; ?>
<div class="gz-archive-card-footer"><div class="gz-archive-card-more"><span aria-hidden="true">Подробнее →</span></div></div>
</div></a></article>
<?php endforeach; ?>
</div>
<div class="gz-archive-empty" id="gz-archive-empty"<?php echo $count > 0 ? ' hidden' : ''; ?>><h2 tabindex="-1" data-empty-title>Работ этого типа пока нет</h2><p data-empty-copy>Расскажите о своей задаче — подскажу подходящий тариф.</p>
<div class="gz-hero-quiz-info"><ol class="gz-hero-quiz-steps" aria-hidden="true"><li><span>1</span></li><li><span>2</span></li><li><span>3</span></li><li><span>4</span></li><li><span>5</span></li><li><span class="gz-hero-quiz-result"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="m5 12 5 5 9-10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>тариф</span></li></ol><p>5 вопросов — рекомендация сразу, <span class="gz-hero-quiz-tail">без контактов</span></p></div>
<button class="gz-primary gz-button gz-button--large" type="button" data-open-dialog="gz-quiz" aria-haspopup="dialog" aria-controls="gz-quiz">Пройти подбор<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h16m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>

</div>
</div></div>
<section class="gz-archive-offer" aria-labelledby="gz-archive-offer-title"><div><p class="gz-eyebrow">ВАШ СЛЕДУЮЩИЙ ШАГ</p><h2 id="gz-archive-offer-title"><?php echo esc_html( $offer[0] ); ?></h2></div>
<div><p id="gz-archive-offer-copy"><?php echo esc_html( $offer[1] ); ?></p><a class="gz-primary gz-button" id="gz-archive-discuss" href="#gz-contact" data-open-dialog="gz-contact-dialog" aria-haspopup="dialog" aria-controls="gz-contact-dialog" data-contact-preset="<?php echo esc_attr( $offer[3] ); ?>"><?php echo esc_html( $offer[2] ); ?></a></div></section>
</section></main>
<?php get_footer(); ?>

