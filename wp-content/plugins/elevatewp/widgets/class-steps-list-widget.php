<?php
/**
 * Steps List widget.
 *
 * @package ElevateWP
 */

namespace ElevateWP\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Steps_List_Widget
 *
 * A horizontal numbered "steps" list, matching the ElevateWP design.
 */
class Steps_List_Widget extends Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'elevatewp_steps_list';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Steps List', 'elevatewp' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-number-field';
	}

	/**
	 * Widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'elevatewp' );
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'steps', 'list', 'process', 'number', 'how it works', 'elevatewp' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'elevatewp-steps-list' );
	}

	/**
	 * Register controls.
	 */
	protected function register_controls() {

		/* ---------------------------------------------------------------
		 * Content: Steps
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Steps', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'number',
			array(
				'label'       => esc_html__( 'Number', 'elevatewp' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '1',
				'placeholder' => '1',
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'elevatewp' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Order In Seconds', 'elevatewp' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description', 'elevatewp' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Select your product and place your order in just three clicks.', 'elevatewp' ),
				'rows'        => 3,
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'elevatewp' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ number }}}. {{{ title }}}',
				'default'     => array(
					array(
						'number'      => '1',
						'title'       => esc_html__( 'Order In Seconds', 'elevatewp' ),
						'description' => esc_html__( 'Select your product and place your order in just three clicks.', 'elevatewp' ),
					),
					array(
						'number'      => '2',
						'title'       => esc_html__( 'Fast 2-Day Delivery', 'elevatewp' ),
						'description' => esc_html__( 'Fulfilled the same day from our USA facility. No delays.', 'elevatewp' ),
					),
					array(
						'number'      => '3',
						'title'       => esc_html__( 'Get Support Anytime', 'elevatewp' ),
						'description' => esc_html__( 'Chat with a real team member any time you need a hand.', 'elevatewp' ),
					),
				),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------
		 * Content: Settings
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_settings',
			array(
				'label' => esc_html__( 'Settings', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_connector',
			array(
				'label'        => esc_html__( 'Show Connector Line', 'elevatewp' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'elevatewp' ),
				'label_off'    => esc_html__( 'No', 'elevatewp' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'elevatewp' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				),
				'selectors'      => array(
					'{{WRAPPER}} .elevatewp-steps' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------
		 * Style: Number Circle
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_style_circle',
			array(
				'label' => esc_html__( 'Number Circle', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'circle_size',
			array(
				'label'      => esc_html__( 'Size', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 30,
						'max' => 120,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 64,
				),
				'selectors'  => array(
					'{{WRAPPER}} .elevatewp-step__circle' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'circle_bg_color',
			array(
				'label'     => esc_html__( 'Background Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .elevatewp-step__circle' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'number_color',
			array(
				'label'     => esc_html__( 'Number Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .elevatewp-step__number' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'number_typography',
				'selector' => '{{WRAPPER}} .elevatewp-step__number',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'circle_border',
				'selector' => '{{WRAPPER}} .elevatewp-step__circle',
			)
		);

		$this->add_responsive_control(
			'circle_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'%'  => array(
						'min' => 0,
						'max' => 50,
					),
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 50,
				),
				'selectors'  => array(
					'{{WRAPPER}} .elevatewp-step__circle' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------
		 * Style: Connector
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_style_connector',
			array(
				'label'     => esc_html__( 'Connector Line', 'elevatewp' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_connector' => 'yes',
				),
			)
		);

		$this->add_control(
			'connector_color',
			array(
				'label'     => esc_html__( 'Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#c9c4ba',
				'selectors' => array(
					'{{WRAPPER}} .elevatewp-step:not(:last-child) .elevatewp-step__circle-wrap::after' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'connector_thickness',
			array(
				'label'      => esc_html__( 'Thickness', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1,
				),
				'selectors'  => array(
					'{{WRAPPER}} .elevatewp-step:not(:last-child) .elevatewp-step__circle-wrap::after' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------
		 * Style: Content
		 * --------------------------------------------------------------- */
		$this->start_controls_section(
			'section_style_content',
			array(
				'label' => esc_html__( 'Content', 'elevatewp' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'content_align',
			array(
				'label'     => esc_html__( 'Alignment', 'elevatewp' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'elevatewp' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'elevatewp' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'elevatewp' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .elevatewp-step' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'heading_title',
			array(
				'label'     => esc_html__( 'Title', 'elevatewp' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .elevatewp-step__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .elevatewp-step__title',
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Spacing', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 12,
				),
				'selectors'  => array(
					'{{WRAPPER}} .elevatewp-step__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'heading_description',
			array(
				'label'     => esc_html__( 'Description', 'elevatewp' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Color', 'elevatewp' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#8a857c',
				'selectors' => array(
					'{{WRAPPER}} .elevatewp-step__description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'selector' => '{{WRAPPER}} .elevatewp-step__description',
			)
		);

		$this->add_responsive_control(
			'circle_spacing',
			array(
				'label'      => esc_html__( 'Circle Bottom Spacing', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 28,
				),
				'selectors'  => array(
					'{{WRAPPER}} .elevatewp-step__circle-wrap' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Column Gap', 'elevatewp' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 120,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 30,
				),
				'selectors'  => array(
					'{{WRAPPER}} .elevatewp-steps' => '--elevatewp-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['steps'] ) ) {
			return;
		}

		$connector_class = ( 'yes' === $settings['show_connector'] ) ? ' elevatewp-steps--connected' : '';
		?>
		<div class="elevatewp-steps<?php echo esc_attr( $connector_class ); ?>">
			<?php foreach ( $settings['steps'] as $index => $step ) : ?>
				<?php $repeater_key = $this->get_repeater_setting_key( 'description', 'steps', $index ); ?>
				<?php $this->add_inline_editing_attributes( $repeater_key, 'none' ); ?>
				<div class="elevatewp-step">
					<div class="elevatewp-step__circle-wrap">
						<div class="elevatewp-step__circle">
							<span class="elevatewp-step__number"><?php echo esc_html( $step['number'] ); ?></span>
						</div>
					</div>
					<?php if ( ! empty( $step['title'] ) ) : ?>
						<h3 class="elevatewp-step__title"><?php echo esc_html( $step['title'] ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $step['description'] ) ) : ?>
						<p class="elevatewp-step__description" <?php $this->print_render_attribute_string( $repeater_key ); ?>>
							<?php echo wp_kses_post( $step['description'] ); ?>
						</p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
