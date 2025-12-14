<?php
if (!defined('ABSPATH')) {
    exit;
}

class Wheels_Elementor_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'wheels_widget';
    }

    public function get_title() {
        return __('Tire Filter Widget', 'wheels-elementor-widgets');
    }

    public function get_icon() {
        return 'eicon-circle-o';
    }

    public function get_categories() {
        return ['wheels-category'];
    }

    public function get_keywords() {
        return ['tires', 'wheels', 'filter', 'search'];
    }

    protected function register_controls() {
        // General Settings
        $this->start_controls_section(
            'general_section',
            [
                'label' => __('General Settings', 'wheels-elementor-widgets'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => __('Button Text', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Find Tires', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'background_image',
            [
                'label' => __('Background Image', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $this->end_controls_section();

        // Filter Fields - Season, Size, Height, Width
        $this->start_controls_section(
            'filter_section',
            [
                'label' => __('Filter Fields', 'wheels-elementor-widgets'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Season field name (checkbox)
        $this->add_control(
            'season_field',
            [
                'label' => __('Season Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'season-summer-e9bae7e',
                'description' => __('ACF field name for Season (checkbox)', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'season_label',
            [
                'label' => __('Season Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Season',
            ]
        );

        // Size field name
        $this->add_control(
            'size_field',
            [
                'label' => __('Size Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'customs-search-filter-size-e9bae7e',
                'description' => __('ACF field name for Size', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'size_label',
            [
                'label' => __('Size Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Size',
            ]
        );

        // Height field name
        $this->add_control(
            'height_field',
            [
                'label' => __('Height Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'height-search-filter-profile-e9bae7e',
                'description' => __('ACF field name for Height', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'height_label',
            [
                'label' => __('Height Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Height',
            ]
        );

        // Width field name
        $this->add_control(
            'width_field',
            [
                'label' => __('Width Field Name', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'search-filter-width-e9bae7e',
                'description' => __('ACF field name for Width', 'wheels-elementor-widgets'),
            ]
        );

        $this->add_control(
            'width_label',
            [
                'label' => __('Width Label', 'wheels-elementor-widgets'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Width',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Get field names
        $season_field = $settings['season_field'] ?: 'season-summer-e9bae7e';
        $size_field = $settings['size_field'] ?: 'customs-search-filter-size-e9bae7e';
        $height_field = $settings['height_field'] ?: 'height-search-filter-profile-e9bae7e';
        $width_field = $settings['width_field'] ?: 'search-filter-width-e9bae7e';

        // Get values from products
        $season_values = $this->get_field_values($season_field);
        $size_values = $this->get_field_values($size_field);
        $height_values = $this->get_field_values($height_field);
        $width_values = $this->get_field_values($width_field);

        // Labels
        $season_label = $settings['season_label'] ?: 'Season';
        $size_label = $settings['size_label'] ?: 'Size';
        $height_label = $settings['height_label'] ?: 'Height';
        $width_label = $settings['width_label'] ?: 'Width';
        $button_text = $settings['button_text'] ?: 'Find Tires';
        $bg_image = $settings['background_image']['url'] ?? '';

        // Get shop URL
        $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
        ?>

        <div class="wheels-wrapper" <?php echo $bg_image ? 'style="background-image: url(\'' . esc_url($bg_image) . '\')"' : ''; ?>>
            <div class="wheels-block">
                <form class="wheels-form" id="wheels-filter-form" action="<?php echo esc_url($shop_url); ?>" method="GET">

                    <!-- Season Radio Buttons (Single Selection Only) -->
                    <div class="wheels-param wheels-param--radio">
                        <div class="wheels-param__label"><?php echo esc_html($season_label); ?></div>
                        <div class="wheels-param__radios">
                            <?php if (!empty($season_values)): ?>
                                <?php foreach ($season_values as $index => $value): ?>
                                    <label class="wheels-radio">
                                        <input type="radio"
                                               name="meta_<?php echo esc_attr($season_field); ?>"
                                               value="<?php echo esc_attr($value); ?>"
                                               id="season-<?php echo esc_attr($index); ?>"
                                               class="wheels-radio__input season-radio">
                                        <span class="wheels-radio__label"><?php echo esc_html($value); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span class="wheels-no-values"><?php esc_html_e('No options available', 'wheels-elementor-widgets'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Size -->
                    <div class="wheels-param">
                        <label for="wheels-size" class="wheels-param__label"><?php echo esc_html($size_label); ?></label>
                        <select id="wheels-size" name="meta_<?php echo esc_attr($size_field); ?>" class="wheels-param__input">
                            <option value=""><?php esc_html_e('Select', 'wheels-elementor-widgets'); ?></option>
                            <?php foreach ($size_values as $value): ?>
                                <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Height -->
                    <div class="wheels-param">
                        <label for="wheels-height" class="wheels-param__label"><?php echo esc_html($height_label); ?></label>
                        <select id="wheels-height" name="meta_<?php echo esc_attr($height_field); ?>" class="wheels-param__input">
                            <option value=""><?php esc_html_e('Select', 'wheels-elementor-widgets'); ?></option>
                            <?php foreach ($height_values as $value): ?>
                                <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Width -->
                    <div class="wheels-param">
                        <label for="wheels-width" class="wheels-param__label"><?php echo esc_html($width_label); ?></label>
                        <select id="wheels-width" name="meta_<?php echo esc_attr($width_field); ?>" class="wheels-param__input">
                            <option value=""><?php esc_html_e('Select', 'wheels-elementor-widgets'); ?></option>
                            <?php foreach ($width_values as $value): ?>
                                <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($value); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <input type="hidden" name="post_type" value="product">

                    <footer class="wheels-footer">
                        <button type="submit" class="wheels-button">
                            <?php echo esc_html($button_text); ?>
                        </button>
                    </footer>
                </form>
            </div>
        </div>

        <script type="text/javascript">
        (function() {
            // Remove empty parameters before submit
            document.getElementById('wheels-filter-form').addEventListener('submit', function(e) {
                // Handle select dropdowns
                var selects = this.querySelectorAll('select');
                selects.forEach(function(select) {
                    if (!select.value || select.value === '') {
                        select.removeAttribute('name');
                    }
                });

                // Handle radio buttons - remove if none is selected
                var radioGroups = {};
                var radios = this.querySelectorAll('input[type="radio"]');
                radios.forEach(function(radio) {
                    if (!radioGroups[radio.name]) {
                        radioGroups[radio.name] = [];
                    }
                    radioGroups[radio.name].push(radio);
                });

                // Check each radio group and remove name if none selected
                Object.keys(radioGroups).forEach(function(groupName) {
                    var hasChecked = radioGroups[groupName].some(function(radio) {
                        return radio.checked;
                    });
                    if (!hasChecked) {
                        radioGroups[groupName].forEach(function(radio) {
                            radio.removeAttribute('name');
                        });
                    }
                });
            });
        })();
        </script>
        <?php
    }

    /**
     * Get unique field values from WooCommerce products
     */
    private function get_field_values($field_name) {
        global $wpdb;

        if (empty($field_name)) {
            return [];
        }

        $values = [];

        // Get unique values from WooCommerce products
        $results = $wpdb->get_col($wpdb->prepare(
            "SELECT DISTINCT pm.meta_value
             FROM {$wpdb->postmeta} pm
             INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
             WHERE pm.meta_key = %s
             AND pm.meta_value != ''
             AND pm.meta_value IS NOT NULL
             AND p.post_type = 'product'
             AND p.post_status = 'publish'
             ORDER BY pm.meta_value ASC",
            $field_name
        ));

        if (!empty($results)) {
            foreach ($results as $value) {
                if (empty($value) || $value === '0') {
                    continue;
                }

                // Handle serialized arrays
                if (is_serialized($value)) {
                    $unserialized = maybe_unserialize($value);
                    if (is_array($unserialized)) {
                        foreach ($unserialized as $v) {
                            if (!empty($v) && !in_array($v, $values)) {
                                $values[] = $v;
                            }
                        }
                    }
                } else {
                    if (!in_array($value, $values)) {
                        $values[] = $value;
                    }
                }
            }
        }

        // Sort naturally
        sort($values, SORT_NATURAL);

        return $values;
    }
}
