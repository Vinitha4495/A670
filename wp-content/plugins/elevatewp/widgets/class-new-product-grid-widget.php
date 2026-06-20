<?php
/**
 * New Product Grid widget.
 *
 * Displays WooCommerce products in a branded "Elevate" card grid that matches
 * the ElevateWP store design (4x2 by default).
 *
 * @package ElevateWP
 */

namespace ElevateWP\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class New_Product_Grid_Widget
 */
class New_Product_Grid_Widget extends Widget_Base {

	/**
	 * Widget slug.
	 */
	public function get_name() {
		return 'elevatewp_new_product_grid';
	}

	/**
	 * Widget title.
	 */
	public function get_title() {
		return esc_html__( 'New Product Grid', 'elevatewp' );
	}

	/**
	 * Widget icon.
	 */
	public function get_icon() {
		return 'eicon-products-grid';
	}

	/**
	 * Widget categories.
	 */
	public function get_categories() {
		return array( 'elevatewp' );
	}

	/**
	 * Search keywords.
	 */
	public function get_keywords() {
		return array( 'product', 'grid', 'woocommerce', 'shop', 'store', 'elevate', 'elevatewp' );
	}

	/**
	 * Style dependencies.
	 */
	public function get_style_depends() {
		return array( 'elevatewp-new-product-grid' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {

		/* ---------------------------------------------------------------
		 * Content: Query
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_query',
			array(
				'label' => esc_html__( 'Query', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Source', 'elevatewp' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'recent',
				'options' => array(
					'recent'       => esc_html__( 'Recent', 'elevatewp' ),
					'featured'     => esc_html__( 'Featured', 'elevatewp' ),
					'sale'         => esc_html__( 'On Sale', 'elevatewp' ),
					'best_selling' => esc_html__( 'Best Selling', 'elevatewp' ),
					'top_rated'    => esc_html__( 'Top Rated', 'elevatewp' ),
				),
			)
		);

		$this->add_control(
			'limit',
			array(
				'label'   => esc_html__( 'Products', 'elevatewp' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 8,
				'min'     => 1,
				'max'     => 60,
			)
		);

		$this->add_control(
			'category',
			array(
				'label'       => esc_html__( 'Categories', 'elevatewp' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => $this->get_product_categories(),
				'label_block' => true,
				'description' => esc_html__( 'Leave empty to include all categories.', 'elevatewp' ),
			)
		);

		$this->add_control(
			'orderby',
			array(
				'label'     => esc_html__( 'Order By', 'elevatewp' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'date',
				'options'   => array(
					'date'       => esc_html__( 'Date', 'elevatewp' ),
					'title'      => esc_html__( 'Title', 'elevatewp' ),
					'price'      => esc_html__( 'Price', 'elevatewp' ),
					'popularity' => esc_html__( 'Popularity', 'elevatewp' ),
					'rand'       => esc_html__( 'Random', 'elevatewp' ),
				),
				'condition' => array(
					'source' => array( 'recent', 'featured', 'sale' ),
				),
			)
		);

		$this->add_control(
			'order',
			array(
				'label'     => esc_html__( 'Order', 'elevatewp' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => array(
					'ASC'  => esc_html__( 'Ascending', 'elevatewp' ),
					'DESC' => esc_html__( 'Descending', 'elevatewp' ),
				),
				'condition' => array(
					'source' => array( 'recent', 'featured', 'sale' ),
				),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------
		 * Content: Layout
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'elevatewp' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				),
				'selectors'      => array(
					'{{WRAPPER}} .npg-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array(
					'{{WRAPPER}} .npg-grid' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------
		 * Content: Card Branding
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_branding',
			array(
				'label' => esc_html__( 'Card Branding', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'brand_text',
			array(
				'label'   => esc_html__( 'Brand Text', 'elevatewp' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Elevate', 'elevatewp' ),
			)
		);

		$this->add_control(
			'brand_dot',
			array(
				'label'        => esc_html__( 'Show Brand Dot', 'elevatewp' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'disclaimer_text',
			array(
				'label'   => esc_html__( 'Disclaimer', 'elevatewp' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Not for human or veterinary use', 'elevatewp' ),
			)
		);

		$this->add_control(
			'show_bottle',
			array(
				'label'        => esc_html__( 'Show Product Image (bottle)', 'elevatewp' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_wishlist',
			array(
				'label'        => esc_html__( 'Show Wishlist Icon', 'elevatewp' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'card_content_heading',
			array(
				'label'     => esc_html__( 'Card Content', 'elevatewp' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'card_content',
			array(
				'label'   => esc_html__( 'Show', 'elevatewp' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'details',
				'options' => array(
					'details'   => esc_html__( 'SKU + Additional Information', 'elevatewp' ),
					'compounds' => esc_html__( 'Compound / CAS (custom fields)', 'elevatewp' ),
				),
			)
		);

		$this->add_control(
			'show_sku',
			array(
				'label'        => esc_html__( 'Show SKU', 'elevatewp' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'card_content' => 'details' ),
			)
		);

		$this->add_control(
			'sku_label',
			array(
				'label'     => esc_html__( 'SKU Label', 'elevatewp' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'SKU', 'elevatewp' ),
				'condition' => array(
					'card_content' => 'details',
					'show_sku'     => 'yes',
				),
			)
		);

		$this->add_control(
			'show_additional_info',
			array(
				'label'        => esc_html__( 'Show Additional Information', 'elevatewp' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Weight, dimensions and visible product attributes.', 'elevatewp' ),
				'condition'    => array( 'card_content' => 'details' ),
			)
		);

		$this->add_control(
			'meta_compound',
			array(
				'label'       => esc_html__( 'Compound Meta Key(s)', 'elevatewp' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'compound_1, compound_2, compound_3',
				'description' => esc_html__( 'Comma-separated, in display order.', 'elevatewp' ),
				'label_block' => true,
				'condition'   => array( 'card_content' => 'compounds' ),
			)
		);

		$this->add_control(
			'meta_cas',
			array(
				'label'       => esc_html__( 'CAS Meta Key(s)', 'elevatewp' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'cas_1, cas_2, cas_3',
				'description' => esc_html__( 'Comma-separated, paired with the compound keys above.', 'elevatewp' ),
				'label_block' => true,
				'condition'   => array( 'card_content' => 'compounds' ),
			)
		);

		$this->add_control(
			'cas_prefix',
			array(
				'label'     => esc_html__( 'CAS Prefix', 'elevatewp' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'CAS:', 'elevatewp' ),
				'condition' => array( 'card_content' => 'compounds' ),
			)
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	/**
	 * Register style controls.
	 */
	protected function register_style_controls() {

		/* Card */
		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Background Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ece9e1',
				'selectors' => array(
					'{{WRAPPER}} .npg-card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 10 ),
				'selectors'  => array(
					'{{WRAPPER}} .npg-card' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array(
					'{{WRAPPER}} .npg-card' => 'padding: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_ratio',
			array(
				'label'      => esc_html__( 'Card Aspect Ratio', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 60, 'max' => 130 ) ),
				'default'    => array( 'unit' => '%', 'size' => 92 ),
				'description' => esc_html__( 'Card height relative to its width.', 'elevatewp' ),
				'selectors'  => array(
					'{{WRAPPER}} .npg-card' => 'padding-bottom: 0; aspect-ratio: 100 / {{SIZE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .npg-card',
			)
		);

		$this->end_controls_section();

		/* Brand */
		$this->start_controls_section(
			'section_style_brand',
			array(
				'label' => esc_html__( 'Brand', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'brand_color',
			array(
				'label'     => esc_html__( 'Text Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array(
					'{{WRAPPER}} .npg-card__brand' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'brand_dot_color',
			array(
				'label'     => esc_html__( 'Dot Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#c08a3e',
				'selectors' => array(
					'{{WRAPPER}} .npg-card__brand-dot' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'brand_typography',
				'selector' => '{{WRAPPER}} .npg-card__brand',
			)
		);

		$this->end_controls_section();

		/* Compounds */
		$this->start_controls_section(
			'section_style_compounds',
			array(
				'label' => esc_html__( 'Compounds', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'compound_color',
			array(
				'label'     => esc_html__( 'Name Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array(
					'{{WRAPPER}} .npg-compound__name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'compound_typography',
				'selector' => '{{WRAPPER}} .npg-compound__name',
			)
		);

		$this->add_control(
			'cas_color',
			array(
				'label'     => esc_html__( 'CAS Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#9a958b',
				'selectors' => array(
					'{{WRAPPER}} .npg-compound__cas' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'cas_typography',
				'selector' => '{{WRAPPER}} .npg-compound__cas',
			)
		);

		$this->end_controls_section();

		/* Meta (title + price) */
		$this->start_controls_section(
			'section_style_meta',
			array(
				'label' => esc_html__( 'Title & Price', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => array(
					'{{WRAPPER}} .npg-title a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .npg-title a',
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label'     => esc_html__( 'Price Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#9a958b',
				'selectors' => array(
					'{{WRAPPER}} .npg-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'price_typography',
				'selector' => '{{WRAPPER}} .npg-price',
			)
		);

		$this->add_control(
			'wishlist_color',
			array(
				'label'     => esc_html__( 'Wishlist Icon Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#b9b4aa',
				'selectors' => array(
					'{{WRAPPER}} .npg-wishlist a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the widget on the frontend.
	 */
	protected function render() {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return;
		}

		$settings = $this->get_settings_for_display();
		$query    = $this->build_query_args( $settings );

		$products = wc_get_products( $query );

		if ( empty( $products ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>' . esc_html__( 'No products found for the current query.', 'elevatewp' ) . '</p>';
			}
			return;
		}

		$compound_keys = $this->split_keys( $settings['meta_compound'] );
		$cas_keys      = $this->split_keys( $settings['meta_cas'] );
		$has_wishlist  = ( 'yes' === $settings['show_wishlist'] && function_exists( 'nm_wishlist_button' ) );

		echo '<div class="npg-grid">';

		foreach ( $products as $product ) {
			$this->render_card( $product, $settings, $compound_keys, $cas_keys, $has_wishlist );
		}

		echo '</div>';
	}

	/**
	 * Render a single product card.
	 *
	 * @param \WC_Product $product       Product object.
	 * @param array       $settings      Widget settings.
	 * @param array       $compound_keys Compound meta keys.
	 * @param array       $cas_keys      CAS meta keys.
	 * @param bool        $has_wishlist  Whether the wishlist button is available.
	 */
	protected function render_card( $product, $settings, $compound_keys, $cas_keys, $has_wishlist ) {
		$permalink = get_permalink( $product->get_id() );

		// Several theme/WooCommerce template functions (e.g. nm_wishlist_button())
		// rely on the global $product. Point it at the current product and
		// restore the previous value afterwards.
		$previous_product   = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
		$GLOBALS['product'] = $product;
		?>
		<div class="npg-item">
			<div class="npg-card">
				<a class="npg-card__link" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>"></a>

				<div class="npg-card__brand">
					<?php echo esc_html( $settings['brand_text'] ); ?><?php if ( 'yes' === $settings['brand_dot'] ) : ?><span class="npg-card__brand-dot">.</span><?php endif; ?>
				</div>

				<?php
				if ( 'compounds' === $settings['card_content'] ) {
					$this->render_compounds( $product, $settings, $compound_keys, $cas_keys );
				} else {
					$this->render_details( $product, $settings );
				}
				?>

				<?php if ( 'yes' === $settings['show_bottle'] && has_post_thumbnail( $product->get_id() ) ) : ?>
					<div class="npg-card__bottle">
						<?php echo wp_kses_post( $product->get_image( 'woocommerce_single' ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $settings['disclaimer_text'] ) ) : ?>
					<div class="npg-card__disclaimer"><?php echo esc_html( $settings['disclaimer_text'] ); ?></div>
				<?php endif; ?>
			</div>

			<div class="npg-meta">
				<h3 class="npg-title">
					<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
					<?php if ( $has_wishlist ) : ?>
						<span class="npg-wishlist"><?php nm_wishlist_button(); ?></span>
					<?php endif; ?>
				</h3>
				<div class="npg-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			</div>
		</div>
		<?php
		$GLOBALS['product'] = $previous_product;
	}

	/**
	 * Render the compound + CAS rows for a product.
	 *
	 * @param \WC_Product $product       Product object.
	 * @param array       $settings      Widget settings.
	 * @param array       $compound_keys Compound meta keys.
	 * @param array       $cas_keys      CAS meta keys.
	 */
	protected function render_compounds( $product, $settings, $compound_keys, $cas_keys ) {
		$rows = array();

		foreach ( $compound_keys as $i => $key ) {
			$name = trim( (string) $product->get_meta( $key ) );
			if ( '' === $name ) {
				continue;
			}
			$cas_key = isset( $cas_keys[ $i ] ) ? $cas_keys[ $i ] : '';
			$cas     = $cas_key ? trim( (string) $product->get_meta( $cas_key ) ) : '';
			$rows[]  = array( 'name' => $name, 'cas' => $cas );
		}

		if ( empty( $rows ) ) {
			// Fallback: product short description.
			$short = $product->get_short_description();
			if ( $short ) {
				echo '<div class="npg-card__compounds npg-card__compounds--fallback">' . wp_kses_post( wpautop( $short ) ) . '</div>';
			}
			return;
		}

		echo '<div class="npg-card__compounds">';
		foreach ( $rows as $row ) {
			echo '<div class="npg-compound">';
			echo '<span class="npg-compound__name">' . esc_html( $row['name'] ) . '</span>';
			if ( '' !== $row['cas'] ) {
				echo '<span class="npg-compound__cas">' . esc_html( trim( $settings['cas_prefix'] . ' ' . $row['cas'] ) ) . '</span>';
			}
			echo '</div>';
		}
		echo '</div>';
	}

	/**
	 * Render the SKU + Additional Information rows for a product.
	 *
	 * "Additional Information" mirrors WooCommerce's product tab: weight,
	 * dimensions and any visible product attributes.
	 *
	 * @param \WC_Product $product  Product object.
	 * @param array       $settings Widget settings.
	 */
	protected function render_details( $product, $settings ) {
		$rows = array();

		// SKU.
		if ( 'yes' === $settings['show_sku'] ) {
			$sku = $product->get_sku();
			if ( '' !== (string) $sku ) {
				$rows[] = array(
					'label' => $settings['sku_label'],
					'value' => $sku,
				);
			}
		}

		// Additional information: weight, dimensions and visible attributes.
		if ( 'yes' === $settings['show_additional_info'] ) {
			if ( $product->has_weight() ) {
				$rows[] = array(
					'label' => esc_html__( 'Weight', 'elevatewp' ),
					'value' => wc_format_weight( $product->get_weight() ),
				);
			}

			if ( $product->has_dimensions() ) {
				$rows[] = array(
					'label' => esc_html__( 'Dimensions', 'elevatewp' ),
					'value' => wc_format_dimensions( $product->get_dimensions( false ) ),
				);
			}

			foreach ( $product->get_attributes() as $attribute ) {
				if ( ! $attribute->get_visible() ) {
					continue;
				}

				$name  = $attribute->get_name();
				$value = $product->get_attribute( $name ); // Formatted, handles taxonomy + custom.

				if ( '' === trim( (string) $value ) ) {
					continue;
				}

				$rows[] = array(
					'label' => wc_attribute_label( $name, $product ),
					'value' => $value,
				);
			}
		}

		if ( empty( $rows ) ) {
			return;
		}

		echo '<div class="npg-card__compounds">';
		foreach ( $rows as $row ) {
			echo '<div class="npg-compound">';
			echo '<span class="npg-compound__name">' . esc_html( $row['label'] ) . '</span>';
			echo '<span class="npg-compound__cas">' . esc_html( $row['value'] ) . '</span>';
			echo '</div>';
		}
		echo '</div>';
	}

	/**
	 * Build wc_get_products() query args from settings.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	protected function build_query_args( $settings ) {
		$args = array(
			'status'  => 'publish',
			'limit'   => isset( $settings['limit'] ) ? (int) $settings['limit'] : 8,
			'orderby' => ! empty( $settings['orderby'] ) ? $settings['orderby'] : 'date',
			'order'   => ! empty( $settings['order'] ) ? $settings['order'] : 'DESC',
		);

		if ( ! empty( $settings['category'] ) ) {
			$args['category'] = (array) $settings['category']; // Slugs.
		}

		switch ( $settings['source'] ) {
			case 'featured':
				$args['featured'] = true;
				break;
			case 'sale':
				$args['include'] = wc_get_product_ids_on_sale();
				if ( empty( $args['include'] ) ) {
					$args['include'] = array( 0 ); // Force empty result.
				}
				break;
			case 'best_selling':
				$args['orderby']  = 'meta_value_num';
				$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				$args['order']    = 'DESC';
				break;
			case 'top_rated':
				$args['orderby']  = 'meta_value_num';
				$args['meta_key'] = '_wc_average_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				$args['order']    = 'DESC';
				break;
		}

		return $args;
	}

	/**
	 * Split a comma-separated list of meta keys.
	 *
	 * @param string $value Raw control value.
	 * @return array
	 */
	protected function split_keys( $value ) {
		$keys = array_map( 'trim', explode( ',', (string) $value ) );
		return array_values( array_filter( $keys ) );
	}

	/**
	 * Get product categories for the SELECT2 control.
	 *
	 * @return array slug => name
	 */
	protected function get_product_categories() {
		$options = array();

		if ( ! taxonomy_exists( 'product_cat' ) ) {
			return $options;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->slug ] = $term->name;
		}

		return $options;
	}
}
