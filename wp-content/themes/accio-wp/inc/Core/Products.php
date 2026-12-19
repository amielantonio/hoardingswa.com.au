<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Products: the `product` post type and its taxonomies.
 *
 *  - product_brand         Hierarchical. Brands, with their ranges as children (e.g. Titan Hoarding Systems).
 *  - product_category      Hierarchical. Top-level terms become the mega menu columns.
 *  - product_industry      Hierarchical. Top-level terms are industry groups, children are industries.
 *  - product_availability  Fixed set: For Hire, For Sale, Supply & Install (seeded, admins only).
 *
 * Product fields (description, images, dimensions) live in acf-json/group_starter_product_details.json.
 * Blocks for product pages are named `products-<name>` (see Blocks).
 */
final class Products implements Module {

	public const POST_TYPE    = 'product';
	public const BRAND        = 'product_brand';
	public const CATEGORY     = 'product_category';
	public const INDUSTRY     = 'product_industry';
	public const AVAILABILITY = 'product_availability';

	/** Availability term slugs. */
	public const FOR_HIRE       = 'for-hire';
	public const FOR_SALE       = 'for-sale';
	public const SUPPLY_INSTALL = 'supply-install';

	/** Bump to re-run term seeding and flush rewrite rules once. */
	private const SCHEMA_VERSION = '2';

	private const AVAILABILITY_TERMS = array(
		self::FOR_HIRE       => 'For Hire',
		self::FOR_SALE       => 'For Sale',
		self::SUPPLY_INSTALL => 'Supply & Install',
	);

