import { Zap, Facebook, Twitter, Instagram, Youtube, Linkedin, MapPin, Phone, Mail } from "lucide-react";

export function Footer() {
  return (
    <footer className="bg-navy text-navy-foreground mt-10">
      <div className="container mx-auto px-4 py-14">
        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-10">
          <div className="col-span-2">
            <div className="flex items-center gap-2 mb-4">
              <div className="w-10 h-10 rounded-xl bg-primary flex items-center justify-center">
                <Zap className="w-5 h-5 text-white" fill="currentColor" />
              </div>
              <div>
                <div className="font-display font-bold text-lg">Morki Electronics</div>
                <div className="text-[10px] text-white/50 tracking-widest uppercase">Innovate. Build. Inspire.</div>
              </div>
            </div>
            <p className="text-sm text-white/65 max-w-sm mb-5">India's trusted destination for electronics components, robotics kits, and maker supplies. Quality you can build on.</p>
            <ul className="space-y-2 text-sm text-white/75">
              <li className="flex items-center gap-2"><MapPin className="w-4 h-4 text-primary" /> Bengaluru, Karnataka, India</li>
              <li className="flex items-center gap-2"><Phone className="w-4 h-4 text-primary" /> +91 12345 67890</li>
              <li className="flex items-center gap-2"><Mail className="w-4 h-4 text-primary" /> support@morki.in</li>
            </ul>
          </div>

          <div>
            <h4 className="font-semibold mb-4 text-white">Categories</h4>
            <ul className="space-y-2.5 text-sm text-white/65">
              {["Dev Boards", "Sensors", "Robotics Kits", "Drone Parts", "Batteries", "Tools"].map((i) => (
                <li key={i}><a href="#" className="hover:text-primary transition-colors">{i}</a></li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="font-semibold mb-4 text-white">Support</h4>
            <ul className="space-y-2.5 text-sm text-white/65">
              {["Track Order", "Returns", "Shipping Info", "Bulk Enquiry", "FAQs", "Contact Us"].map((i) => (
                <li key={i}><a href="#" className="hover:text-primary transition-colors">{i}</a></li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="font-semibold mb-4 text-white">Newsletter</h4>
            <p className="text-sm text-white/65 mb-4">Get the latest products, deals & maker tips.</p>
            <form className="flex flex-col gap-2 mb-5">
              <input type="email" placeholder="Your email" className="bg-white/10 border border-white/15 rounded-lg px-4 py-2.5 text-sm placeholder:text-white/40 focus:outline-none focus:border-primary" />
              <button className="bg-primary hover:bg-primary/90 text-primary-foreground font-semibold text-sm py-2.5 rounded-lg transition-colors">Subscribe</button>
            </form>
            <div className="flex gap-2">
              {[Facebook, Twitter, Instagram, Youtube, Linkedin].map((Icon, i) => (
                <a key={i} href="#" className="w-9 h-9 rounded-lg bg-white/10 hover:bg-primary flex items-center justify-center transition-colors">
                  <Icon className="w-4 h-4" />
                </a>
              ))}
            </div>
          </div>
        </div>
      </div>
      <div className="border-t border-white/10">
        <div className="container mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/50">
          <p>© 2026 Morki Electronics. All rights reserved.</p>
          <div className="flex gap-5">
            <a href="#" className="hover:text-primary transition-colors">Privacy</a>
            <a href="#" className="hover:text-primary transition-colors">Terms</a>
            <a href="#" className="hover:text-primary transition-colors">Cookies</a>
          </div>
        </div>
      </div>
    </footer>
  );
}
