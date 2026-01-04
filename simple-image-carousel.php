<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Simple_Image_Carousel_Widget extends Widget_Base {

    public function get_name() {
        return 'simple_image_carousel';
    }

    public function get_title() {
        return __( 'Simple Image Carousel', 'widget-bundle' );
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    public function get_categories() {
        return [ 'basic', 'simple-widgets' ];
    }

    public function get_keywords() {
        return [ 'image', 'carousel', 'slider', 'gallery', 'slideshow' ];
    }

    public function get_script_depends() {
        return [ 'simple-carousel-js' ];
    }

    protected function register_controls() {
        // ... (controls remain exactly the same as previous version)
        $this->start_controls_section(
            'section_images',
            [
                'label' => __( 'Images', 'widget-bundle' ),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => __( 'Choose Image', 'widget-bundle' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'caption',
            [
                'label' => __( 'Caption', 'widget-bundle' ),
                'type' => Controls_Manager::TEXT,
                'placeholder' => __( 'Optional caption', 'widget-bundle' ),
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => __( 'Slides', 'widget-bundle' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
                    [ 'image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
                    [ 'image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
                ],
                'title_field' => '{{{ caption || "Slide" }}}',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __( 'Autoplay Interval (seconds)', 'widget-bundle' ),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
                'default' => 5,
                'description' => __( 'Set to 0 to disable autoplay', 'widget-bundle' ),
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides = $settings['slides'];
        $autoplay_seconds = intval( $settings['autoplay'] );
        $autoplay_ms = $autoplay_seconds > 0 ? $autoplay_seconds * 1000 : 0;

        if ( empty( $slides ) ) {
            return;
        }

        // Unique ID for multiple instances
        $carousel_id = 'carousel-' . $this->get_id();
        ?>

        <div 
            class="simple-carousel-wrapper" 
            id="<?php echo esc_attr( $carousel_id ); ?>"
            data-autoplay="<?php echo esc_attr( $autoplay_ms ); ?>"
        >
            <div class="carousel-container">
                <div class="carousel-slide">
                    <?php foreach ( $slides as $slide ) :
                        $img_url = esc_url( $slide['image']['url'] );
                        $caption = esc_html( $slide['caption'] );
                        ?>
                        <div class="carousel-item">
                            <img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr( $caption ); ?>">
                            <?php if ( $caption ) : ?>
                                <figcaption class="carousel-caption"><?php echo $caption; ?></figcaption>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button class="carousel-prev" aria-label="Previous slide">❮</button>
                <button class="carousel-next" aria-label="Next slide">❯</button>

                <div class="carousel-dots"></div>
            </div>
        </div>

        <?php
    }
}