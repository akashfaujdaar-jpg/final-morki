import { Star, ShoppingCart, Heart } from "lucide-react";

const products = [
  { name: "Arduino UNO R4 WiFi Development Board", price: 2499, mrp: 3299, rating: 4.8, reviews: 412, badge: "-24%", img: "https://images.unsplash.com/photo-1553406830-ef2513450d76?w=500&q=80" },
  { name: "Raspberry Pi 5 8GB Single Board Computer", price: 8999, mrp: 10999, rating: 4.9, reviews: 287, badge: "HOT", img: "https://images.unsplash.com/photo-1601132359864-c974e79890ac?w=500&q=80" },
  { name: "ESP32 DevKit V1 WiFi + Bluetooth Module", price: 449, mrp: 699, rating: 4.7, reviews: 1024, badge: "-36%", img: "https://images.unsplash.com/photo-1518770660439-4636190af475?w=500&q=80" },
  { name: "MG996R Metal Gear Servo Motor 360°", price: 349, mrp: 599, rating: 4.6, reviews: 532, badge: "-42%", img: "https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?w=500&q=80" },
  { name: "Ultrasonic Sensor HC-SR04 Distance Module", price: 89, mrp: 149, rating: 4.5, reviews: 2103, badge: "-40%", img: "https://images.unsplash.com/photo-1635602739175-bab409a6e94c?w=500&q=80" },
  { name: "LiPo Battery 2200mAh 11.1V 3S 30C", price: 1299, mrp: 1799, rating: 4.7, reviews: 198, badge: "-28%", img: "https://images.unsplash.com/photo-1620283085439-39620a1e21c4?w=500&q=80" },
  { name: "4WD Smart Robot Car Chassis Kit", price: 1599, mrp: 2299, rating: 4.8, reviews: 367, badge: "NEW", img: "https://images.unsplash.com/photo-1589254065878-42c9da997008?w=500&q=80" },
  { name: "Brushless DC Motor 2212 1000KV for Drones", price: 899, mrp: 1299, rating: 4.6, reviews: 245, badge: "-31%", img: "https://images.unsplash.com/photo-1473968512647-3e447244af8f?w=500&q=80" },
];

export function FeaturedProducts() {
  return (
    <section className="bg-surface py-16">
      <div className="container mx-auto px-4">
        <div className="flex items-end justify-between mb-8">
          <div>
            <span className="text-primary text-sm font-semibold tracking-wider uppercase">Trending</span>
            <h2 className="text-3xl md:text-4xl font-bold text-navy mt-1">Featured Products</h2>
          </div>
          <a href="#" className="text-sm font-semibold text-primary hover:underline">View all →</a>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
          {products.map((p) => (
            <article key={p.name} className="product-card group bg-card rounded-2xl border border-border overflow-hidden shadow-card">
              <div className="relative aspect-square bg-secondary overflow-hidden">
                <img src={p.img} alt={p.name} loading="lazy" className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                <span className="absolute top-3 left-3 bg-primary text-primary-foreground text-[10px] font-bold px-2.5 py-1 rounded-full">{p.badge}</span>
                <button className="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all hover:bg-primary hover:text-white">
                  <Heart className="w-4 h-4" />
                </button>
              </div>
              <div className="p-4">
                <h3 className="font-medium text-sm text-navy line-clamp-2 min-h-[40px] group-hover:text-primary transition-colors">{p.name}</h3>
                <div className="flex items-center gap-1.5 mt-2">
                  <div className="flex items-center gap-0.5 bg-green-600 text-white text-[11px] font-bold px-1.5 py-0.5 rounded">
                    {p.rating} <Star className="w-2.5 h-2.5 fill-current" />
                  </div>
                  <span className="text-xs text-muted-foreground">({p.reviews})</span>
                </div>
                <div className="flex items-baseline gap-2 mt-3">
                  <span className="text-lg font-bold text-navy">₹{p.price.toLocaleString()}</span>
                  <span className="text-xs text-muted-foreground line-through">₹{p.mrp.toLocaleString()}</span>
                </div>
                <button className="mt-3 w-full bg-navy hover:bg-primary text-white font-semibold text-sm py-2.5 rounded-lg flex items-center justify-center gap-2 transition-colors">
                  <ShoppingCart className="w-4 h-4" /> Add to Cart
                </button>
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}
