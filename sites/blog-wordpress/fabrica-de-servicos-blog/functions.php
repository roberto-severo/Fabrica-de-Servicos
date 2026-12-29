<?php
/**
 * Fábrica de Serviços Blog — funções do tema.
 *
 * As partes dinâmicas (marca, busca, destaques, lista por mês, etiquetas,
 * rodapé) são shortcodes usados dentro dos templates de bloco.
 *
 * @package fds-blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FDS_BLOG_VERSION', '0.1.3' );

/* ---------------------------------------------------------------------------
 * Configuração e recursos
 * ------------------------------------------------------------------------ */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_editor_style( 'assets/css/fds.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'fds-blog', $uri . '/assets/css/fds.css', array(), FDS_BLOG_VERSION );
	wp_enqueue_script( 'fds-blog', $uri . '/assets/js/fds.js', array(), FDS_BLOG_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

/* Aplica o tema claro/escuro antes da página aparecer (evita piscar). */
add_action( 'wp_head', function () {
	echo "<script>(function(){try{var t=localStorage.getItem('fds-tema');if(!t){t=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'escuro':'claro';}document.documentElement.setAttribute('data-tema',t);}catch(e){}})();</script>\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/simbolo.svg' ) . '">' . "\n";
	}
}, 1 );

/* ---------------------------------------------------------------------------
 * Auxiliares
 * ------------------------------------------------------------------------ */

/** Símbolo da Fábrica de Serviços (engrenagem + concluído). */
function fds_blog_simbolo( $class = '' ) {
	return '<svg class="fds-symbol ' . esc_attr( $class ) . '" viewBox="0 0 100 100" aria-hidden="true" focusable="false">'
		. '<circle cx="50" cy="50" r="39" fill="none" stroke="#F26B1D" stroke-width="14" stroke-dasharray="10.2 10.2"/>'
		. '<circle class="fds-symbol__disc" cx="50" cy="50" r="33"/>'
		. '<path class="fds-symbol__check" d="M36 51 L46 61 L65 40" fill="none" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>'
		. '</svg>';
}

/** Lista de etiquetas do post no formato #etiqueta. */
function fds_blog_tags_html( $post_id, $max = 4 ) {
	$tags = get_the_tags( $post_id );
	if ( empty( $tags ) || is_wp_error( $tags ) ) {
		return '';
	}
	$out = '<div class="fds-tags">';
	foreach ( array_slice( $tags, 0, $max ) as $tag ) {
		$out .= '<a class="fds-tag" href="' . esc_url( get_tag_link( $tag ) ) . '">#' . esc_html( $tag->slug ) . '</a>';
	}
	return $out . '</div>';
}

function fds_blog_excerpt( $post_id, $words = 40 ) {
	$post = get_post( $post_id );
	$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	return wp_trim_words( $text, $words, '…' );
}

function fds_blog_icon( $name ) {
	$icons = array(
		'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
		'moon'   => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>',
		'sun'    => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'list'   => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'grid'   => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
		'rss'    => '<path d="M5 11a8 8 0 0 1 8 8M5 5a14 14 0 0 1 14 14"/><circle cx="6" cy="18" r="1"/>',
	);
	$cls = 'fds-icon-' . $name;
	return '<svg class="' . esc_attr( $cls ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( isset( $icons[ $name ] ) ? $icons[ $name ] : '' ) . '</svg>';
}

/* ---------------------------------------------------------------------------
 * Shortcodes
 * ------------------------------------------------------------------------ */

/** [fds_marca] — logo com o nome, link para o início do blog. */
add_shortcode( 'fds_marca', function ( $atts ) {
	$atts = shortcode_atts( array( 'tag' => 'Blog' ), $atts );
	$out  = '<a class="fds-brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home">'
		. fds_blog_simbolo()
		. '<span class="fds-brand__word"><b>FÁBRICA</b><span>DE SERVIÇOS</span></span>';
	if ( '' !== $atts['tag'] ) {
		$out .= '<span class="fds-brand__tag">' . esc_html( $atts['tag'] ) . '</span>';
	}
	$out .= '<span class="fds-sr">' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>';
	return $out;
} );

/** [fds_ferramentas] — busca com atalho "/" e botão claro/escuro. */
add_shortcode( 'fds_ferramentas', function () {
	return '<div class="fds-tools">'
		. '<form class="fds-search" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '">'
		. fds_blog_icon( 'search' )
		. '<label class="fds-sr" for="fds-s">Buscar no blog</label>'
		. '<input id="fds-s" type="search" name="s" value="' . esc_attr( get_search_query() ) . '" placeholder="Buscar no blog…">'
		. '<kbd aria-hidden="true">/</kbd></form>'
		. '<div class="fds-theme-switch" role="group" aria-label="Tema do site">'
		. '<button type="button" data-fds-theme-set="claro" aria-pressed="true">' . fds_blog_icon( 'sun' ) . '<span>Claro</span></button>'
		. '<button type="button" data-fds-theme-set="escuro" aria-pressed="false">' . fds_blog_icon( 'moon' ) . '<span>Escuro</span></button>'
		. '</div>'
		. '</div>';
} );

/** [fds_destaques quantidade="9"] — posts fixados (ou os mais recentes) em cartões, 3 por vez. */
add_shortcode( 'fds_destaques', function ( $atts ) {
	$atts   = shortcode_atts( array( 'quantidade' => 9, 'titulo' => 'Destaques' ), $atts );
	$sticky = get_option( 'sticky_posts' );
	$args   = array(
		'posts_per_page'      => (int) $atts['quantidade'],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( ! empty( $sticky ) ) {
		$args['post__in'] = $sticky;
		$args['orderby']  = 'date';
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '';
	}
	$out  = '<section class="fds-section" data-fds-destaques aria-labelledby="fds-destaques-t">';
	$out .= '<div class="fds-section__head"><h2 class="fds-section__title" id="fds-destaques-t">' . esc_html( $atts['titulo'] ) . '</h2>';
	if ( $q->post_count > 3 ) {
		$out .= '<div class="fds-pager"><span data-fds-range></span><span class="fds-pager__btns">'
			. '<button type="button" data-fds-prev aria-label="Destaques anteriores">‹</button>'
			. '<button type="button" data-fds-next aria-label="Próximos destaques">›</button></span></div>';
	}
	$out .= '</div><div class="fds-cards">';
	foreach ( $q->posts as $p ) {
		$out .= '<article class="fds-card">'
			. '<time class="fds-card__date" datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'j M Y', $p ) ) . '</time>'
			. '<h3 class="fds-card__title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
			. '<p class="fds-card__excerpt">' . esc_html( fds_blog_excerpt( $p->ID, 34 ) ) . '</p>'
			. fds_blog_tags_html( $p->ID )
			. '</article>';
	}
	$out .= '</div></section>';
	return $out;
} );

/**
 * Agrupa uma lista de posts por mês e devolve o HTML das linhas.
 */
function fds_blog_grouped_html( $posts ) {
	$groups = array();
	foreach ( $posts as $p ) {
		$key = get_the_date( 'Y-m', $p );
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array( 'label' => get_the_date( 'F Y', $p ), 'posts' => array() );
		}
		$groups[ $key ]['posts'][] = $p;
	}
	$out = '';
	foreach ( $groups as $g ) {
		$n    = count( $g['posts'] );
		$out .= '<section class="fds-month"><div class="fds-month__head"><h3 class="fds-month__title">' . esc_html( $g['label'] ) . '</h3>'
			. '<span class="fds-month__count">' . esc_html( sprintf( _n( '%d artigo', '%d artigos', $n, 'fds-blog' ), $n ) ) . '</span></div>'
			. '<div class="fds-list">';
		foreach ( $g['posts'] as $p ) {
			$out .= '<article class="fds-row">'
				. '<time class="fds-row__date" datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'j M', $p ) ) . '</time>'
				. '<div><h4 class="fds-row__title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h4>'
				. '<p class="fds-row__excerpt">' . esc_html( fds_blog_excerpt( $p->ID, 30 ) ) . '</p></div>'
				. fds_blog_tags_html( $p->ID )
				. '</article>';
		}
		$out .= '</div></section>';
	}
	return $out;
}

/**
 * Seletor de categorias: "Todos" e uma entrada por categoria com artigos.
 * A categoria padrão (Sem categoria) fica de fora.
 */
function fds_blog_categorias_html() {
	$ordem = array( 'eventos', 'podcast', 'arquitetura-corporativa', 'the-open-group', 'inteligencia-artificial', 'servicos' );
	$cats  = get_categories( array(
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_category' ) ),
	) );
	if ( empty( $cats ) ) {
		return '';
	}
	usort( $cats, function ( $a, $b ) use ( $ordem ) {
		$ia = array_search( $a->slug, $ordem, true );
		$ib = array_search( $b->slug, $ordem, true );
		$ia = false === $ia ? 99 : $ia;
		$ib = false === $ib ? 99 : $ib;
		return $ia === $ib ? strcasecmp( $a->name, $b->name ) : $ia - $ib;
	} );
	$atual = is_category() ? (int) get_queried_object_id() : 0;
	$todos = is_home() || is_front_page();
	$out   = '<nav class="fds-cats" aria-label="Categorias"><ul>';
	$out  .= '<li><a href="' . esc_url( home_url( '/' ) ) . '"' . ( $todos ? ' aria-current="page"' : '' ) . '>Todos</a></li>';
	foreach ( $cats as $c ) {
		$out .= '<li><a href="' . esc_url( get_category_link( $c ) ) . '"' . ( $atual === (int) $c->term_id ? ' aria-current="page"' : '' ) . '>'
			. esc_html( $c->name ) . '<span class="fds-cats__n">' . (int) $c->count . '</span></a></li>';
	}
	return $out . '</ul></nav>';
}

/** [fds_categorias] — o mesmo seletor, para usar em qualquer template. */
add_shortcode( 'fds_categorias', 'fds_blog_categorias_html' );

/**
 * [fds_lista titulo="Artigos recentes"] — posts da consulta principal
 * (início, etiqueta, categoria, data, busca), agrupados por mês, com
 * alternância lista/grade e paginação.
 */
add_shortcode( 'fds_lista', function ( $atts ) {
	global $wp_query;
	$atts = shortcode_atts( array( 'titulo' => 'Artigos recentes' ), $atts );

	$out  = '<section class="fds-section fds-recentes" data-fds-recentes data-view="list" aria-labelledby="fds-recentes-t">';
	$out .= '<div class="fds-section__head"><h2 class="fds-section__title" id="fds-recentes-t">' . esc_html( $atts['titulo'] ) . '</h2>'
		. '<div class="fds-toggle" role="group" aria-label="Forma de exibir">'
		. '<button type="button" data-fds-view="list" aria-pressed="true">' . fds_blog_icon( 'list' ) . 'Lista</button>'
		. '<button type="button" data-fds-view="grid" aria-pressed="false">' . fds_blog_icon( 'grid' ) . 'Grade</button>'
		. '</div></div>'
		. fds_blog_categorias_html();

	if ( empty( $wp_query->posts ) ) {
		$out .= '<p>Nenhum artigo por aqui ainda.</p></section>';
		return $out;
	}

	$out  .= fds_blog_grouped_html( $wp_query->posts );
	$links = paginate_links( array(
		'total'     => (int) $wp_query->max_num_pages,
		'current'   => max( 1, (int) get_query_var( 'paged' ) ),
		'prev_text' => '‹ Anteriores',
		'next_text' => 'Próximos ›',
	) );
	if ( $links ) {
		$out .= '<nav class="fds-pagination" aria-label="Páginas de artigos">' . $links . '</nav>';
	}
	return $out . '</section>';
} );

/** [fds_arquivo] — todos os artigos publicados, por mês (para a página Arquivo). */
add_shortcode( 'fds_arquivo', function () {
	$q = new WP_Query( array(
		'posts_per_page'      => 500,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( ! $q->have_posts() ) {
		return '<p>Nenhum artigo publicado ainda.</p>';
	}
	return '<div class="fds-recentes" data-view="list">' . fds_blog_grouped_html( $q->posts ) . '</div>';
} );

/** [fds_titulo_arquivo] — título de páginas de etiqueta, categoria, data e busca. */
add_shortcode( 'fds_titulo_arquivo', function () {
	if ( is_search() ) {
		$over  = 'Busca';
		$title = sprintf( 'Resultados para “%s”', get_search_query() );
	} elseif ( is_tag() ) {
		$over  = 'Etiqueta';
		$title = '#' . single_tag_title( '', false );
	} elseif ( is_category() ) {
		$over  = 'Categoria';
		$title = single_cat_title( '', false );
	} elseif ( is_author() ) {
		$over  = 'Autor';
		$title = get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) );
	} elseif ( is_date() ) {
		$over  = 'Arquivo';
		$title = get_the_archive_title();
	} else {
		$over  = '';
		$title = get_the_archive_title();
	}
	$desc = get_the_archive_description();
	return '<header class="fds-page-head">' . ( $over ? '<p class="fds-overline">' . esc_html( $over ) . '</p>' : '' )
		. '<h1>' . esc_html( wp_strip_all_tags( $title ) ) . '</h1>' . ( $desc ? '<div>' . wp_kses_post( $desc ) . '</div>' : '' ) . '</header>';
} );

/** [fds_post_meta] — etiquetas, data e tempo de leitura do post atual. */
add_shortcode( 'fds_post_meta', function () {
	$id = get_the_ID();
	if ( ! $id ) {
		return '';
	}
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $id ) ) );
	$minutes = max( 1, (int) round( $words / 220 ) );
	$out     = fds_blog_tags_html( $id, 8 );
	$out    .= '<div class="fds-post__meta"><time datetime="' . esc_attr( get_the_date( 'c', $id ) ) . '">' . esc_html( get_the_date( 'j \d\e F \d\e Y', $id ) ) . '</time>'
		. '<span class="fds-dot" aria-hidden="true">·</span><span>' . esc_html( sprintf( '%d min de leitura', $minutes ) ) . '</span></div>';
	return $out;
} );

