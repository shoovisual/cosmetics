document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('navbar-toggle');
  const mobileMenu = document.getElementById('mobile-menu');

  if (!toggleBtn || !mobileMenu) return;

  const closeMenu = () => {
    mobileMenu.classList.add('hidden');
  };

  const openMenu = () => {
    mobileMenu.classList.remove('hidden');
  };

  toggleBtn.addEventListener('click', (e) => {
    e.preventDefault();
    if (mobileMenu.classList.contains('hidden')) {
      openMenu();
    } else {
      closeMenu();
    }
  });

  // Close when clicking outside
  document.addEventListener('click', (e) => {
    if (!mobileMenu.classList.contains('hidden')) {
      const clickedInsideMenu = mobileMenu.contains(e.target);
      const clickedToggle = toggleBtn.contains(e.target);
      if (!clickedInsideMenu && !clickedToggle) {
        closeMenu();
      }
    }
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMenu();
    }
  });

  // Close menu when navigating via links
  mobileMenu.querySelectorAll('a').forEach((a) => {
    a.addEventListener('click', () => closeMenu());
  });
});