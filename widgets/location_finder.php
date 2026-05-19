<?php
/**
 * CEP Location Finder Widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class CEP_location_finder extends \Elementor\Widget_Base {

    public function get_name() { return 'cep_location_finder'; }
    public function get_title() { return __( 'Location Finder', 'elementor-ultra-pro' ); }
    public function get_icon() { return 'eicon-map-pin'; }
    public function get_categories() { return [ 'elementor-ultra-pro' ]; }
    public function get_keywords() { return [ 'map', 'location', 'finder', 'store', 'locator' ]; }

    protected function register_controls() {

        $this->start_controls_section( 'content_section', [
            'label' => __( 'Content', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'title', [
            'label'   => __( 'Header Title', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Find a Location Near You', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'subtitle', [
            'label'   => __( 'Header Subtitle', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Our Locations', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $this->add_control( 'search_placeholder', [
            'label'   => __( 'Search Placeholder', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Search by city or address...', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'locations_heading', [
            'label'     => __( 'Locations', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'title', [
            'label'   => __( 'Location Name', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'New Clinic', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'addr1', [
            'label'   => __( 'Address Line 1', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( '123 Health St', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'addr2', [
            'label'   => __( 'Address Line 2', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => __( 'Toronto, ON, Canada', 'elementor-ultra-pro' ),
            'dynamic' => [ 'active' => true ],
        ] );

        $repeater->add_control( 'lat', [
            'label'   => __( 'Latitude', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '43.6532',
        ] );

        $repeater->add_control( 'lng', [
            'label'   => __( 'Longitude', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '-79.3832',
        ] );

        $repeater->add_control( 'url', [
            'label'   => __( 'Booking/Contact URL', 'elementor-ultra-pro' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'placeholder' => __( 'https://your-link.com', 'elementor-ultra-pro' ),
        ] );

        $this->add_control( 'locations', [
            'label'       => __( 'Location List', 'elementor-ultra-pro' ),
            'type'        => \Elementor\Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [ 
                    'title' => __( 'Main Clinic', 'elementor-ultra-pro' ), 
                    'addr1' => '380 King Street North', 
                    'addr2' => 'Waterloo, ON, Canada',
                    'lat'   => '43.4829',
                    'lng'   => '-80.5259',
                ],
            ],
            'title_field' => '{{{ title }}}',
        ] );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section( 'style_section', [
            'label' => __( 'General Style', 'elementor-ultra-pro' ),
            'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'primary_color', [
            'label'     => __( 'Primary Color', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#1873C4',
            'selectors' => [
                '{{WRAPPER}} .sc-header' => 'background: {{VALUE}}',
                '{{WRAPPER}} .sc-pin' => 'background: {{VALUE}}',
                '{{WRAPPER}} a.sc-btn-book' => 'background: {{VALUE}}',
                '{{WRAPPER}} .sc-item.active' => 'border-left-color: {{VALUE}}',
                '{{WRAPPER}} a.sc-btn-dir' => 'color: {{VALUE}}; border-color: {{VALUE}}',
                '{{WRAPPER}} a.sc-btn-dir svg' => 'stroke: {{VALUE}}',
            ],
        ] );

        $this->add_control( 'accent_color', [
            'label'     => __( 'Accent Color (Hover)', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::COLOR,
            'default'   => '#1260a8',
            'selectors' => [
                '{{WRAPPER}} a.sc-btn-book:hover' => 'background: {{VALUE}}',
                '{{WRAPPER}} .sc-item:hover' => 'background: rgba({{VALUE_RGB}}, .05)',
                '{{WRAPPER}} .sc-item.active' => 'background: rgba({{VALUE_RGB}}, .05)',
            ],
        ] );

        $this->add_responsive_control( 'height', [
            'label'     => __( 'Widget Height', 'elementor-ultra-pro' ),
            'type'      => \Elementor\Controls_Manager::SLIDER,
            'size_units' => [ 'px', 'vh' ],
            'range' => [
                'px' => [ 'min' => 400, 'max' => 1200 ],
                'vh' => [ 'min' => 30, 'max' => 100 ],
            ],
            'default' => [ 'unit' => 'px', 'size' => 650 ],
            'selectors' => [ '{{WRAPPER}} .sc-locator-main' => 'height: {{SIZE}}{{UNIT}};' ],
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $widget_id = $this->get_id();
        $id = 'sc-locator-' . $widget_id;
        
        $locations_data = [];
        if ( ! empty( $settings['locations'] ) ) {
            foreach ( $settings['locations'] as $index => $item ) {
                $locations_data[] = [
                    'id'    => $index,
                    'title' => $item['title'],
                    'a1'    => $item['addr1'],
                    'a2'    => $item['addr2'],
                    'lat'   => (float) $item['lat'],
                    'lng'   => (float) $item['lng'],
                    'url'   => !empty($item['url']['url']) ? $item['url']['url'] : '#',
                ];
            }
        }
        
        $locations_data = array_values($locations_data);
        $primary = !empty($settings['primary_color']) ? $settings['primary_color'] : '#1873C4';

        // Assets
        ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <style>
            #<?php echo $id; ?> {
                font-family: 'DM Sans', sans-serif, system-ui;
                display: flex; flex-direction: column;
                border: 1px solid #c7d8f0; border-radius: 12px; overflow: hidden;
                box-shadow: 0 4px 24px rgba(0,0,0,.08);
                background: #fff;
                height: 650px; /* Force height */
                max-width: 100%;
            }
            #<?php echo $id; ?> .sc-header {
                color: #fff; background: <?php echo $primary; ?>;
                padding: 16px 20px; display: flex; align-items: center; gap: 12px; flex-shrink: 0;
            }
            #<?php echo $id; ?> .sc-header svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 2; flex-shrink: 0; }
            #<?php echo $id; ?> .sc-header-text h2 { font-size: 1.15rem; font-weight: 700; margin: 0; color: #fff; line-height: 1.1; }
            #<?php echo $id; ?> .sc-header-text p { font-size: .85rem; opacity: .9; margin: 5px 0 0 0; color: #fff; }
            #<?php echo $id; ?> .sc-body { display: flex; flex: 1; overflow: hidden; min-height: 0; position: relative; width: 100%; }
            #<?php echo $id; ?> .sc-sidebar {
                width: 360px; min-width: 360px; background: #fff;
                display: flex; flex-direction: column;
                border-right: 1px solid #d0deef; overflow: hidden;
                z-index: 10;
            }
            #<?php echo $id; ?> .sc-search-wrap { padding: 16px; border-bottom: 1px solid #d0deef; background: #fff; }
            #<?php echo $id; ?> .sc-search-box {
                display: flex; align-items: center; gap: 10px;
                background: #f1f6ff; border: 1.5px solid #d0deef; border-radius: 10px; padding: 12px 14px;
            }
            #<?php echo $id; ?> .sc-search-box input { border: none; background: transparent; outline: none; width: 100%; font-size: .92rem; color: #1e3a5f; }
            #<?php echo $id; ?> .sc-count { padding: 12px 16px; font-size: .75rem; color: #6b8aaa; font-weight: 700; border-bottom: 1px solid #d0deef; text-transform: uppercase; letter-spacing: 0.03em; }
            #<?php echo $id; ?> .sc-list-items { overflow-y: auto; flex: 1; display: block!important; }
            #<?php echo $id; ?> .sc-item {
                padding: 20px 16px; border-bottom: 1px solid #edf2f7; cursor: pointer; display: flex; gap: 15px; border-left: 4px solid transparent; transition: all 0.2s;
            }
            #<?php echo $id; ?> .sc-item:hover { background: #f8fbff; }
            #<?php echo $id; ?> .sc-item.active { background: #f1f7ff; border-left-color: <?php echo $primary; ?>; }
            #<?php echo $id; ?> .sc-pin-icon { width: 36px; height: 36px; background: <?php echo $primary; ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
            #<?php echo $id; ?> .sc-pin-icon svg { width: 18px; height: 18px; stroke: #fff; fill: none; stroke-width: 2; }
            #<?php echo $id; ?> .sc-item-info { flex: 1; min-width: 0; }
            #<?php echo $id; ?> .sc-item-name { font-size: 1rem; font-weight: 700; color: #1e3a5f; margin-bottom: 5px; }
            #<?php echo $id; ?> .sc-item-addr { font-size: .85rem; color: #6b8aaa; line-height: 1.5; }
            #<?php echo $id; ?> .sc-item-actions { display: flex; flex-direction: column; gap: 8px; margin-top: 15px; border-top: 1px dashed #d0deef; padding-top: 15px; }
            #<?php echo $id; ?> .sc-widget-btn { text-align: center; border-radius: 8px; padding: 10px 15px; font-weight: 700; text-decoration: none; font-size: .85rem; display: block; border: 1.5px solid transparent; transition: all 0.2s; }
            #<?php echo $id; ?> .sc-btn-book { background: <?php echo $primary; ?>; color: #fff; }
            #<?php echo $id; ?> .sc-btn-book:hover { background: #000; }
            #<?php echo $id; ?> .sc-btn-dir { border-color: <?php echo $primary; ?>; color: <?php echo $primary; ?>; }
            #<?php echo $id; ?> .sc-btn-dir:hover { background: #f1f7ff; }
            #map-<?php echo $id; ?> { flex: 1; height: 100%; background: #f0f0f0; z-index: 5; }

            @media(max-width: 768px) {
                #<?php echo $id; ?> { height: auto; min-height: 600px; }
                #<?php echo $id; ?> .sc-body { flex-direction: column; height: auto; }
                #<?php echo $id; ?> .sc-sidebar { width: 100%; min-width: 0; height: 450px; border-right: none; }
                #map-<?php echo $id; ?> { height: 300px; order: -1; flex: none; }
            }
        </style>
        <?php
        $height = ! empty( $settings['height']['size'] ) ? $settings['height']['size'] . $settings['height']['unit'] : '650px';
        ?>
        <div id="<?php echo $id; ?>" class="sc-locator-main" style="height: <?php echo esc_attr($height); ?>;">
            <div class="sc-header">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <div class="sc-header-text">
                    <h2><?php echo esc_html($settings['title']); ?></h2>
                    <p><?php echo esc_html($settings['subtitle']); ?></p>
                </div>
            </div>
            <div class="sc-body">
                <div class="sc-sidebar">
                    <div class="sc-search-wrap">
                        <div class="sc-search-box">
                            <input type="text" class="sc-search-input" placeholder="<?php echo esc_attr($settings['search_placeholder']); ?>">
                        </div>
                    </div>
                    <div class="sc-count"><?php printf( __( 'Locations Found: %d', 'elementor-ultra-pro' ), count($locations_data) ); ?></div>
                    <div class="sc-list-items"></div>
                </div>
                <div id="map-<?php echo $id; ?>" class="sc-map-container"></div>
            </div>
        </div>

        <script>
        (function($){
            var initWidget = function($scope) {
                var widgetId = '<?php echo $id; ?>';
                var locations = <?php echo json_encode($locations_data); ?>;
                var $container = $('#' + widgetId);
                var mapEl = document.getElementById('map-' + widgetId);
                var $list = $container.find('.sc-list-items');
                var $searchInput = $container.find('.sc-search-input');
                var markers = [];

                if (typeof L === 'undefined') {
                    setTimeout(function(){ initWidget($scope); }, 200);
                    return;
                }
                
                if (!mapEl || !locations.length) return;

                // ── Map Init ──
                var map = L.map(mapEl).setView([locations[0].lat, locations[0].lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

                // ── Functions ──
                function renderSidebar(filtered) {
                    $list.empty();
                    filtered.forEach(function(loc, i) {
                        var item = $('<div class="sc-item" data-idx="'+i+'">' +
                            '<div class="sc-pin-icon"><svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg></div>' +
                            '<div class="sc-item-info">' +
                                '<div class="sc-item-name">'+loc.title+'</div>' +
                                '<div class="sc-item-addr">'+loc.a1+'<br>'+loc.a2+'</div>' +
                                '<div class="sc-item-actions">' +
                                    '<a class="sc-widget-btn sc-btn-book" href="'+loc.url+'" target="_blank">Book Appointment</a>' +
                                    '<a class="sc-widget-btn sc-btn-dir" href="https://www.google.com/maps/dir/?api=1&destination='+encodeURIComponent(loc.title+', '+loc.a1+', '+loc.a2)+'" target="_blank">Get Directions</a>' +
                                '</div>' +
                            '</div>' +
                        '</div>');

                        item.on('click', function(e) {
                            if ($(e.target).closest('a').length) return;
                            selectLocation(i, true);
                        });
                        $list.append(item);
                    });
                }

                function selectLocation(idx, pan) {
                    $container.find('.sc-item').removeClass('active').filter('[data-idx="'+idx+'"]').addClass('active');
                    var loc = locations[idx];
                    if (pan) {
                        map.setView([loc.lat, loc.lng], 15, {animate: true});
                        setTimeout(function(){ markers[idx].openPopup(); }, 400);
                    } else {
                        markers[idx].openPopup();
                    }
                    var $active = $container.find('.sc-item.active');
                    if($active.length) $active[0].scrollIntoView({behavior:'smooth', block:'nearest'});
                }

                // ── Markers ──
                locations.forEach(function(loc, i) {
                    var m = L.marker([loc.lat, loc.lng]).addTo(map);
                    m.bindPopup('<div style="padding:5px;"><h3 style="margin:0 0 5px 0;font-size:14px;">'+loc.title+'</h3><p style="margin:0 0 10px 0;font-size:12px;color:#666;">'+loc.a1+'</p><a href="'+loc.url+'" target="_blank" style="background:<?php echo $primary; ?>;color:#fff;display:block;text-align:center;padding:5px;text-decoration:none;border-radius:4px;font-weight:700;font-size:11px;">Book Now</a></div>');
                    m.on('click', function() { selectLocation(i, false); });
                    markers.push(m);
                });

                // ── Search ──
                $searchInput.on('input', function() {
                    var val = $(this).val().toLowerCase();
                    var filtered = locations.filter(function(l) {
                        return (l.title + l.a1 + l.a2).toLowerCase().indexOf(val) > -1;
                    });
                    renderSidebar(filtered);
                    if (filtered.length) {
                        var b = L.latLngBounds(filtered.map(function(l){ return [l.lat, l.lng]; }));
                        map.fitBounds(b, {padding:[40,40]});
                    }
                });

                renderSidebar(locations);
                setTimeout(function(){ map.invalidateSize(); }, 500);
            };

            $(window).on('elementor/frontend/init', function() {
                elementorFrontend.hooks.addAction('frontend/element_ready/cep_location_finder.default', initWidget);
            });
            // Compatibility for manual run if already on page
            $(document).ready(function(){ 
                if(!window.elementorFrontend) initWidget(); 
            });
        })(jQuery);
        </script>
        <?php
    }
}
