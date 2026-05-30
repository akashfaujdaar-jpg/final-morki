import { ArrowRight, Tag } from "lucide-react";
import promo from "@/assets/promo-banner.jpg";

export function PromoBanner() {
  return (
    <section className="container mx-auto px-4 py-14">
      <div className="relative rounded-3xl overflow-hidden bg-navy">
        <img src={promo} alt="Promotional offer" loading="lazy" className="absolute inset-0 w-full h-full object-cover opacity-50" />
        <div className="absolute inset-0 bg-gradient-to-r from-navy via-navy/90 to-navy/30" />
        <div className="relative p-8 md:p-14 max-w-xl">
          <span className="inline-flex items-center gap-2 bg-primary text-primary-foreground text-xs font-bold px-3 py-1.5 rounded-full mb-5">
            <Tag className="w-3 h-3" /> MEGA SALE
          </span>
          <h2 className="text-3xl md:text-5xl font-bold text-white leading-tight mb-4">
            Up to <span className="text-primary">50% OFF</span><br />on Robotics Kits & Components
          </h2>
          <p className="text-white/75 mb-6">Use coupon code <span className="font-mono bg-white/15 text-primary px-2 py-0.5 rounded">MORKI50</span> at checkout. Limited stock.</p>
          <a href="#" className="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-primary-foreground font-semibold px-6 py-3 rounded-full transition-all hover:shadow-glow">
            Shop the Sale <ArrowRight className="w-4 h-4" />
          </a>
        </div>
      </div>
    </section>
  );
}
