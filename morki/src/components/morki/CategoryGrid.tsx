import { Cpu, Plane, Radio, Battery, Box, Bot, Wifi, Zap, Wrench, Lightbulb, Camera, Speaker } from "lucide-react";

const categories = [
  { name: "Dev Boards", icon: Cpu, count: "420+" },
  { name: "Drone Parts", icon: Plane, count: "180+" },
  { name: "Sensors", icon: Radio, count: "650+" },
  { name: "Batteries", icon: Battery, count: "210+" },
  { name: "Components", icon: Box, count: "1.2K+" },
  { name: "Robotics", icon: Bot, count: "95+" },
  { name: "IoT & WiFi", icon: Wifi, count: "320+" },
  { name: "Motors", icon: Zap, count: "240+" },
  { name: "Tools", icon: Wrench, count: "180+" },
  { name: "LEDs", icon: Lightbulb, count: "560+" },
  { name: "Cameras", icon: Camera, count: "75+" },
  { name: "Audio", icon: Speaker, count: "140+" },
];

export function CategoryGrid() {
  return (
    <section className="container mx-auto px-4 py-14">
      <div className="flex items-end justify-between mb-8">
        <div>
          <span className="text-primary text-sm font-semibold tracking-wider uppercase">Browse</span>
          <h2 className="text-3xl md:text-4xl font-bold text-navy mt-1">Shop by Category</h2>
        </div>
        <a href="#" className="text-sm font-semibold text-primary hover:underline hidden sm:inline">View all →</a>
      </div>
      <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        {categories.map((c) => (
          <a
            key={c.name}
            href="#"
            className="category-card group flex flex-col items-center text-center p-5 rounded-2xl bg-card border border-border hover:border-primary hover:shadow-card"
          >
            <div className="w-16 h-16 rounded-2xl bg-primary/10 group-hover:bg-primary flex items-center justify-center mb-3 transition-colors">
              <c.icon className="w-7 h-7 text-primary group-hover:text-primary-foreground transition-colors" />
            </div>
            <h3 className="font-semibold text-sm text-navy">{c.name}</h3>
            <p className="text-xs text-muted-foreground mt-0.5">{c.count} items</p>
          </a>
        ))}
      </div>
    </section>
  );
}
