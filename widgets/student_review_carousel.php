<?php
if (!defined('ABSPATH'))
	exit;

class CEP_student_review_carousel extends \Elementor\Widget_Base
{

	public function get_name()
	{
		return 'cep_student_review_carousel';
	}

	public function get_title()
	{
		return __('Advanced Student Reviews', 'elementor-ultra-pro');
	}

	public function get_icon()
	{
		return 'eicon-testimonial-carousel';
	}

	public function get_categories()
	{
		return ['elementor-ultra-pro'];
	}

	public function get_script_depends()
	{
		return ['swiper'];
	}

	public function get_style_depends()
	{
		return ['swiper'];
	}

	protected function register_controls()
	{
		// Content Section
		$this->start_controls_section(
			'content_section',
			[
				'label' => __('Reviews', 'elementor-ultra-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => __('Subtitle', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __('Our Students Review', 'elementor-ultra-pro'),
			]
		);

		$this->add_control(
			'title',
			[
				'label' => __('Title', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __('What Our Students Are Saying', 'elementor-ultra-pro'),
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			[
				'label' => __('Student Image', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => ['active' => true],
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'rating_badge',
			[
				'label' => __('Rating Badge', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '5.0',
				'dynamic' => ['active' => true],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label' => __('Name', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __('Student Name', 'elementor-ultra-pro'),
				'dynamic' => ['active' => true],
			]
		);

		$repeater->add_control(
			'designation',
			[
				'label' => __('Designation', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => __('Student / Developer', 'elementor-ultra-pro'),
				'dynamic' => ['active' => true],
			]
		);

		$repeater->add_control(
			'content',
			[
				'label' => __('Review Text', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __('Write an amazing review or testimonial replacing this text.', 'elementor-ultra-pro'),
				'dynamic' => ['active' => true],
			]
		);

		$repeater->add_responsive_control(
			'stars',
			[
				'label' => __('Star Rating', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 5,
				'step' => 1,
				'default' => 5,
			]
		);

		$this->add_control(
			'reviews',
			[
				'label' => __('Reviews List', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					['name' => __('Student 1', 'elementor-ultra-pro'), 'content' => __('Review 1 description.', 'elementor-ultra-pro')],
					['name' => __('Student 2', 'elementor-ultra-pro'), 'content' => __('Review 2 description.', 'elementor-ultra-pro')],
					['name' => __('Student 3', 'elementor-ultra-pro'), 'content' => __('Review 3 description.', 'elementor-ultra-pro')],
				],
				'title_field' => '{{{ name }}}',
			]
		);

		$this->end_controls_section();

		// Carousel Configuration Section
		$this->start_controls_section(
			'carousel_settings_section',
			[
				'label' => __('Carousel Settings', 'elementor-ultra-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label' => __('Columns', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 3,
				'tablet_default' => 2,
				'mobile_default' => 1,
			]
		);

		$this->add_responsive_control(
			'gap',
			[
				'label' => __('Gap (px)', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 30,
			]
		);

		$this->add_control(
			'show_nav',
			[
				'label' => __('Show Navigation', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'show_pagination',
			[
				'label' => __('Show Pagination', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_control(
			'autoplay',
			[
				'label' => __('Autoplay', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->add_responsive_control(
			'autoplay_speed',
			[
				'label' => __('Autoplay Speed (ms)', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 3000,
				'condition' => ['autoplay' => 'yes'],
			]
		);

		$this->add_control(
			'show_shapes',
			[
				'label' => __('Show Background Shapes', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

		// Background Style
		$this->start_controls_section(
			'section_background_style',
			[
				'label' => __('Widget Background', 'elementor-ultra-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'widget_background',
				'types' => ['classic', 'gradient'],
				'selector' => '{{WRAPPER}} .cep-student-review-wrapper',
			]
		);

		$this->end_controls_section();

		// Header Style
		$this->start_controls_section(
			'style_header_section',
			[
				'label' => __('Header Settings', 'elementor-ultra-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'subtitle_color',
			[
				'label' => __('Subtitle Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .cep-subtitle' => 'color: {{VALUE}};'],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .cep-subtitle',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => __('Title Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .cep-title' => 'color: {{VALUE}};'],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .cep-title',
			]
		);

		$this->end_controls_section();

		// Navigation Style
		$this->start_controls_section(
			'style_nav_section',
			[
				'label' => __('Navigation Controls', 'elementor-ultra-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'nav_icon_color',
			[
				'label' => __('Icon Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .custom-swiper-btn' => 'color: {{VALUE}};'],
			]
		);

		$this->add_control(
			'nav_bg_color',
			[
				'label' => __('Background Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .custom-swiper-btn' => 'background-color: {{VALUE}};'],
			]
		);

		$this->add_control(
			'nav_dashed_color',
			[
				'label' => __('Dashed Line Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .nav-btn-wrap' => 'border-color: {{VALUE}};'],
			]
		);

		$this->end_controls_section();

		// Card Appearance Style
		$this->start_controls_section(
			'style_active_section',
			[
				'label' => __('Card Appearance', 'elementor-ultra-pro'),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'active_bg_color',
			[
				'label' => __('Active Slide Background', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .swiper-slide-active .student-card' => 'background-color: {{VALUE}} !important;'],
				'default' => '#ffffff',
			]
		);

		$this->add_control(
			'inactive_bg_color',
			[
				'label' => __('Inactive Slide Background', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-slide:not(.swiper-slide-active) .student-card' => 'background-color: {{VALUE}};',
				],
				'default' => 'transparent',
			]
		);

		$this->add_control(
			'active_text_color',
			[
				'label' => __('Active Slide Text Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-slide-active .student-card *' => 'color: {{VALUE}} !important;',
				],
				'default' => '#333333',
			]
		);

		$this->add_control(
			'inactive_text_color',
			[
				'label' => __('Inactive Slide Text Color', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .swiper-slide:not(.swiper-slide-active) .student-card *' => 'color: {{VALUE}};',
				],
				'default' => '#ffffff',
			]
		);

		$this->add_control(
			'avatar_bg_color',
			[
				'label' => __('Avatar Diamond Background', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .avatar-shape' => 'background-color: {{VALUE}};'],
				'default' => 'rgba(255,255,255,0.0)',
			]
		);

		$this->add_control(
			'avatar_border_color',
			[
				'label' => __('Avatar Diamond Border', 'elementor-ultra-pro'),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => ['{{WRAPPER}} .avatar-shape' => 'border-color: {{VALUE}};'],
				'default' => 'rgba(255,255,255,0.3)',
			]
		);

		$this->end_controls_section();
	}

	protected function render()
	{
		$settings = $this->get_settings_for_display();

		if (empty($settings['reviews'])) {
			return;
		}

		// Unique ID per widget instance
		$uid = 'cep-sr-' . $this->get_id();
		$swiper_id = 'swiper-' . $uid;

		$cols_desktop = !empty($settings['columns']) ? intval($settings['columns']) : 3;
		$cols_tablet = !empty($settings['columns_tablet']) ? intval($settings['columns_tablet']) : 2;
		$cols_mobile = !empty($settings['columns_mobile']) ? intval($settings['columns_mobile']) : 1;
		$gap = !empty($settings['gap']) ? intval($settings['gap']) : 30;

		$active_bg = !empty($settings['active_bg_color']) ? $settings['active_bg_color'] : '#ffffff';
		$active_txt = !empty($settings['active_text_color']) ? $settings['active_text_color'] : '#333333';

		// Loop always enabled — Swiper will duplicate slides automatically
		$total_slides = count($settings['reviews']);
		$loop_js = 'true';
		// loopedSlides = total slides (ensures all cards are cloned for smooth infinite loop)
		$looped_slides = $total_slides;
		?>

		<style>
			/* ── Wrapper ──────────────────────────────────────── */
			#<?php echo $uid; ?>.cep-student-review-wrapper {
				position: relative;
				padding: 60px 20px 40px;
				z-index: 1;
				overflow: hidden;
				border-radius: 12px;
				--cep-active-bg:
					<?php echo esc_html($active_bg); ?>
				;
				--cep-active-txt:
					<?php echo esc_html($active_txt); ?>
				;
			}

			/* ── Swiper outer container (overflow must be hidden) */
			#<?php echo $uid; ?> .cep-swiper-outer {
				overflow: hidden;
				padding: 20px 0 10px;
				/* room for box-shadow */
			}

			#<?php echo $uid; ?> .swiper-wrapper {
				align-items: center;
				/* vertically centre cards */
				transition-timing-function: ease-in-out !important;
			}

			#<?php echo $uid; ?> .swiper-slide {
				height: auto;
				display: flex;
				align-items: stretch;
			}

			/* ── Card ─────────────────────────────────────────── */
			#<?php echo $uid; ?> .student-card {
				width: 100%;
				border-radius: 12px;
				padding: 40px 30px;
				text-align: center;
				position: relative;
				border: 1px solid rgba(255, 255, 255, 0.15);
				display: flex;
				flex-direction: column;
				align-items: center;
				background-color: transparent;
				/* smooth transition for ALL properties */
				transition: transform 0.5s ease, opacity 0.5s ease,
					background-color 0.5s ease, box-shadow 0.5s ease,
					border-color 0.5s ease;
				will-change: transform, opacity;
			}

			/* Inactive cards */
			#<?php echo $uid; ?> .swiper-slide:not(.swiper-slide-active) .student-card {
				transform: scale(0.88);
				opacity: 0.65;
			}

			/* Active card */
			#<?php echo $uid; ?> .swiper-slide-active .student-card {
				transform: scale(1);
				opacity: 1;
				box-shadow: 0 12px 48px rgba(0, 0, 0, 0.18);
				border-color: transparent !important;
				background-color: #d6a6ad00;
			}

			#<?php echo $uid; ?> .swiper-slide-active .student-card * {
				color: var(--cep-active-txt) !important;
			}

			/* Keep stars gold even on active */
			#<?php echo $uid; ?> .swiper-slide-active .stars {
				color: #ffb800 !important;
			}

			/* ── Avatar ───────────────────────────────────────── */
			#<?php echo $uid; ?> .avatar-wrap {
				position: relative;
				width: 100px;
				height: 100px;
				margin: 0 auto 28px;
				flex-shrink: 0;
			}

			#<?php echo $uid; ?> .avatar-shape {
				position: absolute;
				inset: 0;
				transform: rotate(45deg);
				border: 1px solid rgba(255, 255, 255, 0.3);
				border-radius: 12px;
				z-index: 1;
			}

			#<?php echo $uid; ?> .avatar-img {
				position: relative;
				z-index: 2;
				width: 100px;
				height: 100px;
				border-radius: 12px;
				object-fit: cover;
			}

			#<?php echo $uid; ?> .badge {
				position: absolute;
				bottom: -6px;
				right: -10px;
				z-index: 3;
				background: #90b5ff;
				color: #fff;
				font-size: 11px;
				font-weight: 700;
				width: 32px;
				height: 32px;
				border-radius: 50%;
				display: flex;
				align-items: center;
				justify-content: center;
				border: 2px solid #fff;
			}

			/* ── Typography ───────────────────────────────────── */
			#<?php echo $uid; ?> .student-name {
				font-size: 20px;
				font-weight: 700;
				margin-bottom: 4px;
			}

			#<?php echo $uid; ?> .student-designation {
				font-size: 13px;
				margin-bottom: 18px;
				opacity: 0.8;
			}

			#<?php echo $uid; ?> .review-text {
				font-size: 14px;
				line-height: 1.7;
				margin-bottom: 22px;
				flex-grow: 1;
			}

			#<?php echo $uid; ?> .stars {
				color: #ffb800;
				font-size: 16px;
			}

			#<?php echo $uid; ?> .stars i {
				margin: 0 1px;
			}

			/* ── Header row ───────────────────────────────────── */
			#<?php echo $uid; ?> .cep-header-row {
				display: flex;
				justify-content: space-between;
				align-items: flex-end;
				margin-bottom: 30px;
				padding: 0 10px;
				position: relative;
				z-index: 2;
				gap: 20px;
			}

			#<?php echo $uid; ?> .cep-header-text {
				flex: 1;
			}

			#<?php echo $uid; ?> .cep-subtitle {
				font-size: 16px;
				color: #fff;
				margin: 0 0 8px;
				font-weight: 500;
			}

			#<?php echo $uid; ?> .cep-title {
				font-size: 36px;
				color: #fff;
				margin: 0;
				font-weight: 700;
				line-height: 1.2;
			}

			/* ── Navigation ───────────────────────────────────── */
			#<?php echo $uid; ?> .cep-nav-controls {
				display: flex;
				gap: 12px;
				flex-shrink: 0;
			}

			#<?php echo $uid; ?> .nav-btn-wrap {
				border: 1px dashed rgba(255, 255, 255, 0.6);
				border-radius: 50%;
				padding: 4px;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				transition: border-color 0.3s, transform 0.3s;
			}

			#<?php echo $uid; ?> .nav-btn-wrap:hover {
				border-color: #fff;
				transform: translateY(-2px);
			}

			#<?php echo $uid; ?> .custom-swiper-btn {
				width: 42px;
				height: 42px;
				border-radius: 50%;
				background: #fff;
				color: #0056FF;
				display: flex;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
				transition: background 0.3s, color 0.3s;
				font-size: 16px;
				/* prevent Swiper disabled styles from hiding buttons */
				pointer-events: auto !important;
				opacity: 1 !important;
			}

			#<?php echo $uid; ?> .nav-btn-wrap:hover .custom-swiper-btn {
				background: #0056FF;
				color: #fff;
			}

			/* ── Pagination ───────────────────────────────────── */
			#<?php echo $uid; ?> .swiper-pagination {
				position: relative;
				margin-top: 28px;
				display: flex;
				justify-content: center;
				align-items: center;
				gap: 8px;
			}

			#<?php echo $uid; ?> .swiper-pagination-bullet {
				background: transparent;
				border: 1px solid rgba(255, 255, 255, 0.6);
				opacity: 0.5;
				width: 14px;
				height: 14px;
				margin: 0 !important;
				border-radius: 50%;
				transition: opacity 0.3s, border-color 0.3s;
				cursor: pointer;
				box-sizing: border-box;
			}

			#<?php echo $uid; ?> .swiper-pagination-bullet-active {
				opacity: 1;
				position: relative;
			}

			#<?php echo $uid; ?> .swiper-pagination-bullet-active::after {
				content: '';
				position: absolute;
				top: 50%;
				left: 50%;
				transform: translate(-50%, -50%);
				width: 6px;
				height: 6px;
				background: #fff;
				border-radius: 50%;
			}

			/* ── Background animated shapes ───────────────────── */
			#<?php echo $uid; ?> .bg-shapes-wrap {
				position: absolute;
				inset: 0;
				overflow: hidden;
				z-index: -1;
				pointer-events: none;
			}

			#<?php echo $uid; ?> .bg-shape {
				position: absolute;
				background: rgba(255, 255, 255, 0.06);
				border-radius: 20px;
				animation: cepFloatShape linear infinite;
			}

