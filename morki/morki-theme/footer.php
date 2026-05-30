  <!-- ==================== FOOTER ==================== -->
  <footer class="bg-navy text-navy-foreground mt-14 border-t border-navy-soft shadow-inner">
    <div class="container mx-auto px-4 py-14">
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-10">
        
        <!-- Left Footer Brand Info -->
        <div class="col-span-2">
          <div class="flex items-center gap-2.5 mb-4">
            <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shadow-md">
              <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
            </div>
            <div>
              <div class="font-display font-extrabold text-lg text-white tracking-tight"><?php bloginfo( 'name' ); ?></div>
              <div class="text-[9px] text-white/50 tracking-widest uppercase font-semibold"><?php bloginfo( 'description' ); ?></div>
            </div>
          </div>
          <p class="text-sm text-white/65 max-w-sm mb-5 leading-relaxed">
            <?php echo esc_html( get_theme_mod( 'footer_about', "India's trusted destination for electronics components, robotics kits, and maker supplies. Quality you can build on." ) ); ?>
          </p>
          <ul class="space-y-2.5 text-sm text-white/75 font-medium">
            <li class="flex items-center gap-2.5">
              <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              <span><?php echo esc_html( get_theme_mod( 'contact_address', 'Bengaluru, Karnataka, India' ) ); ?></span>
            </li>
            <li class="flex items-center gap-2.5">
              <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
              <span><?php echo esc_html( get_theme_mod( 'contact_phone', '+91 12345 67890' ) ); ?></span>
            </li>
            <li class="flex items-center gap-2.5">
              <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
              <span><?php echo esc_html( get_theme_mod( 'contact_email', 'support@morki.in' ) ); ?></span>
            </li>
          </ul>
        </div>

        <!-- Middle Column 1: Categories mapping -->
        <div>
          <h4 class="font-bold text-sm mb-4 text-white uppercase tracking-wider"><?php _e( 'Categories', 'morki-theme' ); ?></h4>
          <ul class="space-y-2.5 text-sm text-white/60">
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Dev Boards', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Sensors', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Robotics Kits', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Drone Parts', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Batteries', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Tools', 'morki-theme' ); ?></a></li>
          </ul>
        </div>

        <!-- Middle Column 2: support mapping -->
        <div>
          <h4 class="font-bold text-sm mb-4 text-white uppercase tracking-wider"><?php _e( 'Support', 'morki-theme' ); ?></h4>
          <ul class="space-y-2.5 text-sm text-white/60">
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Track Order', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Returns', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Shipping Info', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Bulk Enquiry', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'FAQs', 'morki-theme' ); ?></a></li>
            <li><a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Contact Us', 'morki-theme' ); ?></a></li>
          </ul>
        </div>

        <!-- Right Column: Newsletter & Social Actions -->
        <div>
          <h4 class="font-bold text-sm mb-4 text-white uppercase tracking-wider"><?php _e( 'Newsletter', 'morki-theme' ); ?></h4>
          <p class="text-sm text-white/60 mb-4 leading-normal"><?php _e( 'Get the latest products, deals & maker tips.', 'morki-theme' ); ?></p>
          <form class="flex flex-col gap-2 mb-5" onsubmit="event.preventDefault(); alert('Thank you for subscribing!');">
            <input 
              type="email" 
              placeholder="<?php esc_attr_e( 'Your email address', 'morki-theme' ); ?>" 
              required
              class="bg-white/10 border border-white/15 rounded-lg px-4 py-2.5 text-sm placeholder:text-white/40 text-white focus:outline-none focus:border-primary transition-colors duration-200" 
            />
            <button type="submit" class="bg-primary hover:bg-primary/90 text-white font-bold text-sm py-2.5 rounded-lg transition-all duration-200 hover:shadow-glow">
              <?php _e( 'Subscribe', 'morki-theme' ); ?>
            </button>
          </form>
          
          <!-- Social Icons Flex Box -->
          <div class="flex gap-2">
            
            <?php if ( get_theme_mod( 'social_facebook', '#' ) ) : ?>
            <a href="<?php echo esc_url( get_theme_mod( 'social_facebook', '#' ) ); ?>" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-primary flex items-center justify-center text-white transition-all duration-200" aria-label="<?php esc_attr_e( 'Facebook', 'morki-theme' ); ?>">
              <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H7v3h2v9h3v-9h3.6l.4-3H12V6c0-.9.7-1 1-1h2.5V2H12C9.5 2 9 3.5 9 6v2z"></path></svg>
            </a>
            <?php endif; ?>

            <?php if ( get_theme_mod( 'social_twitter', '#' ) ) : ?>
            <a href="<?php echo esc_url( get_theme_mod( 'social_twitter', '#' ) ); ?>" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-primary flex items-center justify-center text-white transition-all duration-200" aria-label="<?php esc_attr_e( 'Twitter', 'morki-theme' ); ?>">
              <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.56a9.83 9.83 0 0 1-2.828.775 4.94 4.94 0 0 0 2.165-2.724 9.864 9.864 0 0 1-3.127 1.195 4.916 4.916 0 0 0-3.594-1.555c-3.179 0-5.515 2.966-4.797 6.045A13.978 13.978 0 0 1 1.671 3.149a4.93 4.93 0 0 0 1.523 6.574 4.903 4.903 0 0 1-2.229-.616c-.054 2.281 1.581 4.415 3.949 4.89a4.935 4.935 0 0 1-2.224.084 4.928 4.928 0 0 0 4.6 3.417A9.867 9.867 0 0 1 0 19.54a13.94 13.94 0 0 0 7.548 2.212c9.142 0 14.307-7.721 13.995-14.646A10.025 10.025 0 0 0 24 4.557z"></path></svg>
            </a>
            <?php endif; ?>

            <?php if ( get_theme_mod( 'social_instagram', '#' ) ) : ?>
            <a href="<?php echo esc_url( get_theme_mod( 'social_instagram', '#' ) ); ?>" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-primary flex items-center justify-center text-white transition-all duration-200" aria-label="<?php esc_attr_e( 'Instagram', 'morki-theme' ); ?>">
              <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </a>
            <?php endif; ?>

            <?php if ( get_theme_mod( 'social_youtube', '#' ) ) : ?>
            <a href="<?php echo esc_url( get_theme_mod( 'social_youtube', '#' ) ); ?>" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-primary flex items-center justify-center text-white transition-all duration-200" aria-label="<?php esc_attr_e( 'Youtube', 'morki-theme' ); ?>">
              <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.163a3.003 3.003 0 0 0-2.11-2.107C19.528 3.545 12 3.545 12 3.545s-7.528 0-9.388.511a3.002 3.002 0 0 0-2.11 2.107C0 8.028 0 12 0 12s0 3.972.502 5.837a3.003 3.003 0 0 0 2.11 2.107c1.86.511 9.388.511 9.388.511s7.528 0 9.388-.511a3.003 3.003 0 0 0 2.11-2.107C24 15.972 24 12 24 12s0-3.972-.502-5.837zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"></path></svg>
            </a>
            <?php endif; ?>

            <?php if ( get_theme_mod( 'social_linkedin', '#' ) ) : ?>
            <a href="<?php echo esc_url( get_theme_mod( 'social_linkedin', '#' ) ); ?>" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-primary flex items-center justify-center text-white transition-all duration-200" aria-label="<?php esc_attr_e( 'Linkedin', 'morki-theme' ); ?>">
              <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path></svg>
            </a>
            <?php endif; ?>

          </div>
        </div>

      </div>
    </div>
    
    <!-- Legal subfooter details -->
    <div class="border-t border-white/10 bg-navy/60">
      <div class="container mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/40">
        <p><?php echo esc_html( get_theme_mod( 'footer_copyright', '© 2026 Morki Electronics. All rights reserved.' ) ); ?></p>
        <div class="flex gap-5 font-medium">
          <a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Privacy Policy', 'morki-theme' ); ?></a>
          <a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Terms of Service', 'morki-theme' ); ?></a>
          <a href="#" class="hover:text-primary transition-colors duration-200"><?php _e( 'Cookie Settings', 'morki-theme' ); ?></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- ==================== MOBILE SLIDEOUT DRAWER ==================== -->
  <!-- Backdrop Overlay -->
  <div id="drawer-overlay" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden transition-all duration-300"></div>
  
  <!-- Slide drawer menu -->
  <div id="mobile-drawer" class="mobile-drawer fixed top-0 bottom-0 left-0 z-50 w-full max-w-[320px] bg-white shadow-2xl flex flex-col -translate-x-full">
    
    <!-- Drawer Header -->
    <div class="p-5 border-b border-border flex items-center justify-between shrink-0 bg-navy text-white">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center">
          <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
        </div>
        <div class="leading-none">
          <div class="font-display font-extrabold text-sm tracking-tight text-white"><?php bloginfo( 'name' ); ?></div>
          <span class="text-[8px] text-white/50 tracking-wider uppercase font-semibold"><?php _e( 'Store Navigation', 'morki-theme' ); ?></span>
        </div>
      </div>
      
      <!-- Close button -->
      <button id="drawer-close-btn" class="p-1 rounded-lg hover:bg-white/10 text-white/70 hover:text-white transition-colors" aria-label="<?php esc_attr_e( 'Close Menu', 'morki-theme' ); ?>">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <!-- Drawer Content Scroll Area -->
    <div class="flex-1 overflow-y-auto p-5 space-y-6">
      
      <!-- Mobile Quick Search Form -->
      <div class="flex items-center bg-secondary rounded-xl overflow-hidden border border-border focus-within:border-primary transition-colors">
        <input 
          type="text" 
          placeholder="<?php esc_attr_e( 'Search components...', 'morki-theme' ); ?>" 
          class="flex-1 bg-transparent px-3 py-2.5 text-xs outline-none placeholder:text-muted-foreground" 
        />
        <button class="bg-primary text-white p-2.5 flex items-center justify-center transition-colors">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </button>
      </div>

      <!-- Navigation Shop Links -->
      <div class="space-y-2">
        <h4 class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mb-3"><?php _e( 'Main Navigation', 'morki-theme' ); ?></h4>
        <nav class="flex flex-col gap-1.5">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="px-3 py-2 text-sm font-semibold rounded-lg bg-primary/10 text-primary"><?php _e( 'Home', 'morki-theme' ); ?></a>
          <a href="#" class="px-3 py-2 text-sm font-medium rounded-lg text-navy hover:bg-secondary transition-colors"><?php _e( 'Shop All Products', 'morki-theme' ); ?></a>
          <a href="#" class="px-3 py-2 text-sm font-medium rounded-lg text-navy hover:bg-secondary transition-colors"><?php _e( 'Featured Brands', 'morki-theme' ); ?></a>
          <a href="#" class="px-3 py-2 text-sm font-medium rounded-lg text-navy hover:bg-secondary transition-colors"><?php _e( 'Bulk Order Enquiry', 'morki-theme' ); ?></a>
          <a href="#" class="px-3 py-2 text-sm font-medium rounded-lg text-navy hover:bg-secondary transition-colors"><?php _e( 'Maker\'s Blogs', 'morki-theme' ); ?></a>
          <a href="#" class="px-3 py-2 text-sm font-medium rounded-lg text-navy hover:bg-secondary transition-colors"><?php _e( 'Contact Support', 'morki-theme' ); ?></a>
        </nav>
      </div>

      <!-- Categories Links list -->
      <div class="space-y-2">
        <h4 class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mb-3"><?php _e( 'Shop Categories', 'morki-theme' ); ?></h4>
        <div class="grid grid-cols-1 gap-1">
          
          <a href="#" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-navy hover:bg-secondary rounded-lg transition-colors">
            <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line></svg>
            <span><?php _e( 'Development Boards', 'morki-theme' ); ?></span>
          </a>

          <a href="#" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-navy hover:bg-secondary rounded-lg transition-colors">
            <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon></svg>
            <span><?php _e( 'Drone Parts', 'morki-theme' ); ?></span>
          </a>

          <a href="#" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-navy hover:bg-secondary rounded-lg transition-colors">
            <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10"></path></svg>
            <span><?php _e( 'Sensors', 'morki-theme' ); ?></span>
          </a>

          <a href="#" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-navy hover:bg-secondary rounded-lg transition-colors">
            <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="16" height="10" rx="2" ry="2"></rect><line x1="22" y1="11" x2="22" y2="13"></line></svg>
            <span><?php _e( 'Batteries & Power', 'morki-theme' ); ?></span>
          </a>

          <a href="#" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-navy hover:bg-secondary rounded-lg transition-colors">
            <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4"></path></svg>
            <span><?php _e( 'Components', 'morki-theme' ); ?></span>
          </a>

        </div>
      </div>

    </div>

    <!-- Drawer Footer Information -->
    <div class="p-5 border-t border-border shrink-0 bg-secondary flex flex-col gap-2.5">
      <div class="flex items-center gap-2 text-xs text-navy font-semibold">
        <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
        <span><?php echo esc_html( get_theme_mod( 'contact_phone', '+91 12345 67890' ) ); ?></span>
      </div>
      <div class="flex items-center gap-2 text-xs text-navy font-semibold">
        <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path></svg>
        <span><?php echo esc_html( get_theme_mod( 'contact_email', 'support@morki.in' ) ); ?></span>
      </div>
      <span class="text-[10px] text-muted-foreground mt-1 text-center font-medium"><?php echo esc_html( get_theme_mod( 'shipping_alert', 'Free shipping on orders over ₹999' ) ); ?></span>
    </div>

  </div>

  <?php wp_footer(); ?>
</body>
</html>
