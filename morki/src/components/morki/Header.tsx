import { useEffect, useState } from "react";
import { Search, ShoppingCart, User, Heart, Zap, Menu } from "lucide-react";

export function Header() {
  const [scrolled, setScrolled] = useState(false);
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 20);
    window.addEventListener("scroll", onScroll);
    return () => window.removeEventListener("scroll", onScroll);
  }, []);

  return (
    <div className={`sticky top-0 z-50 bg-background transition-shadow ${scrolled ? "shadow-md" : "border-b border-border"}`}>
      <div className="container mx-auto px-4 py-4 flex items-center gap-4 lg:gap-8">
        <a href="/" className="flex items-center gap-2 shrink-0">
          <div className="w-10 h-10 rounded-xl bg-navy flex items-center justify-center">
            <Zap className="w-5 h-5 text-primary" fill="currentColor" />
          </div>
          <div className="leading-tight">
            <div className="font-display font-bold text-lg text-navy">Morki</div>
            <div className="text-[10px] text-muted-foreground tracking-widest uppercase -mt-0.5">Electronics</div>
          </div>
        </a>

        <div className="flex-1 hidden md:flex items-center bg-secondary rounded-full overflow-hidden border border-transparent focus-within:border-primary transition-colors">
          <input
            type="text"
            placeholder="Search for Arduino, sensors, motors, drone parts..."
            className="flex-1 bg-transparent px-5 py-3 text-sm outline-none placeholder:text-muted-foreground"
          />
          <button className="bg-primary hover:bg-primary/90 text-primary-foreground px-6 py-3 flex items-center gap-2 text-sm font-medium transition-colors">
            <Search className="w-4 h-4" /> <span className="hidden lg:inline">Search</span>
          </button>
        </div>

        <div className="flex items-center gap-1 ml-auto">
          <button className="md:hidden p-2 rounded-lg hover:bg-secondary"><Search className="w-5 h-5" /></button>
          <button className="hidden sm:flex p-2 rounded-lg hover:bg-secondary"><Heart className="w-5 h-5" /></button>
          <button className="p-2 rounded-lg hover:bg-secondary"><User className="w-5 h-5" /></button>
          <button className="relative p-2 rounded-lg hover:bg-secondary">
            <ShoppingCart className="w-5 h-5" />
            <span className="absolute -top-0.5 -right-0.5 bg-primary text-primary-foreground text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">3</span>
          </button>
          <button className="lg:hidden p-2 rounded-lg hover:bg-secondary"><Menu className="w-5 h-5" /></button>
        </div>
      </div>
    </div>
  );
}
