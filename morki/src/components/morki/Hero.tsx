import { ArrowRight, Cpu, Plane, Radio, Battery, Box, Bot, Wifi, Zap, Wrench, ChevronRight } from "lucide-react";
import heroImg from "@/assets/hero-electronics.jpg";

const categories = [
  { name: "Development Boards", icon: Cpu },
  { name: "Drone Parts", icon: Plane },
  { name: "Sensors", icon: Radio },
  { name: "Batteries & Power", icon: Battery },
  { name: "Electronic Components", icon: Box },
  { name: "Robotics Kits", icon: Bot },
  { name: "IoT & Wireless", icon: Wifi },
  { name: "Motors & Drivers", icon: Zap },
  { name: "Tools & Accessories", icon: Wrench },
];

export function Hero() {
  return (
    <section className="container mx-auto px-4 py-6">
      <div className="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-4">
        <aside className="bg-navy rounded-2xl overflow-hidden hidden lg:block">
          <div className="px-5 py-4 border-b border-white/10">
            <h3 className="text-navy-foreground font-semibold text-sm tracking-wide uppercase">All Categories</h3>
          </div>
          <ul className="py-2">
            {categories.map((c) => (
              <li key={c.name}>
                <a href="#" className="sidebar-item flex items-center gap-3 px-5 py-3 text-navy-foreground text-sm group">
                  <c.icon className="w-4 h-4 text-primary group-hover:text-white transition-colors" />
                  <span className="flex-1">{c.name}</span>
                  <ChevronRight className="w-3.5 h-3.5 opacity-50" />
                </a>
              </li>
            ))}
          </ul>
        </aside>

        <div className="relative rounded-2xl overflow-hidden bg-navy min-h-[420px] lg:min-h-[480px]">
          <img
            src={heroImg}
            alt="Electronics components"
            width={1920}
            height={1080}
            className="absolute inset-0 w-full h-full object-cover opacity-70"
          />
          <div className="absolute inset-0 bg-gradient-to-r from-navy via-navy/80 to-transparent" />
          <div className="relative h-full flex items-center p-8 lg:p-14 max-w-2xl">
            <div className="animate-fade-in">
              <span className="inline-flex items-center gap-2 bg-primary/15 text-primary text-xs font-semibold px-3 py-1.5 rounded-full mb-5">
                <span className="w-1.5 h-1.5 rounded-full bg-primary animate-pulse" /> NEW COLLECTION 2026
              </span>
              <h1 className="text-3xl md:text-5xl lg:text-6xl font-bold text-white leading-[1.05] mb-5">
                Unleashing Potential in <span className="text-primary">Electronics</span> Innovation
              </h1>
              <p className="text-white/70 text-base md:text-lg mb-8 max-w-lg">
                From dev boards to drone parts — discover thousands of genuine components for makers, engineers and innovators.
              </p>
              <div className="flex flex-wrap gap-3">
                <a href="#" className="inline-flex items-center gap-2 bg-primary hover:bg-primary/90 text-primary-foreground font-semibold px-6 py-3 rounded-full transition-all hover:shadow-glow">
                  Shop Now <ArrowRight className="w-4 h-4" />
                </a>
                <a href="#" className="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur text-white font-semibold px-6 py-3 rounded-full border border-white/20 transition-colors">
                  Explore Categories
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
