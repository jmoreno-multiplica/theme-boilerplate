document.addEventListener("DOMContentLoaded", function () {
  const swiperContainers = document.querySelectorAll(".cards-carousel__swiper");
  swiperContainers.forEach(function (container) {
    const swiper = new Swiper(container, {
      slidesPerView: "auto",
      spaceBetween: 12,
      speed: 500,
      navigation: {
        nextEl: container.querySelector(".cards-carousel__next"),
        prevEl: container.querySelector(".cards-carousel__prev"),
      },
      pagination: {
        el: container.querySelector(".cards-carousel__pagination"),
      },
      breakpoints: {
        640: {
          spaceBetween: 30,
        },
      },
    });
  });

  const logoCarousels = document.querySelectorAll(".logos-carousel__content");
  logoCarousels.forEach(function (container) {
    const swiper = new Swiper(container.querySelector(".swiper"), {
      slidesPerView: 2,
      spaceBetween: 30,
      speed: 500,
      loop: true,
      pagination: {
        el: container.querySelector(".logos-carousel__swiper-pagination"),
      },
      navigation: {
        nextEl: container.querySelector(".logos-carousel__next"),
        prevEl: container.querySelector(".logos-carousel__prev"),
      },
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      breakpoints: {
        640: {
          slidesPerView: 4,
          spaceBetween: 24,
        },
      },
    });
  });

  const testimonialsCarousels = document.querySelectorAll(
    ".testimonials-carousel__content"
  );
  testimonialsCarousels.forEach(function (container) {
    const swiper = new Swiper(container.querySelector(".swiper"), {
      loop: true,
      slidesPerView: 1,
      navigation: {
        nextEl: container.querySelector(".testimonials-carousel__next"),
        prevEl: container.querySelector(".testimonials-carousel__prev"),
      },
    });
  });

  const textCarouselImages = document.querySelectorAll(".text-carousel__images");
  textCarouselImages.forEach(function (container) {
    const swiper = new Swiper(container.querySelector(".swiper"), {
      effect: "fade",
      loop: true,
      pagination: {
        el: container.querySelector(".text-carousel__pagination"),
      },
      navigation: {
        nextEl: container.querySelector(".text-carousel__next"),
        prevEl: container.querySelector(".text-carousel__prev"),
      },
    });
  });

  const accordions = document.querySelectorAll(".map-accordion .accordion");

  accordions.forEach((accordion) => {
    const button = accordion.querySelector(".accordion__button");
    const content = accordion.querySelector(".accordion__content");

    button.addEventListener("click", () => {
      const isOpen = content.style.maxHeight;

      accordions.forEach((acc) => {
        acc.querySelector(".accordion__content").style.maxHeight = null;
        acc.querySelector(".accordion__button").classList.remove("active");
      });

      if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + 16 + "px";
        button.classList.add("active");
      }
    });
  });

  const galleryBlock = document.getElementsByClassName("gallery-images");
  if (galleryBlock.length) {
    Array.from(galleryBlock).forEach(function (block) {
      lightGallery(block, {
        selector: "a",
        plugins: [],
        // Configurar para usar href en lugar de data-src
        // O agregar data-src a los elementos
      });
    });
  }

  const faqItems = document.querySelectorAll(".faq-item");
  faqItems.forEach((item) => {
    const question = item.querySelector(".faq-question");

    question.addEventListener("click", () => {
      faqItems.forEach((i) => {
        if (i !== item) {
          i.classList.remove("active");
        }
      });
      item.classList.toggle("active");
    });
  });

  let lastScrollTop = 0;
  let transitionEnabled = false;
  let isHeadierFixed = false;

  window.addEventListener("scroll", function () {
    const currentScroll =
      window.pageYOffset || document.documentElement.scrollTop;

    if (currentScroll > 300) {
      if (!isHeadierFixed) {
        const header = document.querySelector(".header");
        const headerHeight = header.offsetHeight;
        document.querySelector(".site-main").style.paddingTop =
          headerHeight + "px";
        isHeadierFixed = true;
      }

      document.body.classList.add("scrolled");

      // Activar transición solo si aún no lo hemos hecho
      if (!transitionEnabled) {
        // Delay de un tick para evitar que la transición ocurra al entrar a .scrolled
        requestAnimationFrame(() => {
          document.body.classList.add("enable-transition");
          transitionEnabled = true;
        });
      }
    } else {
      document.body.classList.remove("scrolled");
      document.body.classList.remove("enable-transition");
      transitionEnabled = false;
      document.querySelector(".site-main").style.paddingTop = "0";
      isHeadierFixed = false;
    }

    // --- DIRECCIÓN DEL SCROLL ---
    if (currentScroll > lastScrollTop) {
      document.body.classList.add("scroll-down");
      document.body.classList.remove("scroll-up");
    } else {
      document.body.classList.add("scroll-up");
      document.body.classList.remove("scroll-down");
    }

    lastScrollTop = Math.max(currentScroll, 0);
  });
});