	public function register(): void {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'register_taxonomies' ) );
		add_action( 'init', array( $this, 'maybe_upgrade' ), 20 );
		add_action( 'after_switch_theme', array( $this, 'reset_schema' ) );
		add_action( 'acf/save_post', array( $this, 'sync_featured_image' ), 20 );
	}

	public function register_post_type(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array(
					'name'               => __( 'Products', 'starter' ),
					'singular_name'      => __( 'Product', 'starter' ),
					'add_new_item'       => __( 'Add New Product', 'starter' ),
					'edit_item'          => __( 'Edit Product', 'starter' ),
					'new_item'           => __( 'New Product', 'starter' ),
					'view_item'          => __( 'View Product', 'starter' ),
					'search_items'       => __( 'Search Products', 'starter' ),
					'not_found'          => __( 'No products found.', 'starter' ),
					'not_found_in_trash' => __( 'No products found in Trash.', 'starter' ),
					'all_items'          => __( 'All Products', 'starter' ),
					'menu_name'          => __( 'Products', 'starter' ),
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => 'products',
				'rewrite'       => array(
					'slug'       => 'products',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-products',
				'menu_position' => 20,
				// No 'editor': the description is an ACF field, so the edit screen is a plain form.
				// 'thumbnail' is kept so the main image (synced below) works in query blocks and SEO.
				// 'page-attributes' gives a menu order for sorting inside mega menu columns.
				'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		);
	}

	public function register_taxonomies(): void {
		register_taxonomy(
			self::BRAND,
			self::POST_TYPE,
			array(
				'labels'            => self::taxonomy_labels( __( 'Brands & Ranges', 'starter' ), __( 'Brand / Range', 'starter' ) ),
				'description'       => __( 'Top-level terms are brands; add a brand\'s ranges as its children.', 'starter' ),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'         => 'brand',
					'with_front'   => false,
					'hierarchical' => true,
				),
			)
		);

		register_taxonomy(
			self::CATEGORY,
			self::POST_TYPE,
			array(
				'labels'            => self::taxonomy_labels( __( 'Product Categories', 'starter' ), __( 'Product Category', 'starter' ) ),
				'description'       => __( 'Top-level categories are shown as columns in the products mega menu.', 'starter' ),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'       => 'product-category',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			self::INDUSTRY,
			self::POST_TYPE,
			array(
				'labels'            => self::taxonomy_labels( __( 'Industries', 'starter' ), __( 'Industry', 'starter' ) ),
				'description'       => __( 'Top-level terms are industry groups; add industries as their children.', 'starter' ),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'         => 'industry',
					'with_front'   => false,
					'hierarchical' => true,
				),
			)
		);

		register_taxonomy(
			self::AVAILABILITY,
			self::POST_TYPE,
			array(
				'labels'            => self::taxonomy_labels( __( 'Availability', 'starter' ), __( 'Availability', 'starter' ) ),
				'description'       => __( 'How the product is offered: for hire, for sale, or supply and install.', 'starter' ),
				// Hierarchical only for the checkbox UI; the terms are a fixed, flat list.
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'       => 'availability',
					'with_front' => false,
				),
				// Every product is Supply & Install unless stated otherwise: new products start
				// with it ticked, and a product saved with nothing ticked gets it back.
				'default_term'      => array(
					'name' => self::AVAILABILITY_TERMS[ self::SUPPLY_INSTALL ],
					'slug' => self::SUPPLY_INSTALL,
				),
				'capabilities'      => array(
					'manage_terms' => 'manage_options',
					'edit_terms'   => 'manage_options',
					'delete_terms' => 'manage_options',
					'assign_terms' => 'edit_posts',
				),
			)
		);
	}

	/**
	 * Seeds the availability terms and flushes rewrite rules once per schema version,
	 * so new URLs work without visiting Settings > Permalinks.
	 */
	public function maybe_upgrade(): void {
		if ( get_option( 'starter_products_schema' ) === self::SCHEMA_VERSION ) {
			return;
		}

		foreach ( self::AVAILABILITY_TERMS as $slug => $name ) {
			if ( ! term_exists( $slug, self::AVAILABILITY ) ) {
				wp_insert_term( $name, self::AVAILABILITY, array( 'slug' => $slug ) );
			}
		}

		flush_rewrite_rules( false );
		update_option( 'starter_products_schema', self::SCHEMA_VERSION );
	}

	public function reset_schema(): void {
		delete_option( 'starter_products_schema' );
	}

	/**
	 * Keeps the featured image in step with the ACF "Main image" field.
	 *
	 * @param int|string $post_id ACF passes 'options', 'term_1', etc. for non-posts.
	 */
	public function sync_featured_image( $post_id ): void {
		if ( ! is_numeric( $post_id ) || get_post_type( (int) $post_id ) !== self::POST_TYPE ) {
			return;
		}

		$image_id = (int) get_field( 'main_image', (int) $post_id, false );
		if ( $image_id ) {
			set_post_thumbnail( (int) $post_id, $image_id );
		} else {
			delete_post_thumbnail( (int) $post_id );
		}
	}

	/**
	 * The product a products-* block renders for: the queried product on the front end.
	 * In the editor (Site Editor template, no product in context) it previews the latest
	 * product instead. Returns 0 when there is none.
	 *
	 * @param int  $post_id    The block's $post_id.
	 * @param bool $is_preview The block's $is_preview.
	 */
	public static function current_id( int $post_id, bool $is_preview ): int {
		$product_id = is_singular( self::POST_TYPE ) ? (int) get_queried_object_id() : $post_id;

		if ( self::POST_TYPE !== get_post_type( $product_id ) && $is_preview ) {
			$latest     = get_posts(
				array(
					'post_type'      => self::POST_TYPE,
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				)
			);
			$product_id = $latest ? (int) $latest[0] : 0;
		}

		return $product_id && self::POST_TYPE === get_post_type( $product_id ) ? $product_id : 0;
	}

	/**
	 * Availability slugs of a product. A product with none is Supply & Install.
	 *
	 * @return string[] Subset of FOR_HIRE, FOR_SALE, SUPPLY_INSTALL.
	 */
	public static function availability( int $post_id ): array {
		$slugs = wp_get_post_terms( $post_id, self::AVAILABILITY, array( 'fields' => 'slugs' ) );
		$slugs = is_array( $slugs ) ? array_values( array_intersect( array_keys( self::AVAILABILITY_TERMS ), $slugs ) ) : array();
		return $slugs ? $slugs : array( self::SUPPLY_INSTALL );
	}

	/**
	 * The one term shown between "Products" and the product name in breadcrumbs
	 * (and as the hero eyebrow when the Eyebrow field is empty).
	 * Order: brand / range, then category, then industry.
	 */
	public static function breadcrumb_term( int $post_id ): ?\WP_Term {
		foreach ( array( self::BRAND, self::CATEGORY, self::INDUSTRY ) as $taxonomy ) {
			$term = self::primary_term( $post_id, $taxonomy );
			if ( $term ) {
				return $term;
			}
		}
		return null;
	}

	/**
	 * A product's main term in a taxonomy: the one marked "primary" in Yoast, else the first.
	 */
	public static function primary_term( int $post_id, string $taxonomy ): ?\WP_Term {
		$primary = (int) get_post_meta( $post_id, '_yoast_wpseo_primary_' . $taxonomy, true );
		if ( $primary && has_term( $primary, $taxonomy, $post_id ) ) {
			$term = get_term( $primary, $taxonomy );
			if ( $term instanceof \WP_Term ) {
				return $term;
			}
		}

		$terms = get_the_terms( $post_id, $taxonomy );
		return is_array( $terms ) && $terms ? $terms[0] : null;
	}

	/**
	 * Top-level product categories with their published products, for the mega menu.
	 *
	 * @return array<int, array{id: int, name: string, url: string, products: array<int, array{id: int, title: string, url: string}>}>
	 */
	public static function menu_columns(): array {
		$terms = get_terms(
			array(
				'taxonomy'   => self::CATEGORY,
				'parent'     => 0,
				'hide_empty' => true,
				'orderby'    => 'name',
			)
		);
		if ( ! is_array( $terms ) ) {
			return array();
		}

		$columns = array();
		foreach ( $terms as $term ) {
			$posts = get_posts(
				array(
					'post_type'      => self::POST_TYPE,
					'posts_per_page' => -1,
					'orderby'        => array(
						'menu_order' => 'ASC',
						'title'      => 'ASC',
					),
					'no_found_rows'  => true,
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Needed to group products by category.
						array(
							'taxonomy' => self::CATEGORY,
							'terms'    => $term->term_id,
						),
					),
				)
			);

			$link      = get_term_link( $term );
			$columns[] = array(
				'id'       => (int) $term->term_id,
				'name'     => $term->name,
				'url'      => is_string( $link ) ? $link : '',
				'products' => array_map(
					static fn( \WP_Post $post ): array => array(
						'id'    => $post->ID,
						'title' => get_the_title( $post ),
						'url'   => (string) get_permalink( $post ),
					),
					$posts
				),
			);
		}

		return $columns;
	}

	/** @return array<string, string> */
	private static function taxonomy_labels( string $plural, string $singular ): array {
		return array(
			'name'          => $plural,
			'singular_name' => $singular,
			'menu_name'     => $plural,
			'all_items'     => $plural,
			/* translators: %s: taxonomy singular name. */
			'add_new_item'  => sprintf( __( 'Add New %s', 'starter' ), $singular ),
			/* translators: %s: taxonomy singular name. */
			'edit_item'     => sprintf( __( 'Edit %s', 'starter' ), $singular ),
			/* translators: %s: taxonomy plural name. */
			'search_items'  => sprintf( __( 'Search %s', 'starter' ), $plural ),
			/* translators: %s: taxonomy singular name. */
			'parent_item'   => sprintf( __( 'Parent %s', 'starter' ), $singular ),
		);
	}
}
