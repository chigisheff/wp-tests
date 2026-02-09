<!DOCTYPE html>
<html <?php language_attributes(); ?> <?php blankslate_schema_type(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="hfeed">
<header id="header" role="banner">
<?php if (!defined('THEME_IMG')) {
    die('Ошибка: константа THEME_IMG не определена!');
}
//var_dump(THEME_IMG);?>
<div id="branding">
    <div class="menuupdown">
        <div class="custom-auth">
            <button id="custom-login-btn" class="auth-btn login-btn">
            <img src="<?php echo THEME_IMG; ?>/log-in.svg" class="<?php echo is_user_logged_in() ? 'passive' : 'active'; ?>" alt="login">
            </button>
            <button id="custom-logout-btn" class="auth-btn logout-btn">
                    <img src="<?php echo THEME_IMG; ?>/log-out.svg" class="<?php echo is_user_logged_in() ? 'active' : 'passive'; ?>" alt="logout"/>
            </button>
        </div>
    </div>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
    const loginBtn  = document.getElementById('custom-login-btn');
    const logoutBtn = document.getElementById('custom-logout-btn');

    if (loginBtn) {
        loginBtn.addEventListener('click', function() {
            window.location.href = '<?php echo esc_js( wp_login_url( get_permalink() ) ); ?>';
        });
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            window.location.href = '<?php echo esc_js( wp_logout_url( home_url() ) ); ?>';
        });
    }
});
    </script>
<div id="site-title" itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
<?php
if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '<h1>'; }
echo '<a href="' . esc_url( home_url( '/' ) ) . '" title="' . esc_attr( get_bloginfo( 'name' ) ) . '" rel="home" itemprop="url"><span itemprop="name">' . esc_html( get_bloginfo( 'name' ) ) . '</span></a>';
if ( is_front_page() || is_home() || is_front_page() && is_home() ) { echo '</h1>'; }
?>
    
</div>
<div id="site-description"<?php if ( !is_single() ) { echo ' itemprop="description"'; } ?>><?php bloginfo( 'description' ); ?></div>
</div>
<nav id="menu" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'blankslate' ); ?>" itemscope itemtype="https://schema.org/SiteNavigationElement">
<?php if ( ! is_front_page() ) : ?>
    <a href="<?php echo home_url('/'); ?>"> На главную</a>
<?php endif; ?>
<?php wp_nav_menu( array( 'theme_location' => 'main-menu', 'link_before' => '<span itemprop="name">', 'link_after' => '</span>' ) ); ?>
<!--
    <div id="search" role="search" aria-label="<?php esc_attr_e( 'Search', 'blankslate' ); ?>"><?php get_search_form(); ?></div>
-->
</nav>
</header>
<div id="container">
<main id="content" role="main">