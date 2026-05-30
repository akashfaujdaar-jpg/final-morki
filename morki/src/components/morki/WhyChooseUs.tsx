import { Truck, ShieldCheck, Rocket, Headphones } from "lucide-react";

const features = [
  { icon: Truck, title: "Free Shipping", desc: "On all orders above ₹999 across India" },
  { icon: ShieldCheck, title: "Genuine Products", desc: "100% authentic components & warranty" },
  { icon: Rocket, title: "Fast Delivery", desc: "Dispatched within 24 hours nationwide" },
  { icon: Headphones, title: "Technical Support", desc: "Expert engineers ready to help 24/7" },
];

export function WhyChooseUs() {
  return (
    <section className="container mx-auto px-4 py-14">
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {features.map((f) => (
          <div key={f.title} className="group flex items-start gap-4 p-6 rounded-2xl bg-card border border-border hover:border-primary hover:shadow-card transition-all">
            <div className="w-12 h-12 shrink-0 rounded-xl bg-primary/10 group-hover:bg-primary flex items-center justify-center transition-colors">
              <f.icon className="w-6 h-6 text-primary group-hover:text-primary-foreground transition-colors" />
            </div>
            <div>
              <h3 className="font-bold text-navy">{f.title}</h3>
              <p className="text-sm text-muted-foreground mt-1">{f.desc}</p>
            </div>
          </div>
        ))}
      </div>
    </section>
  );
}
