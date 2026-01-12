<?php
$logo = get_field('logo', 'option');
?>
<header class="header bg-white">
  <div class="header__top-nav hidden lg:block bg-gray-200">
    <div class="container">
      <nav>
        <ul class="flex">
          <li class="list-none ml-0">
            <a href="#" class="py-2 px-12 border-r border-cameo-100 flex items-center gap-2 bg-primary-200 h-full">
              <img src="<?= get_stylesheet_directory_uri(); ?>/inc/images/red-oak-logo.png" class="h-6 w-auto" alt="Red Oak Logo">
              <span class="text-xs font-medium">Men’s Rehab Treatment</span>
            </a>
          </li>
          <li class="list-none ml-0">
            <a href="#" class="py-2 px-12 flex items-center gap-2 border-r border-cameo-100 hover:bg-primary-200 h-full">
              <img src="<?= get_stylesheet_directory_uri(); ?>/inc/images/willows-logo.png" class="h-5 w-auto" alt="The Willows">
              <span class="text-xs font-medium">Women’s Rehab Treatment</span>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
  <div class="header__top py-4">
    <div class="container flex justify-between items-center">
      <a href="<?= site_url() ?>">
        <?php if ($logo) : ?>
          <img src="<?= esc_url($logo['url']); ?>" alt="<?= esc_attr($logo['alt']); ?>" class="h-10 w-auto" />
        <?php else : ?>
          <span class="text-xl"><?php bloginfo('name'); ?></span>
        <?php endif; ?>
      </a>
      <div class="header__right flex items-center gap-6 lg:gap-8 justify-end flex-1">
        <div class="header__search hidden lg:block">
          <form method="get" action="<?php echo esc_url(home_url('/')); ?>" class="w-3xs xl:w-xs">
            <input type="text" name="s" placeholder="Search" class="border-2 border-cameo-100 rounded-4xl w-full py-2 px-4 h-10 pl-12" />
          </form>
        </div>
        <div class="header__search md:relative lg:hidden">
          <button type="button" id="header-search-trigger" class="flex items-center justify-center w-10 h-10 cursor-pointer border-2 border-cameo-100 w-16 rounded-full">
            <img src="<?= get_stylesheet_directory_uri(); ?>/inc/svg/search.svg" alt="Search" class="h-4 w-4" />
          </button>
          <div id="header-search-form-wrapper" class="absolute right-0 top-0 bg-white z-50 w-full h-full items-center flex px-4 gap-6 justify-end md:px-0">
            <form method="get" action="<?php echo esc_url(home_url('/')); ?>" class="w-16">
              <input type="text" name="s" placeholder="Search" class="bg-white border-2 border-cameo-100 rounded-4xl w-full pl-10 py-2 px-4 h-10 outline-none" />
            </form>

            <a id="header-search-close" class="close-search">
              <span></span>
              <span></span>
              <span></span>
            </a>
          </div>
        </div>
        <div class="header__separator border-l border-cameo-100 h-8 hidden lg:block"></div>
        <div class="header__actions items-center gap-4 hidden md:flex">
          <a href="/addiction-treatment-admissions/drug-rehab-insurance-policies/" class="btn btn--secondary btn--small h-10 py-0 items-center hidden lg:flex">Verify Insurance</a>
          <a href="tel:+18283829699" class="btn btn--primary btn--small h-10 py-0 items-center flex">Call 828.382.9699</a>
        </div>
        <div class="header__separator border-l border-cameo-100 h-8 hidden md:block lg:hidden"></div>
        <div class="header__open-nav flex items-center lg:hidden h-9">
          <a id="mobile-nav-toggle" class="hamburger-menu">
            <span></span>
            <span></span>
            <span></span>
          </a>
        </div>
      </div>



    </div>
  </div>

  <div class="header__bottom hidden lg:block">
    <div class="container">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'main-menu',
        'menu_class'     => 'header-nav',
        'container'      => false,
        'walker' => class_exists('Mega_Menu_Walker') ? new Mega_Menu_Walker() : null,
      ));
      ?>
    </div>

  </div>


  <div class="mobile-nav">
    <!-- <div class="mobile-nav__search">
      <form method="get" action="<?php echo esc_url(home_url('/')); ?>" name="s">
        <input type="text" placeholder="Search..." />
      </form>
    </div> -->
    <div class="mobile-nav__menu">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'main-menu',
        'menu_class'     => 'mobile-header-nav flex flex-col gap-4',
        'container'      => false,
        'walker' => class_exists('Mobile_Menu_Walker') ? new Mobile_Menu_Walker() : null,
      ));
      ?>
    </div>

  </div>

</header>