/** [fds_post_nav] — anterior e próximo. */
add_shortcode( 'fds_post_nav', function () {
	$prev = get_previous_post();
	$next = get_next_post();
	if ( ! $prev && ! $next ) {
		return '';
	}
	$out = '<nav class="fds-postnav" aria-label="Outros artigos">';
	$out .= $prev ? '<a href="' . esc_url( get_permalink( $prev ) ) . '"><small>‹ Anterior</small>' . esc_html( get_the_title( $prev ) ) . '</a>' : '<span></span>';
	$out .= $next ? '<a class="is-next" href="' . esc_url( get_permalink( $next ) ) . '"><small>Próximo ›</small>' . esc_html( get_the_title( $next ) ) . '</a>' : '';
	return $out . '</nav>';
} );

/** [fds_sumario] — caixa do sumário; os itens são montados no navegador a partir dos subtítulos. */
add_shortcode( 'fds_sumario', function () {
	return '<nav class="fds-toc" data-fds-toc aria-label="Nesta página"><p class="fds-toc__title">Nesta página</p><ol></ol></nav>';
} );

/** [fds_rodape] — rodapé com marca negativa, links e RSS. */
add_shortcode( 'fds_rodape', function () {
	$desc = get_bloginfo( 'description' );
	$out  = '<div class="fds-wrap fds-footer__inner"><div>'
		. do_shortcode( '[fds_marca tag=""]' )
		. ( $desc ? '<p>' . esc_html( $desc ) . '</p>' : '<p>Serviço feito com método de fábrica: processo, precisão e entrega concluída.</p>' )
		. '</div><div class="fds-footer__cols">'
		. '<div><h2>Navegue</h2><ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Blog</a></li>';
	$archive = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'page-arquivo', 'number' => 1 ) );
	if ( ! empty( $archive ) ) {
		$out .= '<li><a href="' . esc_url( get_permalink( $archive[0] ) ) . '">Arquivo</a></li>';
	}
	$out .= '</ul></div><div><h2>Acompanhe</h2><ul><li><a href="' . esc_url( get_feed_link() ) . '">RSS</a></li></ul></div>'
		. '</div></div>'
		. '<div class="fds-footer__legal fds-wrap">© ' . esc_html( gmdate( 'Y' ) ) . ' Fábrica de Serviços</div>';
	return $out;
} );

/* Cores do símbolo nos temas claro e escuro. */
add_action( 'wp_head', function () {
	echo '<style id="fds-symbol-colors">.fds-symbol__disc{fill:#0F2A4A}.fds-symbol__check{stroke:#FFFFFF}'
		. 'html[data-tema="escuro"] .fds-symbol__disc,.fds-footer .fds-symbol__disc{fill:#FFFFFF}'
		. 'html[data-tema="escuro"] .fds-symbol__check,.fds-footer .fds-symbol__check{stroke:#0F2A4A}</style>' . "\n";
}, 20 );
