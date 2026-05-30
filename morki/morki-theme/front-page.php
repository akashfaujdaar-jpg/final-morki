<?php
/**
 * Morki Theme front-page.php Template
 * Renders the customized homepage storefront sections.
 *
 * @package Morki_Theme
 */

get_header(); 
?>

  <main class="w-full">
    
    <!-- ==================== HERO SECTION ==================== -->
    <section class="container mx-auto px-4 py-6">
      <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-4">
        
        <!-- Left Sidebar Navigation Menu -->
        <aside class="bg-navy rounded-2xl overflow-hidden hidden lg:block shadow-md">
          <div class="px-5 py-4 border-b border-white/10 bg-navy-soft">
            <h3 class="text-white font-bold text-xs tracking-wider uppercase"><?php _e( 'All Categories', 'morki-theme' ); ?></h3>
          </div>
          <ul class="py-2">
            
            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="15" x2="23" y2="15"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="15" x2="4" y2="15"></line></svg>
                <span class="flex-1"><?php _e( 'Development Boards', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon><line x1="12" y1="22" x2="12" y2="15.5"></line><polyline points="22 8.5 12 15.5 2 8.5"></polyline><polyline points="2 15.5 12 8.5 22 15.5"></polyline><line x1="12" y1="2" x2="12" y2="8.5"></line></svg>
                <span class="flex-1"><?php _e( 'Drone Parts', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path><path d="M2 12h20"></path></svg>
                <span class="flex-1"><?php _e( 'Sensors', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="16" height="10" rx="2" ry="2"></rect><line x1="22" y1="11" x2="22" y2="13"></line><line x1="6" y1="11" x2="10" y2="11"></line><line x1="8" y1="9" x2="8" y2="13"></line></svg>
                <span class="flex-1"><?php _e( 'Batteries & Power', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                <span class="flex-1"><?php _e( 'Electronic Components', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a8 8 0 0 0-8 8c0 1.5.6 2.8 1.5 3.8L5 22l4.5-1.5c.8.3 1.6.5 2.5.5a8 8 0 0 0 8-8 8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span class="flex-1"><?php _e( 'Robotics Kits', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.58 16.14a7 7 0 0 1 6.84 0"></path><circle cx="12" cy="20" r="2"></circle></svg>
                <span class="flex-1"><?php _e( 'IoT & Wireless', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                <span class="flex-1"><?php _e( 'Motors & Drivers', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

            <li>
              <a href="#" class="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group hover:bg-primary transition-all">
                <svg class="w-4 h-4 text-primary group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                <span class="flex-1"><?php _e( 'Tools & Accessories', 'morki-theme' ); ?></span>
                <svg class="w-3.5 h-3.5 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
            </li>

          </ul>
        </aside>

        <!-- Right Main Customizer-bound Hero Banner -->
        <?php 
        $hero_bg = get_theme_mod( 'hero_bg_image', '' );
        if ( empty( $hero_bg ) ) {
          $hero_bg = get_template_directory_uri() . '/assets/hero-electronics.jpg';
        }
        ?>
        <div class="relative rounded-2xl overflow-hidden bg-navy min-h-[420px] lg:min-h-[480px] shadow-lg flex items-center">
          <img
            src="<?php echo esc_url( $hero_bg ); ?>"
            alt="<?php esc_attr_e( 'Electronics components backdrop banner', 'morki-theme' ); ?>"
            class="absolute inset-0 w-full h-full object-cover opacity-70"
          />
          <!-- Premium overlay gradient -->
          <div class="absolute inset-0 gradient-hero-overlay"></div>
          
          <!-- Content text areas -->
          <div class="relative h-full flex items-center p-8 lg:p-14 max-w-2xl">
            <div class="animate-fade-in">
              <span class="inline-flex items-center gap-2 bg-primary/20 text-primary text-xs font-bold px-3 py-1.5 rounded-full mb-5 border border-primary/20">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span> 
                <?php echo esc_html( get_theme_mod( 'hero_badge', 'NEW COLLECTION 2026' ) ); ?>
              </span>
              <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white leading-[1.05] mb-5 tracking-tight">
                <?php 
                $headline = esc_html( get_theme_mod( 'hero_title', 'Unleashing Potential in Electronics Innovation' ) );
                // Wrap 'Electronics' or primary elements if present
                $headline_styled = str_replace( 'Electronics', '<span class="text-primary text-transparent bg-clip-text bg-gradient-to-r from-primary to-orange-400">Electronics</span>', $headline );
                echo $headline_styled;
                ?>
              </h1>
              <p class="text-white/80 text-base md:text-lg mb-8 max-w-lg leading-relaxed">
                <?php echo esc_html( get_theme_mod( 'hero_subtitle', 'From dev boards to drone parts — discover thousands of genuine components for makers, engineers and innovators.' ) ); ?>
              </p>
              <div class="flex flex-wrap gap-3">
                <a href="<?php echo esc_url( get_theme_mod( 'hero_btn_url', '#' ) ); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-bold px-6 py-3 rounded-full transition-all duration-300 hover:shadow-glow transform hover:-translate-y-0.5">
                  <?php echo esc_html( get_theme_mod( 'hero_btn_text', 'Shop Now' ) ); ?> 
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
                <a href="<?php echo esc_url( get_theme_mod( 'hero_sec_btn_url', '#' ) ); ?>" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-semibold px-6 py-3 rounded-full border border-white/20 transition-all duration-300 transform hover:-translate-y-0.5">
                  <?php echo esc_html( get_theme_mod( 'hero_sec_btn_text', 'Explore Categories' ) ); ?>
                </a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- ==================== CATEGORIES GRID SECTION ==================== -->
    <section class="container mx-auto px-4 py-14">
      <div class="flex items-end justify-between mb-8">
        <div>
          <span class="text-primary text-sm font-bold tracking-wider uppercase"><?php _e( 'Browse', 'morki-theme' ); ?></span>
          <h2 class="text-3xl md:text-4xl font-extrabold text-navy mt-1 tracking-tight"><?php _e( 'Shop by Category', 'morki-theme' ); ?></h2>
        </div>
        <a href="#" class="text-sm font-bold text-primary hover:underline hover:text-primary/80 transition-all duration-200 hidden sm:inline flex items-center gap-1">
          <?php _e( 'View all', 'morki-theme' ); ?> 
          <svg class="w-4 h-4 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </a>
      </div>
      
      <!-- Responsive Categories Flex/Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        
        <!-- Category Card 1 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="15" x2="23" y2="15"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="15" x2="4" y2="15"></line></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Dev Boards', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">420+ items</p>
        </a>

        <!-- Category Card 2 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon><line x1="12" y1="22" x2="12" y2="15.5"></line><polyline points="22 8.5 12 15.5 2 8.5"></polyline><polyline points="2 15.5 12 8.5 22 15.5"></polyline><line x1="12" y1="2" x2="12" y2="8.5"></line></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Drone Parts', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">180+ items</p>
        </a>

        <!-- Category Card 3 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path><path d="M2 12h20"></path></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Sensors', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">650+ items</p>
        </a>

        <!-- Category Card 4 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="16" height="10" rx="2" ry="2"></rect><line x1="22" y1="11" x2="22" y2="13"></line><line x1="6" y1="11" x2="10" y2="11"></line><line x1="8" y1="9" x2="8" y2="13"></line></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Batteries', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">210+ items</p>
        </a>

        <!-- Category Card 5 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Components', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">1.2K+ items</p>
        </a>

        <!-- Category Card 6 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a8 8 0 0 0-8 8c0 1.5.6 2.8 1.5 3.8L5 22l4.5-1.5c.8.3 1.6.5 2.5.5a8 8 0 0 0 8-8 8 8 0 0 0-8-8z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Robotics', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">95+ items</p>
        </a>

        <!-- Category Card 7 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.58 16.14a7 7 0 0 1 6.84 0"></path><circle cx="12" cy="20" r="2"></circle></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'IoT & WiFi', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">320+ items</p>
        </a>

        <!-- Category Card 8 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Motors', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">240+ items</p>
        </a>

        <!-- Category Card 9 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Tools', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">180+ items</p>
        </a>

        <!-- Category Card 10 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2v20"></path></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'LEDs', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">560+ items</p>
        </a>

        <!-- Category Card 11 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Cameras', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">75+ items</p>
        </a>

        <!-- Category Card 12 -->
        <a href="#" class="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-white border border-border hover:border-primary">
          <div class="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3.5 transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect><circle cx="12" cy="14" r="4"></circle><line x1="12" y1="6" x2="12.01" y2="6"></line></svg>
          </div>
          <h3 class="font-bold text-sm text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Audio', 'morki-theme' ); ?></h3>
          <p class="text-xs text-muted-foreground mt-1">140+ items</p>
        </a>

      </div>
    </section>

    <!-- ==================== FEATURED PRODUCTS SECTION ==================== -->
    <section class="bg-surface py-16 border-t border-b border-border/60">
      <div class="container mx-auto px-4">
        
        <div class="flex items-end justify-between mb-8">
          <div>
            <span class="text-primary text-sm font-bold tracking-wider uppercase"><?php _e( 'Trending', 'morki-theme' ); ?></span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-navy mt-1 tracking-tight"><?php _e( 'Featured Products', 'morki-theme' ); ?></h2>
          </div>
          <a href="#" class="text-sm font-bold text-primary hover:underline flex items-center gap-1 transition-all duration-200">
            <?php _e( 'View all', 'morki-theme' ); ?> 
            <svg class="w-4 h-4 inline" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

          <!-- Product Card 1 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1553406830-ef2513450d76?w=500&q=80" alt="<?php esc_attr_e( 'Arduino UNO R4 WiFi', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">-24%</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">Arduino UNO R4 WiFi Development Board</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.8</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(412 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹2,499</span>
                <span class="text-xs text-muted-foreground line-through">₹3,299</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 2 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1601132359864-c974e79890ac?w=500&q=80" alt="<?php esc_attr_e( 'Raspberry Pi 5', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">HOT</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">Raspberry Pi 5 8GB Single Board Computer</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.9</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(287 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹8,999</span>
                <span class="text-xs text-muted-foreground line-through">₹10,999</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 3 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=500&q=80" alt="<?php esc_attr_e( 'ESP32 Module', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">-36%</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">ESP32 DevKit V1 WiFi + Bluetooth Module</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.7</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(1,024 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹449</span>
                <span class="text-xs text-muted-foreground line-through">₹699</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 4 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=500&q=80" alt="<?php esc_attr_e( 'MG996R Servo', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">-42%</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">MG996R Metal Gear Servo Motor 360°</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.6</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(532 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹349</span>
                <span class="text-xs text-muted-foreground line-through">₹599</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 5 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1635602739175-bab409a6e94c?w=500&q=80" alt="<?php esc_attr_e( 'Ultrasonic Sensor', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">-40%</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">Ultrasonic Sensor HC-SR04 Distance Module</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.5</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(2,103 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹89</span>
                <span class="text-xs text-muted-foreground line-through">₹149</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 6 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1620283085439-39620a1e21c4?w=500&q=80" alt="<?php esc_attr_e( 'LiPo Battery', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">-28%</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">LiPo Battery 2200mAh 11.1V 3S 30C</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.7</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(198 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹1,299</span>
                <span class="text-xs text-muted-foreground line-through">₹1,799</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 7 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1589254065878-42c9da997008?w=500&q=80" alt="<?php esc_attr_e( 'Robot Chassis Kit', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-green-600 text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">NEW</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">4WD Smart Robot Car Chassis Kit</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.8</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(367 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹1,599</span>
                <span class="text-xs text-muted-foreground line-through">₹2,299</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

          <!-- Product Card 8 -->
          <article class="product-card group bg-white rounded-2xl border border-border overflow-hidden shadow-card hover:shadow-card-hover flex flex-col">
            <div class="relative aspect-square bg-secondary overflow-hidden shrink-0">
              <img src="https://images.unsplash.com/photo-1473968512647-3e447244af8f?w=500&q=80" alt="<?php esc_attr_e( 'Drone Motor', 'morki-theme' ); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <span class="absolute top-3 left-3 bg-primary text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-sm">-31%</span>
              <button class="wishlist-btn absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-md flex items-center justify-center text-navy transition-all duration-300 opacity-0 group-hover:opacity-100 hover:bg-primary hover:text-white hover:shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
              </button>
            </div>
            <div class="p-4 flex flex-col flex-grow">
              <h3 class="font-semibold text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors leading-snug">Brushless DC Motor 2212 1000KV for Drones</h3>
              
              <div class="flex items-center gap-1.5 mt-2">
                <div class="flex items-center gap-0.5 bg-green-600 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded shadow-sm">
                  <span>4.6</span> 
                  <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24" stroke="currentColor" stroke-width="0"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </div>
                <span class="text-xs text-muted-foreground">(245 <?php _e( 'reviews', 'morki-theme' ); ?>)</span>
              </div>
              
              <div class="flex items-baseline gap-2 mt-auto pt-3">
                <span class="text-lg font-bold text-navy">₹899</span>
                <span class="text-xs text-muted-foreground line-through">₹1,299</span>
              </div>
              
              <button class="add-to-cart-btn mt-3.5 w-full bg-navy hover:bg-primary text-white font-bold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <?php _e( 'Add to Cart', 'morki-theme' ); ?>
              </button>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- ==================== PROMO BANNER SECTION ==================== -->
    <?php 
    $promo_bg = get_theme_mod( 'promo_bg_image', '' );
    if ( empty( $promo_bg ) ) {
      $promo_bg = get_template_directory_uri() . '/assets/promo-banner.jpg';
    }
    ?>
    <section class="container mx-auto px-4 py-14">
      <div class="relative rounded-3xl overflow-hidden bg-navy shadow-lg min-h-[300px] flex items-center">
        <img src="<?php echo esc_url( $promo_bg ); ?>" alt="<?php esc_attr_e( 'Megasale promo backdrop', 'morki-theme' ); ?>" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-50" />
        
        <!-- Premium dark gradient overlay -->
        <div class="absolute inset-0 gradient-promo-overlay"></div>
        
        <!-- Contents text area -->
        <div class="relative p-8 md:p-14 max-w-xl">
          <span class="inline-flex items-center gap-2 bg-primary text-white text-xs font-extrabold px-3 py-1.5 rounded-full mb-5 shadow-sm">
            <!-- Tag SVG Icon -->
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
            <?php echo esc_html( get_theme_mod( 'promo_badge', 'MEGA SALE' ) ); ?>
          </span>
          <h2 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-4 tracking-tight">
            <?php 
            $promo_headline = esc_html( get_theme_mod( 'promo_title', 'Up to 50% OFF on Robotics Kits & Components' ) );
            $promo_headline_styled = str_replace( '50% OFF', '<span class="text-primary text-transparent bg-clip-text bg-gradient-to-r from-primary to-orange-400 font-black">50% OFF</span>', $promo_headline );
            echo $promo_headline_styled;
            ?>
          </h2>
          <p class="text-white/80 mb-6 text-sm md:text-base">
            <?php _e( 'Use coupon code', 'morki-theme' ); ?> <span class="font-mono font-bold bg-white/15 text-primary border border-primary/20 px-2 py-0.5 rounded shadow-sm"><?php echo esc_html( get_theme_mod( 'promo_coupon', 'MORKI50' ) ); ?></span> <?php _e( 'at checkout. Limited stock remaining.', 'morki-theme' ); ?>
          </p>
          <a href="<?php echo esc_url( get_theme_mod( 'promo_btn_url', '#' ) ); ?>" class="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-bold px-6 py-3 rounded-full transition-all duration-300 hover:shadow-glow transform hover:-translate-y-0.5">
            <?php _e( 'Shop the Sale', 'morki-theme' ); ?> 
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
          </a>
        </div>
      </div>
    </section>

    <!-- ==================== WHY CHOOSE US ==================== -->
    <section class="container mx-auto px-4 py-10">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Feature 1 -->
        <div class="group flex items-start gap-4 p-6 rounded-2xl bg-white border border-border hover:border-primary hover:shadow-card transition-all duration-300">
          <div class="w-12 h-12 shrink-0 rounded-xl bg-primary/10 group-hover:bg-primary flex items-center justify-center transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
          </div>
          <div>
            <h3 class="font-bold text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Free Shipping', 'morki-theme' ); ?></h3>
            <p class="text-sm text-muted-foreground mt-1 leading-snug"><?php _e( 'On all orders above ₹999 across India', 'morki-theme' ); ?></p>
          </div>
        </div>

        <!-- Feature 2 -->
        <div class="group flex items-start gap-4 p-6 rounded-2xl bg-white border border-border hover:border-primary hover:shadow-card transition-all duration-300">
          <div class="w-12 h-12 shrink-0 rounded-xl bg-primary/10 group-hover:bg-primary flex items-center justify-center transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 11 11 13 15 9"></polyline></svg>
          </div>
          <div>
            <h3 class="font-bold text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Genuine Products', 'morki-theme' ); ?></h3>
            <p class="text-sm text-muted-foreground mt-1 leading-snug"><?php _e( '100% authentic components & warranty', 'morki-theme' ); ?></p>
          </div>
        </div>

        <!-- Feature 3 -->
        <div class="group flex items-start gap-4 p-6 rounded-2xl bg-white border border-border hover:border-primary hover:shadow-card transition-all duration-300">
          <div class="w-12 h-12 shrink-0 rounded-xl bg-primary/10 group-hover:bg-primary flex items-center justify-center transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
          </div>
          <div>
            <h3 class="font-bold text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Fast Delivery', 'morki-theme' ); ?></h3>
            <p class="text-sm text-muted-foreground mt-1 leading-snug"><?php _e( 'Dispatched within 24 hours nationwide', 'morki-theme' ); ?></p>
          </div>
        </div>

        <!-- Feature 4 -->
        <div class="group flex items-start gap-4 p-6 rounded-2xl bg-white border border-border hover:border-primary hover:shadow-card transition-all duration-300">
          <div class="w-12 h-12 shrink-0 rounded-xl bg-primary/10 group-hover:bg-primary flex items-center justify-center transition-colors duration-300 text-primary group-hover:text-white">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
          </div>
          <div>
            <h3 class="font-bold text-navy tracking-tight group-hover:text-primary transition-colors"><?php _e( 'Technical Support', 'morki-theme' ); ?></h3>
            <p class="text-sm text-muted-foreground mt-1 leading-snug"><?php _e( 'Expert engineers ready to help 24/7', 'morki-theme' ); ?></p>
          </div>
        </div>

      </div>
    </section>

  </main>

<?php 
get_footer(); 
?>
