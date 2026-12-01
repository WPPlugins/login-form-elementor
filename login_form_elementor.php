<?php
/*
Plugin Name: Login Form for Elementor
Plugin URI: https://wptechmaster.com
Description: This plugin adds a Elemento widget to display a custom login form.
Version: 1.2.4
Author: Khawaja Awais - WpTechmaster
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
*/

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Enqueue the CSS file
function wptech_login_form_widget_styles()
{
    wp_register_style(
        'wptech-login-form-style',
        plugins_url('style.css', __FILE__),
        array(),
        filemtime(plugin_dir_path(__FILE__) . 'style.css')
    );
    wp_enqueue_style('wptech-login-form-style');
}
add_action('wp_enqueue_scripts', 'wptech_login_form_widget_styles');

// Check if Elementor plugin is active
if (defined('ELEMENTOR_VERSION')) {
    // Include the Elementor widget base file
    add_action('elementor/widgets/widgets_registered', 'wptech_register_elementor_login_form_widget');
    function wptech_register_elementor_login_form_widget()
    {
        // Define the Elementor widget class
        class Wptech_Custom_Login_Form_Widget extends \Elementor\Widget_Base
        {

            // Widget name
            public function get_name()
            {
                return 'custom-login-form-widget';
            }

            // Widget title
            public function get_title()
            {
                return __('Custom Login Form', 'login-form-elementor');
            }

            // Widget icon
            public function get_icon()
            {
                return 'eicon-lock-user';
            }

            // Widget categories
            public function get_categories()
            {
                return ['general']; // Change the category as needed
            }

            // Define the controls for the widget
            protected function _register_controls()
            {
                $this->start_controls_section(
                    'section_content',
                    [
                        'label' => __('Content', 'login-form-elementor'),
                        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                    ]
                );

                $this->add_control(
                    'title',
                    [
                        'label' => __('Title', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => __('Login', 'login-form-elementor'),
                    ]
                );

                $this->add_control(
                    'username_label',
                    [
                        'label' => __('Username Label', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => __('Username or Email', 'login-form-elementor'),

                    ]
                );

                $this->add_control(
                    'password_label',
                    [
                        'label' => __('Password Label', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => __('Password', 'login-form-elementor'),
                    ]
                );

                $this->add_control(
                    'username_placeholder',
                    [
                        'label' => __('Username Placeholder', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => __('Enter your username or email', 'login-form-elementor'),
                    ]
                );

                $this->add_control(
                    'password_placeholder',
                    [
                        'label' => __('Password Placeholder', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => __('Enter your password', 'login-form-elementor'),
                    ]
                );
                
                $this->add_control(
                    'hide_labels',
                    [
                        'label' => __('Hide Labels', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'label_on' => __('Yes', 'login-form-elementor'),
                        'label_off' => __('No', 'login-form-elementor'),
                        'default' => 'no',
                        'description' => __('Toggle to hide the labels for username and password fields.', 'login-form-elementor'),
                    ]
                );
                
                $this->add_control(
                    'button_text',
                    [
                        'label' => __('Button Text', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'placeholder' => __('Log In', 'login-form-elementor'),
                    ]
                );

                $this->add_control(
                    'remember_me',
                    [
                        'label' => __('Remember Me', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::SWITCHER,
                        'label_on' => __('Yes', 'login-form-elementor'),
                        'label_off' => __('No', 'login-form-elementor'),
                        'default' => 'yes',
                    ]
                );

                $this->end_controls_section();

                $this->start_controls_section(
                    'section_style',
                    [
                        'label' => __('Style', 'login-form-elementor'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    ]
                );

                $this->add_control(
                    'button_bg_color',
                    [
                        'label' => __('Button Background Color', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0073aa',
                    ]
                );

                $this->add_control(
                    'button_text_color',
                    [
                        'label' => __('Button Text Color', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#ffffff',
                    ]
                );

                $this->add_control(
                    'forgot_password_color',
                    [
                        'label' => __('Forgot Password Color', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#0073aa',
                    ]
                );

                $this->add_control(
                    'button_border_radius',
                    [
                        'label' => __('Button Border Radius', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => ['px'],
                        'range' => [
                            'px' => ['min' => 0, 'max' => 50, 'step' => 1],
                        ],
                        'default' => ['size' => 5],
                    ]
                );

                $this->add_control(
                    'input_border_radius',
                    [
                        'label' => __('Input Border Radius', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => ['px'],
                        'range' => [
                            'px' => ['min' => 0, 'max' => 50, 'step' => 1],
                        ],
                        'default' => ['size' => 5],
                    ]
                );

                $this->add_control(
                    'input_border_color',
                    [
                        'label' => __('Input Border Color', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::COLOR,
                        'default' => '#d1d5db',
                    ]
                );

                $this->add_control(
                    'input_border_width',
                    [
                        'label' => __('Input Border Width', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => ['px'],
                        'range' => [
                            'px' => ['min' => 0, 'max' => 20, 'step' => 1],
                        ],
                        'default' => ['size' => 1],
                    ]
                );

                $this->add_control(
                    'form_font_family',
                    [
                        'label' => __('General Form Font Family', 'login-form-elementor'),
                        'type' => \Elementor\Controls_Manager::FONT,
                        'default' => 'Arial',
                    ]
                );

                $this->end_controls_section();

                $this->start_controls_section(
                    'section_input_typography',
                    [
                        'label' => __('Input Fields Typography', 'login-form-elementor'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    ]
                );

                if (defined('\\Elementor\\Controls_Manager::TYPOGRAPHY')) {
                    $this->add_control(
                        'input_typography',
                        [
                            'label' => __('Input Typography', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::TYPOGRAPHY,
                            'default' => [
                                'font_family' => 'Arial',
                                'font_size' => ['size' => 16, 'unit' => 'px'],
                                'font_weight' => 400,
                            ],
                        ]
                    );
                } else {
                    $this->add_control(
                        'input_font_family',
                        [
                            'label' => __('Input Font Family', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::FONT,
                            'default' => 'Arial',
                        ]
                    );

                    $this->add_control(
                        'input_font_size',
                        [
                            'label' => __('Input Font Size', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => ['px'],
                            'range' => ['px' => ['min' => 8, 'max' => 60, 'step' => 1]],
                            'default' => ['size' => 16],
                        ]
                    );

                    $this->add_control(
                        'input_font_weight',
                        [
                            'label' => __('Input Font Weight', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                '100' => '100',
                                '200' => '200',
                                '300' => '300',
                                '400' => '400',
                                '500' => '500',
                                '600' => '600',
                                '700' => '700',
                                '800' => '800',
                                '900' => '900',
                            ],
                            'default' => '400',
                        ]
                    );
                }

                $this->end_controls_section();

                $this->start_controls_section(
                    'section_remember_typography',
                    [
                        'label' => __('Remember Me Typography', 'login-form-elementor'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    ]
                );

                if (defined('\\Elementor\\Controls_Manager::TYPOGRAPHY')) {
                    $this->add_control(
                        'remember_typography',
                        [
                            'label' => __('Remember Me Typography', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::TYPOGRAPHY,
                            'default' => [
                                'font_family' => 'Arial',
                                'font_size' => ['size' => 14, 'unit' => 'px'],
                                'font_weight' => 400,
                            ],
                        ]
                    );
                } else {
                    $this->add_control(
                        'remember_font_family',
                        [
                            'label' => __('Remember Font Family', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::FONT,
                            'default' => 'Arial',
                        ]
                    );

                    $this->add_control(
                        'remember_font_size',
                        [
                            'label' => __('Remember Font Size', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => ['px'],
                            'range' => ['px' => ['min' => 8, 'max' => 60, 'step' => 1]],
                            'default' => ['size' => 14],
                        ]
                    );

                    $this->add_control(
                        'remember_font_weight',
                        [
                            'label' => __('Remember Font Weight', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                '100' => '100',
                                '200' => '200',
                                '300' => '300',
                                '400' => '400',
                                '500' => '500',
                                '600' => '600',
                                '700' => '700',
                                '800' => '800',
                                '900' => '900',
                            ],
                            'default' => '400',
                        ]
                    );
                }

                $this->end_controls_section();

                $this->start_controls_section(
                    'section_forgot_typography',
                    [
                        'label' => __('Forgot Password Typography', 'login-form-elementor'),
                        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                    ]
                );

                if (defined('\\Elementor\\Controls_Manager::TYPOGRAPHY')) {
                    $this->add_control(
                        'forgot_typography',
                        [
                            'label' => __('Forgot Password Typography', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::TYPOGRAPHY,
                            'default' => [
                                'font_family' => 'Arial',
                                'font_size' => ['size' => 14, 'unit' => 'px'],
                                'font_weight' => 400,
                            ],
                        ]
                    );
                } else {
                    $this->add_control(
                        'forgot_font_family',
                        [
                            'label' => __('Forgot Font Family', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::FONT,
                            'default' => 'Arial',
                        ]
                    );

                    $this->add_control(
                        'forgot_font_size',
                        [
                            'label' => __('Forgot Font Size', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::SLIDER,
                            'size_units' => ['px'],
                            'range' => ['px' => ['min' => 8, 'max' => 60, 'step' => 1]],
                            'default' => ['size' => 14],
                        ]
                    );

                    $this->add_control(
                        'forgot_font_weight',
                        [
                            'label' => __('Forgot Font Weight', 'login-form-elementor'),
                            'type' => \Elementor\Controls_Manager::SELECT,
                            'options' => [
                                '100' => '100',
                                '200' => '200',
                                '300' => '300',
                                '400' => '400',
                                '500' => '500',
                                '600' => '600',
                                '700' => '700',
                                '800' => '800',
                                '900' => '900',
                            ],
                            'default' => '400',
                        ]
                    );
                }

                $this->end_controls_section();
            }
            // Render the widget output
            protected function render()
            {
                $settings = $this->get_settings_for_display();
                $button_bg_color = !empty($settings['button_bg_color']) ? $settings['button_bg_color'] : '#0073aa';
                $button_text_color = !empty($settings['button_text_color']) ? $settings['button_text_color'] : '#ffffff';
                $forgot_password_color = !empty($settings['forgot_password_color']) ? $settings['forgot_password_color'] : '#0073aa';
                $button_border_radius = !empty($settings['button_border_radius']['size']) ? (int) $settings['button_border_radius']['size'] : 5;
                $input_border_radius = !empty($settings['input_border_radius']['size']) ? (int) $settings['input_border_radius']['size'] : 5;
                $input_border_color = !empty($settings['input_border_color']) ? $settings['input_border_color'] : '#d1d5db';
                $input_border_width = !empty($settings['input_border_width']['size']) ? (int) $settings['input_border_width']['size'] : 1;
                $form_font_family = !empty($settings['form_font_family']) ? $settings['form_font_family'] : 'Arial';

                $input_typography = !empty($settings['input_typography']) ? $settings['input_typography'] : [];
                if (!empty($input_typography['font_family'])) {
                    $input_font_family = $input_typography['font_family'];
                    $input_font_size = !empty($input_typography['font_size']['size']) ? (int) $input_typography['font_size']['size'] : 16;
                    $input_font_weight = !empty($input_typography['font_weight']) ? $input_typography['font_weight'] : 400;
                } else {
                    $input_font_family = !empty($settings['input_font_family']) ? $settings['input_font_family'] : $form_font_family;
                    $input_font_size = !empty($settings['input_font_size']['size']) ? (int) $settings['input_font_size']['size'] : 16;
                    $input_font_weight = !empty($settings['input_font_weight']) ? $settings['input_font_weight'] : 400;
                }

                $remember_typography = !empty($settings['remember_typography']) ? $settings['remember_typography'] : [];
                if (!empty($remember_typography['font_family'])) {
                    $remember_font_family = $remember_typography['font_family'];
                    $remember_font_size = !empty($remember_typography['font_size']['size']) ? (int) $remember_typography['font_size']['size'] : 14;
                    $remember_font_weight = !empty($remember_typography['font_weight']) ? $remember_typography['font_weight'] : 400;
                } else {
                    $remember_font_family = !empty($settings['remember_font_family']) ? $settings['remember_font_family'] : $form_font_family;
                    $remember_font_size = !empty($settings['remember_font_size']['size']) ? (int) $settings['remember_font_size']['size'] : 14;
                    $remember_font_weight = !empty($settings['remember_font_weight']) ? $settings['remember_font_weight'] : 400;
                }

                $forgot_typography = !empty($settings['forgot_typography']) ? $settings['forgot_typography'] : [];
                if (!empty($forgot_typography['font_family'])) {
                    $forgot_font_family = $forgot_typography['font_family'];
                    $forgot_font_size = !empty($forgot_typography['font_size']['size']) ? (int) $forgot_typography['font_size']['size'] : 14;
                    $forgot_font_weight = !empty($forgot_typography['font_weight']) ? $forgot_typography['font_weight'] : 400;
                } else {
                    $forgot_font_family = !empty($settings['forgot_font_family']) ? $settings['forgot_font_family'] : $form_font_family;
                    $forgot_font_size = !empty($settings['forgot_font_size']['size']) ? (int) $settings['forgot_font_size']['size'] : 14;
                    $forgot_font_weight = !empty($settings['forgot_font_weight']) ? $settings['forgot_font_weight'] : 400;
                }

                $shortcode_atts = array(
                    'remember_me' => $settings['remember_me'],
                    'username_label' => !empty($settings['username_label']) && $settings['hide_labels'] !== 'yes' ? $settings['username_label'] : '',
                    'password_label' => !empty($settings['password_label']) && $settings['hide_labels'] !== 'yes' ? $settings['password_label'] : '',
                    'username_placeholder' => !empty($settings['username_placeholder']) ? $settings['username_placeholder'] : __('Enter your username', 'login-form-elementor'),
                    'password_placeholder' => !empty($settings['password_placeholder']) ? $settings['password_placeholder'] : __('Enter your password', 'login-form-elementor'),
                    'button_text' => !empty($settings['button_text']) ? $settings['button_text'] : __('Login', 'login-form-elementor'),
                    'title' => !empty($settings['title']) ? $settings['title'] : '',
                    'button_bg_color' => $button_bg_color,
                    'button_text_color' => $button_text_color,
                    'forgot_password_color' => $forgot_password_color,
                    'button_border_radius' => $button_border_radius,
                    'input_border_radius' => $input_border_radius,
                    'input_border_color' => $input_border_color,
                    'input_border_width' => $input_border_width,
                    'form_font_family' => $form_font_family,
                    'input_font_family' => $input_font_family,
                    'input_font_size' => $input_font_size,
                    'input_font_weight' => $input_font_weight,
                    'remember_font_family' => $remember_font_family,
                    'remember_font_size' => $remember_font_size,
                    'remember_font_weight' => $remember_font_weight,
                    'forgot_font_family' => $forgot_font_family,
                    'forgot_font_size' => $forgot_font_size,
                    'forgot_font_weight' => $forgot_font_weight,
                );
              
                $shortcode_attributes = '';
                foreach ($shortcode_atts as $key => $value) {
                    $shortcode_attributes .= ' ' . $key . '="' . esc_attr($value) . '"';
                }

                echo do_shortcode('[wptech_custom_login_form' . $shortcode_attributes . ']');
            }
        }
        // Get the Elementor instance
        $elementor_instance = \Elementor\Plugin::instance();

        // Get the widgets manager from the Elementor instance
        $widgets_manager = $elementor_instance->widgets_manager;

        // Register the Custom Login Form Widget with the widgets manager
        $widgets_manager->register_widget_type(new Wptech_Custom_Login_Form_Widget());
    }
} else {
    // Display a notice indicating that Elementor is required but not available
    add_action('admin_notices', 'wptech_elementor_login_form_widget_elementor_notice');
    function wptech_elementor_login_form_widget_elementor_notice()
    {
        ?>
        <div class="error">
            <p><?php esc_html_e('The Elementor Login Form widget requires Elementor plugin to be active.', 'login-form-elementor'); ?>
            </p>
        </div>
        <?php
    }
}

function wptech_elementor_login_form_shortcode_function($atts)
{
    $atts = shortcode_atts(
        array(
            'redirect' => home_url(),
            'form_id' => 'loginform-' . wp_rand(1000, 9999),
            'username_label' => __('Username or Email Address', 'login-form-elementor'),
            'password_label' => __('Password', 'login-form-elementor'),
            'label_remember' => __('Remember Me', 'login-form-elementor'),
            'button_text' => __('Log In', 'login-form-elementor'),
            'remember_me' => 'yes',
            'username_placeholder' => __('Enter your username', 'login-form-elementor'),
            'password_placeholder' => __('Enter your password', 'login-form-elementor'),
            'title' => '',
            'button_bg_color' => '#0073aa', // Default background color
            'button_text_color' => '#ffffff', // Default text color
            'forgot_password_color' => '#0073aa',
            'button_border_radius' => 5,
            'input_border_radius' => 5,
            'input_border_color' => '#d1d5db',
            'input_border_width' => 1,
            'form_font_family' => 'Arial',
            'input_font_family' => 'Arial',
            'input_font_size' => 16,
            'input_font_weight' => 400,
            'remember_font_family' => 'Arial',
            'remember_font_size' => 14,
            'remember_font_weight' => 400,
            'forgot_font_family' => 'Arial',
            'forgot_font_size' => 14,
            'forgot_font_weight' => 400,
        ),
        $atts
    );

    if (is_user_logged_in()) {
        return '<div class="logged-in-message">' . esc_html__('You are already logged in.', 'login-form-elementor') . '</div>';
    }

    // Enqueue script
    wp_enqueue_script('wptech-login-ajax', plugins_url('login-ajax.js', __FILE__), array('jquery'), '1.0', true);
    wp_localize_script(
        'wptech-login-ajax',
        'wptech_login_ajax',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'redirect_url' => $atts['redirect'],
            'nonce' => wp_create_nonce('wptech_login_nonce'),
            'lost_password_nonce' => wp_create_nonce('wptech_lostpassword_nonce'),
        )
    );

    $form = '';
    if (!empty($atts['title'])) {
        $form .= '<h2>' . esc_html($atts['title']) . '</h2>';
    }
    $form .= '<div id="wptech-login-message"></div>';
    $form .= '<form id="' . esc_attr($atts['form_id']) . '" class="wptech-login-form" style="font-family:' . esc_attr($atts['form_font_family']) . ';">';
    $form .= '<p class="wptech-login-wrap">';
    if (!empty($atts['username_label'])) {
        $form .= '<label for="user_login">' . esc_html($atts['username_label']) . '</label>';
    }
    $form .= '<input type="text" name="log" id="user_login" class="input" value="" size="20" placeholder="' . esc_attr($atts['username_placeholder']) . '" style="border:' . esc_attr($atts['input_border_width']) . 'px solid ' . esc_attr($atts['input_border_color']) . '; border-radius:' . esc_attr($atts['input_border_radius']) . 'px; font-family:' . esc_attr($atts['input_font_family']) . '; font-size:' . esc_attr($atts['input_font_size']) . 'px; font-weight:' . esc_attr($atts['input_font_weight']) . ';" />';
    $form .= '</p>';
    $form .= '<p class="wptech-login-wrap">';
    if (!empty($atts['password_label'])) {
        $form .= '<label for="user_pass">' . esc_html($atts['password_label']) . '</label>';
    }
    $form .= '<input type="password" name="pwd" id="user_pass" class="input" value="" size="20" placeholder="' . esc_attr($atts['password_placeholder']) . '" style="border:' . esc_attr($atts['input_border_width']) . 'px solid ' . esc_attr($atts['input_border_color']) . '; border-radius:' . esc_attr($atts['input_border_radius']) . 'px; font-family:' . esc_attr($atts['input_font_family']) . '; font-size:' . esc_attr($atts['input_font_size']) . 'px; font-weight:' . esc_attr($atts['input_font_weight']) . ';" />';
    $form .= '</p>';
    if ($atts['remember_me'] === 'yes') {
        $form .= '<p class="login-remember">';
        $form .= '<label class="wptech-login-wrap" style="font-family:' . esc_attr($atts['remember_font_family']) . '; font-size:' . esc_attr($atts['remember_font_size']) . 'px; font-weight:' . esc_attr($atts['remember_font_weight']) . ';"><input name="rememberme" type="checkbox" id="rememberme" value="forever" /> ' . esc_html($atts['label_remember']) . '</label>';
        $form .= '</p>';
    }
    $form .= '<p class="login-submit">';
    $form .= '<input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" value="' . esc_attr($atts['button_text']) . '" style="background-color:' . esc_attr($atts['button_bg_color']) . '; color:' . esc_attr($atts['button_text_color']) . '; border-radius:' . esc_attr($atts['button_border_radius']) . 'px;" />';
    $form .= '</p>';
    $form .= '<p class="wptech-login-links">';
    $form .= '<a href="#" class="wptech-forgot-password-link" style="color:' . esc_attr($atts['forgot_password_color']) . '; font-family:' . esc_attr($atts['forgot_font_family']) . '; font-size:' . esc_attr($atts['forgot_font_size']) . 'px; font-weight:' . esc_attr($atts['forgot_font_weight']) . ';">' . esc_html__('Forgot password?', 'login-form-elementor') . '</a>';
    $form .= '</p>';
    $form .= '</form>';

    $form .= '<form id="wptech-lostpassword-form" class="wptech-lostpassword-form" style="display:none; font-family:' . esc_attr($atts['form_font_family']) . ';">';
    $form .= '<p class="wptech-login-wrap">';
    $form .= '<label for="wptech_user_login_lost">' . esc_html__('Username or Email', 'login-form-elementor') . '</label>';
    $form .= '<input type="text" name="user_login" id="wptech_user_login_lost" class="input" value="" size="20" placeholder="' . esc_attr(__('Enter your username or email', 'login-form-elementor')) . '" style="border:' . esc_attr($atts['input_border_width']) . 'px solid ' . esc_attr($atts['input_border_color']) . '; border-radius:' . esc_attr($atts['input_border_radius']) . 'px; font-family:' . esc_attr($atts['input_font_family']) . '; font-size:' . esc_attr($atts['input_font_size']) . 'px; font-weight:' . esc_attr($atts['input_font_weight']) . ';" />';
    $form .= '</p>';
    $form .= '<p class="login-submit">';
    $form .= '<input type="submit" name="wp-submit-lost" id="wp-submit-lost" class="button button-primary" value="' . esc_attr(__('Reset Password', 'login-form-elementor')) . '" style="background-color:' . esc_attr($atts['button_bg_color']) . '; color:' . esc_attr($atts['button_text_color']) . '; border-radius:' . esc_attr($atts['button_border_radius']) . 'px;" />';
    $form .= '</p>';
    $form .= '<p class="wptech-login-links">';
    $form .= '<a href="#" class="wptech-login-form-link" style="color:' . esc_attr($atts['forgot_password_color']) . '; font-family:' . esc_attr($atts['forgot_font_family']) . '; font-size:' . esc_attr($atts['forgot_font_size']) . 'px; font-weight:' . esc_attr($atts['forgot_font_weight']) . ';">' . esc_html__('Back to login', 'login-form-elementor') . '</a>';
    $form .= '</p>';
    $form .= '</form>';

    return $form;
}
add_shortcode('wptech_custom_login_form', 'wptech_elementor_login_form_shortcode_function');

function wptech_ajax_login()
{
    check_ajax_referer('wptech_login_nonce', 'security');

    $info = array();
    $info['user_login'] = sanitize_text_field($_POST['username']);
    $info['user_password'] = $_POST['password'];
    $info['remember'] = isset($_POST['remember']) ? sanitize_text_field($_POST['remember']) : '';

    $user_signon = wp_signon($info, false);

    if (is_wp_error($user_signon)) {
        $error_codes = $user_signon->get_error_codes();

        if (in_array('invalid_username', $error_codes)) {
            $message = __('Invalid username. Please try again.', 'login-form-elementor');
        } elseif (in_array('incorrect_password', $error_codes)) {
            $message = __('Incorrect password. Please try again.', 'login-form-elementor');
        } else {
            $message = __('Login failed. Please check your credentials.', 'login-form-elementor');
        }

        echo wp_json_encode(array(
            'loggedin' => false,
            'message' => $message,
        ));
    } else {
        echo wp_json_encode(array(
            'loggedin' => true,
            'message' => __('Login successful, redirecting...', 'login-form-elementor'),
        ));
    }

    wp_die();
}
add_action('wp_ajax_nopriv_wptech_ajax_login', 'wptech_ajax_login');
add_action('wp_ajax_wptech_ajax_login', 'wptech_ajax_login');

function wptech_ajax_lostpassword()
{
    check_ajax_referer('wptech_lostpassword_nonce', 'security');

    $user_login = isset($_POST['user_login']) ? sanitize_text_field(wp_unslash($_POST['user_login'])) : '';

    if (empty($user_login)) {
        wp_send_json_error(array(
            'message' => __('Please enter a username or email address.', 'login-form-elementor'),
        ));
    }

    $user_data = get_user_by('login', $user_login);

    if (!$user_data && is_email($user_login)) {
        $user_data = get_user_by('email', $user_login);
    }

    if (!$user_data) {
        wp_send_json_error(array(
            'message' => __('No account was found with that username or email address.', 'login-form-elementor'),
        ));
    }

    $result = retrieve_password($user_data->user_login);

    if (is_wp_error($result)) {
        wp_send_json_error(array(
            'message' => $result->get_error_message(),
        ));
    }

    wp_send_json_success(array(
        'message' => __('Password reset email has been sent. Please check your inbox.', 'login-form-elementor'),
    ));
}
add_action('wp_ajax_nopriv_wptech_ajax_lostpassword', 'wptech_ajax_lostpassword');
add_action('wp_ajax_wptech_ajax_lostpassword', 'wptech_ajax_lostpassword');