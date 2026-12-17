document.addEventListener('DOMContentLoaded', function () {
  // Scroll event listener for parallax and header background
  document.addEventListener('scroll', function () {
    const heroBackground = document.querySelector('.hero-background');
    const windowBackground = document.querySelector('.window-background');
    const header = document.querySelector('header');
    const subMenus = document.querySelectorAll('.submenu');
    const heroSection = document.querySelector('.hero');
    const scrollPosition = window.scrollY;

    // Parallax for hero section (20% of scroll speed)
    if (heroBackground) {
      heroBackground.style.transform = `translateY(${scrollPosition * 0.2}px)`;
    }

    // Parallax for window-image-divider section (30% of scroll speed)
    if (windowBackground) {
      const section = document.querySelector('.window-image-divider');
      const sectionTop = section.getBoundingClientRect().top + window.scrollY;
      const sectionHeight = section.offsetHeight;
      const viewportHeight = window.innerHeight;

      if (
        scrollPosition + viewportHeight > sectionTop &&
        scrollPosition < sectionTop + sectionHeight
      ) {
        const relativeScroll = scrollPosition - sectionTop;
        windowBackground.style.transform = `translateY(${
          relativeScroll * 0.3
        }px)`;
      } else {
        windowBackground.style.transform = `translateY(0px)`;
      }
    }

    // Toggle header background based on hero section position
    if (heroSection) {
      const heroBottom = heroSection.getBoundingClientRect().bottom;
      if (heroBottom <= 0) {
        header.classList.add('sticky');
        subMenus.forEach((subMenu) => {
          subMenu.classList.add('sticky');
        });
      } else {
        header.classList.remove('sticky');
        subMenus.forEach((subMenu) => {
          subMenu.classList.remove('sticky');
        });
      }
    }
  });

  // FAQ toggle
  const questions = document.querySelectorAll('.faq-question');
  questions.forEach((question) => {
    question.addEventListener('click', () => {
      const answer = question.nextElementSibling;
      const icon = question.querySelector('.expand-icon');

      const faqItem = question.closest('.faq-item');
      answer.classList.toggle('active');
      icon.textContent = answer.classList.contains('active') ? '−' : '+';
      icon.classList.toggle('rotate', answer.classList.contains('active'));
    });
  });

  // Hamburger Menu Toggle
  const hamburger = document.querySelector('.hamburger');
  const mainMenu = document.querySelector('.main-menu');
  const mobileMenuPanel = document.querySelector('.mobile-menu-panel');

  // Toggle hamburger menu
  hamburger.addEventListener('click', function () {
    mainMenu.classList.toggle('open');
    mobileMenuPanel.classList.toggle('open');
    hamburger.classList.toggle('active');
    // Close all submenus when closing the main menu
    if (!mainMenu.classList.contains('open')) {
      document.querySelectorAll('.submenu').forEach((submenu) => {
        submenu.classList.remove('open');
      });
    }
  });

  // Toggle submenu on click for mobile only
  document
    .querySelectorAll('.has-submenu > a.menu-item')
    .forEach((submenuLink) => {
      submenuLink.addEventListener('click', function (e) {
        if (window.innerWidth <= 800) {
          e.preventDefault();
          const submenu = this.nextElementSibling;
          if (submenu && submenu.classList.contains('submenu')) {
            submenu.classList.toggle('open');
          }
        }
      });
    });

  // Back arrow to return to main menu
  document.querySelectorAll('.back-arrow').forEach((backArrow) => {
    backArrow.addEventListener('click', function (e) {
      e.preventDefault();
      const submenu = this.closest('.submenu');
      if (submenu) {
        submenu.classList.remove('open');
      }
    });
  });
});
