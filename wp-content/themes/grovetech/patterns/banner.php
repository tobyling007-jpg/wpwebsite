<?php
/**
 * Title: Banner
 * Slug: grovetech/banner
 * Categories: grovetech
 * Keywords: banner
 * Block Types: core/post-content
 * Post Types: page, wp_template
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() );?>/assets/images/banner.jpg","id":6,"dimRatio":80,"isUserOverlayColor":true,"minHeight":680,"customGradient":"linear-gradient(135deg,rgb(4,15,40) 0%,rgb(0,33,83) 100%)","metadata":{"name":"Banner"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-cover" style="margin-top:0;margin-bottom:0;min-height:680px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-80 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(135deg,rgb(4,15,40) 0%,rgb(0,33,83) 100%)"></span><img class="wp-block-cover__image-background wp-image-6" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() );?>/assets/images/banner.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":4,"style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"21px","textTransform":"uppercase"}}} -->
<h4 class="wp-block-heading has-text-align-center" style="font-size:21px;font-style:normal;font-weight:600;text-transform:uppercase"><?php echo esc_html__( 'Welcome to digital startup agency', 'grovetech' ); ?></h4>
<!-- /wp:heading -->

<!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"64px","textTransform":"capitalize","letterSpacing":"1.5px"}}} -->
<h1 class="wp-block-heading has-text-align-center" style="font-size:64px;font-style:normal;font-weight:700;letter-spacing:1.5px;text-transform:capitalize"><?php echo esc_html__( 'Best Digital Technology Agency', 'grovetech' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons" style="padding-top:var(--wp--preset--spacing--30)"><!-- wp:button {"textAlign":"center","backgroundColor":"white","textColor":"primary","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background has-link-color has-text-align-center wp-element-button"><?php echo esc_html__( 'Read More', 'grovetech' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->