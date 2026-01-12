<header id="header" class="site-header">
  <div class="header-container container">

    <div class="logo">
      <a class="navbar-brand white-logo" href="<?php echo esc_url(home_url('/')); ?>">
        <?php
        $header_logo = get_field('header_logo', 'option');
        if ( ! empty( $header_logo ) ): ?>
          <img src="<?php echo esc_url( $header_logo['url'] ); ?>"
               class="logo-navbar"
               alt="<?php bloginfo('name'); ?>"
               height="70" width="200">
        <?php else: ?>
          <h1><?php bloginfo('name'); ?></h1>
        <?php endif; ?>
      </a>
    </div>

    <button class="mobile-menu-toggle" aria-label="Toggle menu">
      <svg width="34" height="25" viewBox="0 0 34 25" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1.8125 13.9451H32.1875C32.6445 13.9451 33.04 13.7781 33.374 13.4441C33.708 13.1101 33.875 12.7146 33.875 12.2576C33.875 11.8005 33.708 11.405 33.374 11.071C33.04 10.7371 32.6445 10.5701 32.1875 10.5701H1.8125C1.35547 10.5701 0.959961 10.7371 0.625977 11.071C0.291992 11.405 0.125 11.8005 0.125 12.2576C0.125 12.7146 0.291992 13.1101 0.625977 13.4441C0.959961 13.7781 1.35547 13.9451 1.8125 13.9451Z M1.8125 3.82007H32.1875C32.6445 3.82007 33.04 3.65308 33.374 3.31909C33.708 2.98511 33.875 2.5896 33.875 2.13257C33.875 1.67554 33.708 1.28003 33.374 0.946045C33.04 0.612061 32.6445 0.445068 32.1875 0.445068H1.8125C1.35547 0.445068 0.959961 0.612061 0.625977 0.946045C0.291992 1.28003 0.125 1.67554 0.125 2.13257C0.125 2.5896 0.291992 2.98511 0.625977 3.31909C0.959961 3.65308 1.35547 3.82007 1.8125 3.82007Z M1.8125 24.0701H32.1875C32.6445 24.0701 33.04 23.9031 33.374 23.5691C33.708 23.2351 33.875 22.8396 33.875 22.3826C33.875 21.9255 33.708 21.53 33.374 21.196C33.04 20.8621 32.6445 20.6951 32.1875 20.6951H1.8125C1.35547 20.6951 0.959961 20.8621 0.625977 21.196C0.291992 21.53 0.125 21.9255 0.125 22.3826C0.125 22.8396 0.291992 23.2351 0.625977 23.5691C0.959961 23.9031 1.35547 24.0701 1.8125 24.0701Z" fill="black"/>
      </svg>
    </button>

    <nav id="main-navigation" class="main-navigation" aria-label="Main Menu">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'main-menu',
        'container'      => false,
        'menu_class'     => 'nav-menu',
      ));
      ?>
    </nav>

    <div class="header-cta">
      <?php
      $header_phone = get_field('header_phone', 'option');
      if ( ! empty( $header_phone ) ): ?>
        <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $header_phone); ?>" class="phone-number">
          <span class="need-help">Need help?</span>
          <span class="need-help-alternative">Need Immediate Help?</span>
          <span class="phone-text"><span>Call Us: </span><?php echo esc_html( $header_phone ); ?></span>
        </a>
      <?php endif; ?>
    </div>

  </div>
</header>

<style>
.site-header {
  --header-bg: ghostwhite;
  --menu-links-color: black;
  --menu-links-hover-color: blue;

  background-color: var(--header-bg);
  color: var(--menu-links-color);
  width: 100%;
  position: relative;
  margin-top: 0;
}

.site-header .header-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
  margin: 0 auto;
  padding-top: 20px;
  padding-bottom: 20px;
}

.site-header .logo {
  flex-shrink: 0;
}
.site-header .logo a { display: block; line-height: 1; }
.site-header .logo img { max-width: 200px; height: auto; }

.site-header .mobile-menu-toggle {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
}

.site-header .main-navigation {
  flex: 1;
  display: flex;
  justify-content: end;
}
.site-header .main-navigation ul {
  display: flex;
  list-style: none;
  margin: 0;
  padding: 0;
  gap: 1.5rem;
}
.site-header .main-navigation li a {
  color: var(--menu-links-color);
  text-decoration: none;
  padding: 0.5rem;
  font-weight: 500;
  transition: color 0.3s ease;
}
.site-header .main-navigation li a:hover {
  color: var(--menu-links-hover-color);
}

.site-header .header-cta {
  flex-shrink: 0;
  display: flex;
  align-items: center;
  margin-left: 1rem;
}
.site-header .header-cta a {
  color: white;
  background-color: #ffcc00;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  font-weight: bold;
  text-decoration: none;
}
.site-header .header-cta .phone-text,
.site-header .header-cta .need-help-alternative {
  display: none;
}

@media (max-width: 864px) {
  .site-header .header-container {
    flex-direction: row;
    justify-content: space-between;
    align-items: stretch;
  }

  .site-header .mobile-menu-toggle {
    display: block;
  }

  .site-header .main-navigation {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background-color: var(--header-bg);
    z-index: 999;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    display: none;
    flex-direction: column;
     transition: transform 0.3s ease;
  }

  .site-header .main-navigation.open {
    display: flex;
  }

  .site-header .main-navigation ul {
    flex-direction: column;
    gap: 0;
  }

  .site-header .main-navigation li a {
    display: block;
    width: 100%;
    border-top: 1px solid #333;
    padding: 1rem;
  }

  .site-header .header-cta {
    display: none;
  }
}
</style>

<script>
  document.querySelector('.mobile-menu-toggle')
    .addEventListener('click', () => {
      document.querySelector('.main-navigation').classList.toggle('open');
    });
</script>