			#<?php echo $uid; ?> .bg-shape.s1 {
				width: 120px;
				height: 120px;
				left: 10%;
				bottom: -150px;
				animation-duration: 20s;
				animation-delay: 0s;
			}

			#<?php echo $uid; ?> .bg-shape.s2 {
				width: 200px;
				height: 200px;
				right: 5%;
				bottom: -250px;
				animation-duration: 28s;
				animation-delay: 5s;
			}

			#<?php echo $uid; ?> .bg-shape.s3 {
				width: 80px;
				height: 80px;
				left: 30%;
				bottom: -100px;
				animation-duration: 15s;
				animation-delay: 2s;
			}

			#<?php echo $uid; ?> .bg-shape.s4 {
				width: 180px;
				height: 180px;
				right: 35%;
				bottom: -200px;
				animation-duration: 24s;
				animation-delay: 10s;
			}

			@keyframes cepFloatShape {
				0% {
					transform: translateY(0) rotate(0deg);
					opacity: 0;
				}

				10% {
					opacity: 1;
				}

				90% {
					opacity: 1;
				}

				100% {
					transform: translateY(-120vh) rotate(360deg);
					opacity: 0;
				}
			}

			/* ── Responsive ───────────────────────────────────── */
			@media (max-width: 768px) {
				#<?php echo $uid; ?> .cep-header-row {
					flex-direction: column;
					align-items: flex-start;
				}

				#<?php echo $uid; ?> .cep-title {
					font-size: 26px;
				}
			}
		</style>

		<div id="<?php echo esc_attr($uid); ?>" class="cep-student-review-wrapper">

			<?php if ($settings['show_shapes'] === 'yes'): ?>
				<div class="bg-shapes-wrap" aria-hidden="true">
					<div class="bg-shape s1"></div>
					<div class="bg-shape s2"></div>
					<div class="bg-shape s3"></div>
					<div class="bg-shape s4"></div>
				</div>
			<?php endif; ?>

			<!-- Header -->
			<div class="cep-header-row">
				<div class="cep-header-text">
					<?php if (!empty($settings['subtitle'])): ?>
						<p class="cep-subtitle"><?php echo esc_html($settings['subtitle']); ?></p>
					<?php endif; ?>
					<?php if (!empty($settings['title'])): ?>
						<h2 class="cep-title"><?php echo esc_html($settings['title']); ?></h2>
					<?php endif; ?>
				</div>

				<?php if ($settings['show_nav'] === 'yes'): ?>
					<div class="cep-nav-controls">
						<div class="nav-btn-wrap cep-prev-<?php echo esc_attr($uid); ?>" role="button" aria-label="Previous">
							<div class="custom-swiper-btn"><i class="fas fa-angle-left"></i></div>
						</div>
						<div class="nav-btn-wrap cep-next-<?php echo esc_attr($uid); ?>" role="button" aria-label="Next">
							<div class="custom-swiper-btn"><i class="fas fa-angle-right"></i></div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Swiper — use ONE class only (not both .swiper and .swiper-container) -->
			<div class="cep-swiper-outer">
				<div id="<?php echo esc_attr($swiper_id); ?>" class="swiper">
					<div class="swiper-wrapper">
						<?php foreach ($settings['reviews'] as $item): ?>
							<div class="swiper-slide elementor-repeater-item-<?php echo esc_attr($item['_id']); ?>">
								<div class="student-card has-border">

									<div class="avatar-wrap">
										<div class="avatar-shape"></div>
										<?php if (!empty($item['image']['url'])): ?>
											<img src="<?php echo esc_url($item['image']['url']); ?>"
												alt="<?php echo esc_attr($item['name']); ?>" class="avatar-img" loading="lazy">
										<?php endif; ?>
										<?php if (!empty($item['rating_badge'])): ?>
											<div class="badge" aria-label="Rating <?php echo esc_attr($item['rating_badge']); ?>">
												<?php echo esc_html($item['rating_badge']); ?>
											</div>
										<?php endif; ?>
									</div>

									<div class="student-name"><?php echo esc_html($item['name']); ?></div>
									<div class="student-designation"><?php echo esc_html($item['designation']); ?></div>
									<div class="review-text"><?php echo wp_kses_post($item['content']); ?></div>

									<div class="stars" aria-label="<?php echo esc_attr($item['stars']); ?> out of 5 stars">
										<?php
										$stars = intval($item['stars']);
										for ($i = 1; $i <= 5; $i++) {
											echo $i <= $stars
												? '<i class="fas fa-star"></i>'
												: '<i class="far fa-star"></i>';
										}
										?>
									</div>

								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<?php if ($settings['show_pagination'] === 'yes'): ?>
						<div class="swiper-pagination" id="pag-<?php echo esc_attr($uid); ?>"></div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<script>
			(function () {
				var uid = <?php echo json_encode($uid); ?>;
				var swiperId = <?php echo json_encode($swiper_id); ?>;
				var swiperInstance = null;

				var config = {
					loop: true,
					loopedSlides: <?php echo esc_js($looped_slides); ?>,  // clone ALL slides for smooth infinite loop
					centeredSlides: true,
					speed: 700,
					spaceBetween: <?php echo esc_js($gap); ?>,
					slidesPerView: <?php echo esc_js($cols_desktop); ?>,
					watchSlidesProgress: true,
					grabCursor: true,
					observer: true,   // auto-reinit if DOM changes (Elementor editor)
					observeParents: true,

					<?php if ($settings['show_pagination'] === 'yes'): ?>
																																																										pagination: {
							el: '#pag-' + uid,
							clickable: true,
							dynamicBullets: true,
						},
					<?php endif; ?>

																																										<?php if ($settings['autoplay'] === 'yes'): ?>
																																																										autoplay: {
							delay: <?php echo esc_js($settings['autoplay_speed']); ?>,
							disableOnInteraction: false,   // keeps playing after manual swipe
							pauseOnMouseEnter: true,    // pause on hover
							waitForTransition: false,   // next slide starts timing immediately
						},
					<?php endif; ?>

																																								breakpoints: {
						0: { slidesPerView: <?php echo esc_js($cols_mobile); ?>, spaceBetween: 16 },
						768: { slidesPerView: <?php echo esc_js($cols_tablet); ?>, spaceBetween: 20 },
						1024: { slidesPerView: <?php echo esc_js($cols_desktop); ?>, spaceBetween: <?php echo esc_js($gap); ?> },
					},
				};

				/* Attach prev/next click listeners to our custom buttons */
				function attachNav(swiper) {
					var prevBtn = document.querySelector('.cep-prev-' + uid);
					var nextBtn = document.querySelector('.cep-next-' + uid);
					if (prevBtn) {
						prevBtn.addEventListener('click', function () {
							swiper.slidePrev(700);
						});
					}
					if (nextBtn) {
						nextBtn.addEventListener('click', function () {
							swiper.slideNext(700);
						});
					}
				}

				function initSwiper() {
					if (typeof Swiper === 'undefined') {
						setTimeout(initSwiper, 300);
						return;
					}

					var swiperEl = document.getElementById(swiperId);
					if (!swiperEl) return;

					// Destroy previous instance cleanly before reinit (important for Elementor editor)
					if (swiperInstance && typeof swiperInstance.destroy === 'function') {
						swiperInstance.destroy(true, true);
						swiperInstance = null;
					}

					swiperInstance = new Swiper(swiperEl, config);
					attachNav(swiperInstance);

					// Ensure autoplay starts (some Swiper versions need explicit call)
					<?php if ($settings['autoplay'] === 'yes'): ?>
						if (swiperInstance.autoplay && !swiperInstance.autoplay.running) {
							swiperInstance.autoplay.start();
						}
					<?php endif; ?>
				}

				/* ── Elementor editor hook (fires every time widget is re-rendered) ── */
				if (window.elementorFrontend && window.elementorFrontend.hooks) {
					window.elementorFrontend.hooks.addAction(
						'frontend/element_ready/cep_student_review_carousel.default',
						function () { setTimeout(initSwiper, 100); }
					);
				}

				/* ── Standard page load fallback ─────────────────────────────────── */
				if (document.readyState === 'loading') {
					document.addEventListener('DOMContentLoaded', function () { setTimeout(initSwiper, 100); });
				} else {
					setTimeout(initSwiper, 100); // small delay ensures Swiper library is ready
				}

			})();
		</script>
		<?php
	}
}