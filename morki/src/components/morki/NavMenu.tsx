import { ChevronDown, Cpu, Radio, Battery, Wrench, Box, Wifi, Zap, Plane } from "lucide-react";

const navItems = ["Home", "Shop", "Brands", "Bulk Enquiry", "New Arrivals", "Blogs", "Contact"];

const megaCats = [
  { name: "Development Boards", icon: Cpu },
  { name: "Sensors", icon: Radio },
  { name: "Batteries & Power", icon: Battery },
  { name: "Tools & Accessories", icon: Wrench },
  { name: "Electronic Components", icon: Box },
  { name: "IoT & Wireless", icon: Wifi },
  { name: "Motors & Drivers", icon: Zap },
  { name: "Drone Parts", icon: Plane },
];

export function NavMenu() {
  return (
    <nav className="hidden lg:block bg-background border-b border-border">
      <div className="container mx-auto px-4">
        <ul className="flex items-center gap-1">
          {navItems.map((item) => (
            <li key={item} className="group relative">
              <a
                href="#"
                className="flex items-center gap-1 px-5 py-4 text-sm font-medium text-navy hover:text-primary transition-colors"
              >
                {item}
                {item === "Shop" && <ChevronDown className="w-3.5 h-3.5" />}
              </a>
              {item === "Shop" && (
                <div className="absolute top-full left-0 w-[640px] bg-card border border-border rounded-b-xl shadow-card-hover opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all p-6 z-50">
                  <div className="grid grid-cols-2 gap-2">
                    {megaCats.map((c) => (
                      <a key={c.name} href="#" className="flex items-center gap-3 p-3 rounded-lg hover:bg-secondary transition-colors group/item">
                        <div className="w-9 h-9 rounded-lg bg-secondary group-hover/item:bg-primary group-hover/item:text-primary-foreground flex items-center justify-center transition-colors">
                          <c.icon className="w-4 h-4" />
                        </div>
                        <span className="text-sm font-medium">{c.name}</span>
                      </a>
                    ))}
                  </div>
                </div>
              )}
            </li>
          ))}
          <li className="ml-auto">
            <a href="#" className="flex items-center gap-2 px-4 py-1.5 text-sm font-semibold text-primary border border-primary rounded-full hover:bg-primary hover:text-primary-foreground transition-colors">
              Sale 50% OFF
            </a>
          </li>
        </ul>
      </div>
    </nav>
  );
}
