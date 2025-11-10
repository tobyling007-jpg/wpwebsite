<?php
/**
 * Header template for Grovetech theme
 * Includes:
 * - Responsive main menu with dropdown
 * - Polylang Pro language switcher
 * - WhatsApp floating button
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<style>
/* Header布局 */
.header-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 30px;
    background: #fff;
    border-bottom: 1px solid #eee;
    position: relative;
    z-index: 1000;
}

/* LOGO */
.site-logo a {
    display: flex;
    align-items: center;
    text-decoration: none;
    font-size: 24px;
    font-weight: 700;
    color: #333;
}

.site-logo img {
    max-height: 60px;
    width: auto;
}

/* 主菜单 */
.primary-menu {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.primary-menu li {
    position: relative;
}

.primary-menu li a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    padding: 5px 0;
    transition: color 0.2s;
}

.primary-menu li a:hover {
    color: #0073e6;
}

/* 下拉菜单 */
.primary-menu li ul {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    list-style: none;
    background: #fff;
    padding: 10px 0;
    min-width: 180px;
    border: 1px solid #ddd;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    z-index: 999;
}

.primary-menu li:hover > ul {
    display: block;
}

.primary-menu li ul li a {
    padding: 8px 20px;
    display: block;
    color: #333;
}

.primary-menu li ul li a:hover {
    background: #f5f5f5;
}

/* Polylang语言切换器 */
.language-switcher {
    display: flex;
    align-items: center;
    gap: 10px;
}

.language-switcher a {
    display: flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    padding: 5px;
    border-radius: 4px;
    transition: background 0.2s, color 0.2s;
}

.language-switcher a:hover {
    background: #f0f0f0;
    color: #0073e6;
}

.language-switcher img {
    width: 16px;
    height: auto;
    vertical-align: middle;
}

/* 手机汉堡菜单 */
.menu-toggle {
    display: none;
    flex-direction: column;
    gap: 4px;
    cursor: pointer;
}

.menu-toggle span {
    width: 25px;
    height: 3px;
    background: #333;
    transition: 0.3s;
}

/* 移动端样式 */
@media screen and (max-width: 992px) {
    .primary-menu {
        position: absolute;
        top: 60px;
        right: 30px;
        flex-direction: column;
        background: #fff;
        width: 220px;
        display: none;
        gap: 0;
        border: 1px solid #ddd;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .primary-menu.show {
        display: flex;
    }

    .primary-menu li ul {
        position: static;
        box-shadow: none;
        border: none;
    }

    .primary-menu li ul li a {
        padding-left: 30px;
    }

    .menu-toggle {
        display: flex;
    }
}

/* WhatsApp浮动按钮 */
.whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25D366;
    color: #fff;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 24px;
    text-decoration: none;
    z-index: 9999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: transform 0.2s;
}

.whatsapp-float:hover {
    transform: scale(1.1);
}
</style>
</head>
<body <?php body_class(); ?>>

<header id="site-header" class="site-header">
    <div class="header-inner">

        <!-- LOGO -->
        <div class="site-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php 
                if ( function_exists('the_custom_logo') ) {
                    the_custom_logo();
                } else {
                    bloginfo('name');
                }
                ?>
            </a>
        </div>

        <!-- 手机汉堡菜单 -->
        <div class="menu-toggle" onclick="document.querySelector('.primary-menu').classList.toggle('show');">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <!-- 主菜单 -->
        <nav id="main-navigation" class="main-navigation">
            <?php
            if ( has_nav_menu('primary') ) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
            } else {
                echo '<p>Please assign a menu to the primary location.</p>';
            }
            ?>
        </nav>

        <!-- Polylang语言切换器 -->
        <div class="language-switcher">
            <?php
            if ( function_exists('pll_the_languages') ) {
                pll_the_languages(array(
                    'dropdown' => 0,
                    'show_flags' => 1,
                    'show_names' => 1,
                    'hide_if_no_translation' => 0
                ));
            }
            ?>
        </div>

    </div>
</header>

<main id="site-content">

<!-- WhatsApp浮动按钮 -->
<?php
$lang = function_exists('pll_current_language') ? pll_current_language() : 'en';
$messages = array(
    'en' => 'good day ! I am interested in your vending machine.May i get more information ?',
    'az' => 'Salam! Mən sizin satış maşınınızla maraqlanıram. Əlavə məlumat ala bilərəm?',
    'ru' => 'Добрый день! Меня интересует ваш торговый автомат. Могу ли я получить больше информации?'
);
$whatsapp_text = urlencode( isset($messages[$lang]) ? $messages[$lang] : $messages['en'] );
?>
<a href="https://wa.me/994509864591?text=<?php echo $whatsapp_text; ?>" class="whatsapp-float" target="_blank" rel="noopener">
    <span>📱</span>
</a>

<script>
// 移动端汉堡菜单控制
const menuToggle = document.querySelector('.menu-toggle');
const primaryMenu = document.querySelector('.primary-menu');
if(menuToggle){
    menuToggle.addEventListener('click', () => {
        primaryMenu.classList.toggle('show');
    });
}
</script>

<?php wp_footer(); ?>
</body>
</html>
