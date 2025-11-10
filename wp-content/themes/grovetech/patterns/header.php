<?php
/**
 * Title: Header
 * Slug: grovetech/header
 * Categories: header, grovetech
 * Keywords: header
 * Block Types: core/template-part/header
 */
?>


<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"20px","bottom":"20px","left":"var:preset|spacing|20","right":"var:preset|spacing|20"}}},"backgroundColor":"white-text-color","layout":{"type":"constrained","justifyContent":"center"}} -->
<div class="wp-block-group alignwide has-white-text-color-background-color has-background" id="sticky-header" style="padding-top:20px;padding-right:var(--wp--preset--spacing--20);padding-bottom:20px;padding-left:var(--wp--preset--spacing--20)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0,"style":{"spacing":{"margin":{"right":"var:preset|spacing|20"}},"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"32px"},"elements":{"link":{"color":{"text":"var:preset|color|primary"}}}},"textColor":"primary","fontFamily":"body"} /-->

<!-- wp:navigation {"style":{"spacing":{"blockGap":"35px"}}} /--></div>
<!-- /wp:group -->



<!-- ====== 浮动工具区 ====== -->
<div id="floating-tools"></div>

<script>
(function() {
    // ------------------- 语言切换器 -------------------
    const currentPath = window.location.pathname;
    let switchHtml = '';
    if (currentPath.startsWith("/az/")) {
        const englishPath = currentPath.replace("/az", "");
        switchHtml = '<a href="'+englishPath+'" id="lang-switch">English</a>';
    } else {
        const azPath = "/az" + currentPath;
        switchHtml = '<a href="'+azPath+'" id="lang-switch">Azərbaycan</a>';
    }

    // ------------------- WhatsApp 按钮 -------------------
    const phoneNumber = "994509864591"; // 填写你的号码，不加 +
    const message = encodeURIComponent("Yaxşı gün! Mən sizdən məlumat almaq istəyirəm."); // 默认聊天内容
    const whatsappHtml = `<a href="https://wa.me/${phoneNumber}?text=${message}" target="_blank" id="whatsapp-btn">💬 WhatsApp</a>`;

    // ------------------- 插入页面 -------------------
    document.getElementById("floating-tools").innerHTML =
        '<div id="lang-switch-wrapper">'+switchHtml+'</div>' +
        '<div id="whatsapp-btn-wrapper">'+whatsappHtml+'</div>';
})();
</script>

<style>
/* --------- 浮动语言切换器（右上角） --------- */
#lang-switch-wrapper {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
}

#lang-switch {
    background: #0073e6;
    color: white;
    font-weight: bold;
    padding: 8px 14px;
    border-radius: 4px;
    text-decoration: none;
    transition: background 0.2s;
}

#lang-switch:hover {
    background: #005bb5;
}

/* --------- 浮动 WhatsApp 按钮（右下角） --------- */
#whatsapp-btn-wrapper {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
}

#whatsapp-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #25d366;
    color: white;
    font-weight: bold;
    font-size: 16px;
    padding: 12px 18px;
    border-radius: 50px;
    text-decoration: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    transition: transform 0.2s, background-color 0.2s;
}

#whatsapp-btn:hover {
    transform: scale(1.1);
    background-color: #1ebe57;
}
</style>





</div>
<!-- /wp:group -->