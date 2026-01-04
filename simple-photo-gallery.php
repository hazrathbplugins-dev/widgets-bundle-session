<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit;

class Simple_Photo_Gallery_Widget extends Widget_Base {

    public function get_name() { return 'simple_photo_gallery'; }
    public function get_title() { return __( 'Simple Photo Gallery', 'widget-bundle' ); }
    public function get_icon() { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'basic' ]; }
    public function get_keywords() { return [ 'photo', 'gallery', 'grid', 'lightbox', 'masonry' ]; }

    public function get_style_depends() { return [ 'simple-gallery-css' ]; }
    public function get_script_depends() { return [ 'simple-gallery-js' ]; }

    protected function register_controls() {
        $this->start_controls_section(
            'section_images',
            [ 'label' => __( 'Images', 'widget-bundle' ) ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => __( 'Image', 'widget-bundle' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [ 'url' => Utils::get_placeholder_image_src() ],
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
            'gallery_images',
            [
                'label' => __( 'Add Images', 'widget-bundle' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
                    [ 'image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
                    [ 'image' => [ 'url' => Utils::get_placeholder_image_src() ] ],
                ],
                'title_field' => '{{{ caption || "Image" }}}',
            ]
        );

        $this->add_control(
            'columns',
            [
                'label' => __( 'Columns', 'widget-bundle' ),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '2' => '2 Columns',
                    '3' => '3 Columns',
                    '4' => '4 Columns',
                    '5' => '5 Columns',
                    '6' => '6 Columns',
                ],
            ]
        );

        $this->add_control(
            'gap',
            [
                'label' => __( 'Gap', 'widget-bundle' ),
                'type' => Controls_Manager::SLIDER,
                'default' => [ 'size' => 15 ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $images = $settings['gallery_images'];
        $columns = $settings['columns'];
        $gap = $settings['gap']['size'];

        if ( empty( $images ) ) return;

        $gallery_id = 'gallery-' . $this->get_id();
        ?>

        <div 
            class="simple-gallery-wrapper" 
            id="<?php echo esc_attr( $gallery_id ); ?>"
            data-columns="<?php echo esc_attr( $columns ); ?>"
            data-gap="<?php echo esc_attr( $gap ); ?>"
        >
            <div class="simple-gallery-grid">
                <?php foreach ( $images as $item ) :
                    $img_url = esc_url( $item['image']['url'] );
                    $caption = esc_html( $item['caption'] );
                    ?>
                    <div class="gallery-item">
                        <img src="<?php echo $img_url; ?>" alt="<?php echo $caption; ?>">
                        <?php if ( $caption ) : ?>
                            <div class="gallery-caption"><?php echo $caption; ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php
    }
}