<script type="text/javascript">
  const megaMenuPosition = () => {
    const megaMenuContainer = document.querySelectorAll('.header-nav > li.menu-item-has-children.active .mega-menu-container:not(.mega-menu-container--tabs)');
    megaMenuContainer.forEach(container => {
      const xPosition = container.parentElement.getBoundingClientRect().left;
      const menuOffset = xPosition + window.scrollX;
      const menuWidth = container.offsetWidth;
      console.log('Menu Offset:', menuOffset);
      console.log('Menu Width:', menuWidth);
      const viewportWidth = window.innerWidth;
      if (menuOffset + menuWidth > viewportWidth) {
        container.style.marginLeft = '-' + (menuOffset + menuWidth - viewportWidth + 20) + 'px';
      } else {
        container.style.marginLeft = '0px';
      }
    });
  }


  document.addEventListener('DOMContentLoaded', function() {
    const mainNavLinks = document.querySelectorAll('.header-nav > li.menu-item-has-children');
    mainNavLinks.forEach(link => {
      link.querySelector('a').addEventListener('click', function(e) {
        e.preventDefault();
        mainNavLinks.forEach(otherLink => {
          if (otherLink !== link) {
            otherLink.classList.remove('active');
          }
        });
        link.classList.toggle('active');
        megaMenuPosition();
      });
    });

    // Handle click outside
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.header-nav')) {
        mainNavLinks.forEach(link => {
          link.classList.remove('active');
        });
      }
    });

    const megaMenutabs = document.querySelectorAll('.mega-menu-container__tabs-nav li');
    megaMenutabs.forEach(tab => {
      const thisIndex = Array.from(megaMenutabs).indexOf(tab);
      if (thisIndex === 0) {
        tab.classList.add('active');
      }
      tab.addEventListener('mouseenter', function() {
        const thisDataContent = this.getAttribute('data-content');
        const allTabContents = document.querySelectorAll('.mega-menu-container__tabs-content-item');
        allTabContents.forEach(content => {
          if (content.id === thisDataContent) {
            content.classList.add('active');
          } else {
            content.classList.remove('active');
          }
        });
        megaMenutabs.forEach(otherTab => {
          if (otherTab !== tab) {
            otherTab.classList.remove('active');
          }
        });
        this.classList.toggle('active');

      });
    });

    const mobileNavTogle = document.getElementById("mobile-nav-toggle");
    const body = document.body;

    if (mobileNavTogle) {
      mobileNavTogle.addEventListener("click", function() {
        if (body.classList.contains("mobile-nav-open")) {
          body.classList.remove("mobile-nav-open");

          setTimeout(() => {
            body.classList.remove("animated-nav");
            document.querySelectorAll('.mobile-menu-normal__list > li').forEach(accordion => {
              accordion.classList.remove('expanded');
            });
          }, 600);
        } else {
          body.classList.add("animated-nav");
          body.classList.add("mobile-nav-open");
        }
      });
    }

    const mobileNavAccordion = document.querySelectorAll('.mobile-menu-normal__list > li.menu-item-has-children > a');
    mobileNavAccordion.forEach(accordion => {
      accordion.addEventListener('click', function(e) {
        e.preventDefault();
        const parentItem = accordion.parentElement;
        parentItem.classList.toggle('expanded');
        if (parentItem.classList.contains('expanded')) {
          const mainView = document.querySelector('.mobile-menu-main-view');
          if (mainView) {
            mainView.scrollTo({
              top: parentItem.offsetTop,
              behavior: 'smooth'
            });
          }
        }

      });
    });

    const featuredItems = document.querySelectorAll('.mobile-featured-item');
    if (featuredItems) {
      featuredItems.forEach(item => {
        item.addEventListener('click', function(e) {
          e.preventDefault();
          const target = item.getAttribute('data-target');
          document.querySelectorAll('.mobile-menu-featured-children').forEach(view => {
            view.style.display = 'none';
          });
          document.getElementById(target).style.display = 'flex';
          document.querySelector('.mobile-menu-secondary-view').classList.add('open');
        });
      });
    }

    const backToMainMenuBtn = document.querySelector('.mobile-menu-secondary-view__back');
    if (backToMainMenuBtn) {
      backToMainMenuBtn.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.mobile-menu-featured-children').forEach(view => {
          view.style.display = 'none';
        });
        document.querySelector('.mobile-menu-secondary-view').classList.remove('open');
      });
    }

    document.getElementById("header-search-trigger").addEventListener("click", function() {
      body.classList.add("header-search-open");
      setTimeout(() => {
        body.classList.add("header-search-expanded");
        document.querySelector('#header-search-form-wrapper input').focus();
      }, 0);
    });

    document.getElementById("header-search-close").addEventListener("click", function() {
      body.classList.remove("header-search-expanded");
      setTimeout(() => {
        body.classList.remove("header-search-open");
      }, 400);
    });


  });

  window.addEventListener('resize', function() {
    megaMenuPosition();
  });
</script>