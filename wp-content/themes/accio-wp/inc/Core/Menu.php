<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Builds a plain menu tree for the site header (PHP markup and Vue props).
 *
 * Source, in order:
 *  1. The classic menu assigned to the location (Appearance > Menus), if it has items.
 *  2. The Site Editor navigation menu (latest published wp_navigation post).
 */
final class Menu {

	/**
	 * @return array<int, array{id: int, title: string, url: string, target: string, current: bool, children: array}>
	 */
	public static function tree( string $location ): array {
		$tree = self::from_classic( $location );
		return $tree ? $tree : self::from_navigation_post();
	}

	/** @return array<int, array<string, mixed>> */
	private static function from_classic( string $location ): array {
		$menu  = get_nav_menu_locations()[ $location ] ?? 0;
		$items = $menu ? wp_get_nav_menu_items( $menu, array( 'update_post_term_cache' => false ) ) : array();
		if ( ! $items ) {
			return array();
		}

		_wp_menu_item_classes_by_context( $items ); // Sets ->current.

		$nodes = array();
		foreach ( $items as $item ) {
			$nodes[ (int) $item->ID ] = array(
				'id'       => (int) $item->ID,
				'parent'   => (int) $item->menu_item_parent,
				'title'    => self::label( (string) $item->title ),
				'url'      => esc_url_raw( (string) $item->url ),
				'target'   => '_blank' === $item->target ? '_blank' : '',
				'current'  => (bool) $item->current,
				'children' => array(),
			);
		}

		return self::nest( $nodes, 0 );
	}

	/** @return array<int, array<string, mixed>> */
	private static function from_navigation_post(): array {
		$posts = get_posts(
			array(
				'post_type'   => 'wp_navigation',
				'post_status' => 'publish',
				'numberposts' => 1,
				'orderby'     => 'date',
				'order'       => 'DESC',
			)
		);
		if ( ! $posts ) {
			return array();
		}

		$counter = 0;
		return self::from_blocks( parse_blocks( $posts[0]->post_content ), $counter );
	}

	/**
	 * @param array<int, array<string, mixed>> $blocks
	 * @return array<int, array<string, mixed>>
	 */
	private static function from_blocks( array $blocks, int &$counter ): array {
		$items = array();
		foreach ( $blocks as $block ) {
			if ( ! in_array( $block['blockName'], array( 'core/navigation-link', 'core/navigation-submenu' ), true ) ) {
				continue;
			}
			$attrs = $block['attrs'];
			$url   = self::url( $attrs );
			$title = self::label( (string) ( $attrs['label'] ?? '' ) );
			if ( '' === $url || '' === $title ) {
				continue;
			}
			$items[] = array(
				'id'       => ++$counter,
				'title'    => $title,
				'url'      => $url,
				'target'   => ! empty( $attrs['opensInNewTab'] ) ? '_blank' : '',
				'current'  => self::is_current( $attrs ),
				'children' => self::from_blocks( $block['innerBlocks'], $counter ),
			);
		}
		return $items;
	}

	/**
	 * Live URL for linked posts and terms (stays right if a slug or the domain changes),
	 * otherwise the stored URL.
	 *
	 * @param array<string, mixed> $attrs
	 */
	private static function url( array $attrs ): string {
		$id   = (int) ( $attrs['id'] ?? 0 );
		$kind = (string) ( $attrs['kind'] ?? '' );

		if ( $id && 'post-type' === $kind ) {
			$link = get_permalink( $id );
			if ( $link ) {
				return esc_url_raw( $link );
			}
		}
		if ( $id && 'taxonomy' === $kind ) {
			$link = get_term_link( $id );
			if ( is_string( $link ) ) {
				return esc_url_raw( $link );
			}
		}
		return esc_url_raw( (string) ( $attrs['url'] ?? '' ) );
	}

	/** @param array<string, mixed> $attrs */
	private static function is_current( array $attrs ): bool {
		$id   = (int) ( $attrs['id'] ?? 0 );
		$kind = (string) ( $attrs['kind'] ?? '' );

		if ( $id && 'post-type' === $kind ) {
			return is_singular() && get_queried_object_id() === $id;
		}
		if ( $id && 'taxonomy' === $kind ) {
			return ( is_category() || is_tag() || is_tax() ) && get_queried_object_id() === $id;
		}
		return false;
	}

	private static function label( string $label ): string {
		return trim( html_entity_decode( wp_strip_all_tags( $label ), ENT_QUOTES, 'UTF-8' ) );
	}

	/**
	 * @param array<int, array<string, mixed>> $nodes
	 * @return array<int, array<string, mixed>>
	 */
	private static function nest( array $nodes, int $parent_id ): array {
		$branch = array();
		foreach ( $nodes as $node ) {
			if ( $node['parent'] === $parent_id ) {
				$node['children'] = self::nest( $nodes, $node['id'] );
				unset( $node['parent'] );
				$branch[] = $node;
			}
		}
		return $branch;
	}
}
