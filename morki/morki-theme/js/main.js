/**
 * MORKI ELECTRONICS - Main JavaScript Controller
 * High-performance, lightweight interactions for the storefront
 */

document.addEventListener('DOMContentLoaded', () => {
  // --- 1. Sticky Header Scroll Effect ---
  const headerElement = document.getElementById('sticky-header');
  
  if (headerElement) {
    const handleScroll = () => {
      if (window.scrollY > 20) {
        headerElement.classList.add('header-scrolled');
        headerElement.classList.remove('border-b', 'border-border');
      } else {
        headerElement.classList.remove('header-scrolled');
        headerElement.classList.add('border-b', 'border-border');
      }
    };
    
    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Initial check
  }

  // --- 2. Mobile Navigation Drawer ---
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const drawerCloseBtn = document.getElementById('drawer-close-btn');
  const drawerOverlay = document.getElementById('drawer-overlay');

  if (mobileMenuBtn && mobileDrawer) {
    const openDrawer = () => {
      mobileDrawer.classList.add('active');
      if (drawerOverlay) drawerOverlay.classList.remove('hidden');
      document.body.style.overflow = 'hidden'; // Prevent background scrolling
    };

    const closeDrawer = () => {
      mobileDrawer.classList.remove('active');
      if (drawerOverlay) drawerOverlay.classList.add('hidden');
      document.body.style.overflow = '';
    };

    mobileMenuBtn.addEventListener('click', openDrawer);
    if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
    if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);
  }

  // --- 3. Dynamic Wishlist Heart Toggler ---
  const heartButtons = document.querySelectorAll('.wishlist-btn');
  heartButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const heartIcon = btn.querySelector('svg');
      
      if (heartIcon) {
        const isLiked = heartIcon.getAttribute('fill') === 'currentColor';
        if (isLiked) {
          heartIcon.setAttribute('fill', 'none');
          heartIcon.setAttribute('stroke', 'currentColor');
          btn.classList.remove('text-primary');
          btn.classList.add('text-navy');
          showToast('Removed from Wishlist', 'info');
        } else {
          heartIcon.setAttribute('fill', 'currentColor');
          heartIcon.setAttribute('stroke', 'currentColor');
          btn.classList.add('text-primary');
          btn.classList.remove('text-navy');
          showToast('Added to Wishlist!', 'success');
        }
      }
    });
  });

  // --- 4. Cart Logic & Custom Premium Toasts ---
  const cartBadge = document.getElementById('cart-badge');
  const cartBadgeMobile = document.getElementById('cart-badge-mobile');
  const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

  let cartCount = 3; // Initial mock items

  addToCartButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.preventDefault();
      
      // Get the product title
      const card = button.closest('article');
      const productTitle = card ? card.querySelector('h3').textContent.trim() : 'Product';
      
      // Increment Cart Badge count
      cartCount++;
      if (cartBadge) {
        cartBadge.textContent = cartCount;
        // Simple scale micro-animation
        cartBadge.classList.add('scale-125', 'bg-primary-hover');
        setTimeout(() => cartBadge.classList.remove('scale-125'), 200);
      }
      if (cartBadgeMobile) {
        cartBadgeMobile.textContent = cartCount;
        cartBadgeMobile.classList.add('scale-125');
        setTimeout(() => cartBadgeMobile.classList.remove('scale-125'), 200);
      }

      // Trigger standard premium Toast alert
      showToast(`Added to cart: ${productTitle}`, 'success');
    });
  });

  // --- 5. Premium Toast Notification Widget ---
  function showToast(message, type = 'success') {
    // Check if toast container exists, if not, create it
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      container.className = 'fixed top-5 right-5 z-[9999] flex flex-col gap-3 max-w-sm w-full px-4 sm:px-0';
      document.body.appendChild(container);
    }

    // Create Toast element
    const toast = document.createElement('div');
    toast.className = 'flex items-center gap-3 bg-white text-navy-color p-4 rounded-xl border shadow-card border-border translate-x-12 opacity-0 transition-all duration-300';
    
    // Icon color markup depending on type
    let iconMarkup = '';
    if (type === 'success') {
      iconMarkup = `
        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
      `;
    } else {
      iconMarkup = `
        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
        </div>
      `;
    }

    toast.innerHTML = `
      ${iconMarkup}
      <div class="flex-1 text-sm font-medium pr-2 line-clamp-2">${message}</div>
      <button class="text-muted-foreground hover:text-navy transition-colors shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    `;

    container.appendChild(toast);

    // Trigger sliding animation
    setTimeout(() => {
      toast.classList.remove('translate-x-12', 'opacity-0');
    }, 10);

    // Close button click listener
    const closeBtn = toast.querySelector('button');
    if (closeBtn) {
      closeBtn.addEventListener('click', () => {
        dismissToast(toast);
      });
    }

    // Auto dismiss after 3.5s
    setTimeout(() => {
      dismissToast(toast);
    }, 3500);
  }

  function dismissToast(toast) {
    if (toast.parentNode) {
      toast.classList.add('translate-x-12', 'opacity-0');
      setTimeout(() => {
        if (toast.parentNode) {
          toast.remove();
        }
      }, 300);
    }
  }

  // --- 6. Mock Search Form Triggers ---
  const searchInputs = document.querySelectorAll('input[type="text"]');
  const searchButtons = document.querySelectorAll('button');

  searchButtons.forEach(btn => {
    if (btn.textContent.toLowerCase().includes('search')) {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const input = btn.previousElementSibling || btn.closest('div').querySelector('input');
        if (input && input.value.trim() !== '') {
          showToast(`Searching directory for: "${input.value.trim()}"`, 'info');
        }
      });
    }
  });
});
