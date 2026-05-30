<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'min-h-screen bg-white text-navy font-sans antialiased' ); ?>>

  <?php wp_body_open(); ?>

  <!-- ==================== TOP BAR ==================== -->
  <div class="bg-navy text-navy-foreground text-xs transition-colors duration-200">
    <div class="container mx-auto px-4 flex items-center justify-between h-9">
      <div class="flex items-center gap-5">
        <a href="tel:<?php echo esc_attr( get_theme_mod( 'contact_phone', '+91 12345 67890' ) ); ?>" class="flex items-center gap-1.5 hover:text-primary transition-colors duration-200">
          <!-- Phone Icon -->
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          <span class="font-medium"><?php echo esc_html( get_theme_mod( 'contact_phone', '+91 12345 67890' ) ); ?></span>
        </a>
        <a href="mailto:<?php echo esc_attr( get_theme_mod( 'contact_email', 'support@morki.in' ) ); ?>" class="hidden sm:flex items-center gap-1.5 hover:text-primary transition-colors duration-200">
          <!-- Mail Icon -->
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
          <span class="font-medium"><?php echo esc_html( get_theme_mod( 'contact_email', 'support@morki.in' ) ); ?></span>
        </a>
        <span class="hidden md:flex items-center gap-1.5 text-primary">
          <!-- Truck Icon -->
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
          <span class="font-semibold"><?php echo esc_html( get_theme_mod( 'shipping_alert', 'Free shipping on orders over ₹999' ) ); ?></span>
        </span>
      </div>
      <div class="flex items-center gap-5">
        <a href="#" class="hidden sm:flex items-center gap-1.5 hover:text-primary transition-colors duration-200">
          <!-- Package Icon -->
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line><polygon points="12 22.08 12 12 3 6.92 3 17.08 12 22.08"></polygon><polygon points="12 12 21 6.92 21 17.08 12 22.08"></polygon><polygon points="12 2 21 6.92 12 12 3 6.92 12 2"></polygon><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
          <span class="font-medium"><?php _e( 'Track Order', 'morki-theme' ); ?></span>
        </a>
        <a href="#" class="flex items-center gap-1.5 hover:text-primary transition-colors duration-200">
          <!-- User Icon -->
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          <span class="font-medium"><?php _e( 'Account', 'morki-theme' ); ?></span>
        </a>
        <a href="#" class="hidden sm:flex items-center gap-1.5 hover:text-primary transition-colors duration-200">
          <!-- Heart Icon -->
          <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
          <span class="font-medium"><?php _e( 'Wishlist', 'morki-theme' ); ?></span>
        </a>
      </div>
    </div>
  </div>

  <!-- ==================== HEADER ==================== -->
  <header id="sticky-header" class="sticky top-0 z-50 bg-white transition-shadow duration-300 border-b border-border">
    <div class="container mx-auto px-4 py-4 flex items-center gap-4 lg:gap-8">
      
      <!-- Brand Logo / Custom Logo Support -->
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 shrink-0">
        <?php if ( has_custom_logo() ) : ?>
          <?php the_custom_logo(); ?>
        <?php else : ?>
          <div class="w-10 h-10 rounded-xl bg-navy flex items-center justify-center transition-transform hover:rotate-12 duration-200">
            <!-- Zap/Lightning bolt Icon -->
            <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          </div>
          <div class="leading-tight">
            <div class="font-display font-bold text-lg text-navy tracking-tight"><?php bloginfo( 'name' ); ?></div>
            <div class="text-[10px] text-muted-foreground tracking-widest uppercase -mt-0.5 font-semibold"><?php bloginfo( 'description' ); ?></div>
          </div>
        <?php endif; ?>
      </a>

      <!-- Desktop Search Bar -->
      <div class="flex-1 hidden md:flex items-center bg-secondary rounded-full overflow-hidden border border-transparent focus-within:border-primary transition-colors duration-200">
        <input
          type="text"
          placeholder="<?php esc_attr_e( 'Search for Arduino, sensors, motors, drone parts...', 'morki-theme' ); ?>"
          class="flex-1 bg-transparent px-5 py-3 text-sm outline-none placeholder:text-muted-foreground"
        />
        <button class="bg-primary hover:bg-primary/95 text-white px-6 py-3 flex items-center gap-2 text-sm font-semibold transition-colors duration-200 hover:shadow-glow">
          <!-- Search Icon -->
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <span class="hidden lg:inline"><?php _e( 'Search', 'morki-theme' ); ?></span>
        </button>
      </div>

      <!-- Icon Actions Area -->
      <div class="flex items-center gap-1.5 ml-auto">
        <!-- Mobile Search Toggle -->
        <button class="md:hidden p-2.5 rounded-xl hover:bg-secondary text-navy transition-colors duration-200" aria-label="<?php esc_attr_e( 'Search', 'morki-theme' ); ?>" onclick="document.querySelector('#mobile-drawer').classList.add('active'); document.querySelector('#drawer-overlay').classList.remove('hidden');">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </button>
        <!-- Desktop Wishlist Icon -->
        <a href="#" class="hidden sm:flex p-2.5 rounded-xl hover:bg-secondary text-navy transition-colors duration-200" aria-label="<?php esc_attr_e( 'Wishlist', 'morki-theme' ); ?>">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
        </a>
        <!-- User Account Icon -->
        <a href="#" class="p-2.5 rounded-xl hover:bg-secondary text-navy transition-colors duration-200" aria-label="<?php esc_attr_e( 'My Account', 'morki-theme' ); ?>">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </a>
        <!-- Cart Icon with badge count -->
        <button id="cart-btn" class="relative p-2.5 rounded-xl hover:bg-secondary text-navy transition-all duration-200" aria-label="<?php esc_attr_e( 'Shopping Cart', 'morki-theme' ); ?>">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
          <span id="cart-badge" class="absolute -top-0.5 -right-0.5 bg-primary text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center transition-all duration-200 shadow-md">3</span>
        </button>
        <!-- Mobile Drawer Hamburger Icon -->
        <button id="mobile-menu-btn" class="lg:hidden p-2.5 rounded-xl hover:bg-secondary text-navy transition-colors duration-200" aria-label="<?php esc_attr_e( 'Main Menu', 'morki-theme' ); ?>">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>
    </div>
  </header>

  <!-- ==================== DESKTOP NAV BAR ==================== -->
  <nav class="hidden lg:block bg-white border-b border-border">
    <div class="container mx-auto px-4">
      <ul class="flex items-center gap-1">
        
        <!-- Home Link -->
        <li class="relative">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-1 px-5 py-4 text-sm font-semibold text-primary hover:text-primary transition-colors duration-200"><?php _e( 'Home', 'morki-theme' ); ?></a>
        </li>
        
        <!-- Shop Dropdown Mega Menu -->
        <li class="group relative">
          <a href="#" class="flex items-center gap-1.5 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors duration-200">
            <span><?php _e( 'Shop', 'morki-theme' ); ?></span>
            <svg class="w-3.5 h-3.5 opacity-70 group-hover:rotate-180 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </a>
          
          <!-- Mega Menu Dropdown -->
          <div class="absolute top-full left-0 w-[640px] bg-white border border-border rounded-b-2xl shadow-card-hover opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 p-6 z-50 grid grid-cols-2 gap-2">
            
            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="15" x2="23" y2="15"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="15" x2="4" y2="15"></line></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Development Boards', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path><path d="M2 12h20"></path></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Sensors', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="16" height="10" rx="2" ry="2"></rect><line x1="22" y1="11" x2="22" y2="13"></line><line x1="6" y1="11" x2="10" y2="11"></line><line x1="8" y1="9" x2="8" y2="13"></line></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Batteries & Power', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Tools & Accessories', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Electronic Components', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.58 16.14a7 7 0 0 1 6.84 0"></path><circle cx="12" cy="20" r="2"></circle></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'IoT & Wireless', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Motors & Drivers', 'morki-theme' ); ?></span>
            </a>

            <a href="#" class="flex items-center gap-3.5 p-3 rounded-xl hover:bg-secondary transition-colors duration-200 group/item">
              <div class="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-white flex items-center justify-center transition-colors duration-200 text-primary">
                <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><line x1="3.27" y1="6.96" x2="12" y2="12.01"></line><line x1="20.73" y1="6.96" x2="12" y2="12.01"></line><line x1="12" y1="22.08" x2="12" y2="12.01"></line></svg>
              </div>
              <span class="text-sm font-semibold text-navy group-hover/item:text-primary transition-colors"><?php _e( 'Drone Parts', 'morki-theme' ); ?></span>
            </a>

          </div>
        </li>

        <li><a href="#" class="flex items-center gap-1 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors duration-200"><?php _e( 'Brands', 'morki-theme' ); ?></a></li>
        <li><a href="#" class="flex items-center gap-1 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors duration-200"><?php _e( 'Bulk Enquiry', 'morki-theme' ); ?></a></li>
        <li><a href="#" class="flex items-center gap-1 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors duration-200"><?php _e( 'New Arrivals', 'morki-theme' ); ?></a></li>
        <li><a href="#" class="flex items-center gap-1 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors duration-200"><?php _e( 'Blogs', 'morki-theme' ); ?></a></li>
        <li><a href="#" class="flex items-center gap-1 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors duration-200"><?php _e( 'Contact', 'morki-theme' ); ?></a></li>

        <!-- Right Side Promo Button -->
        <li class="ml-auto">
          <a href="#" class="flex items-center gap-2 px-4 py-1.5 text-sm font-bold text-primary border border-primary rounded-full hover:bg-primary hover:text-white transition-all duration-200">
            <?php _e( 'Sale 50% OFF', 'morki-theme' ); ?>
          </a>
        </li>
      </ul>
    </div>
  </nav>
