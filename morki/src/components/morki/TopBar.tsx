import { Phone, Mail, Truck, Package, User, Heart } from "lucide-react";

export function TopBar() {
  return (
    <div className="bg-navy text-navy-foreground text-xs">
      <div className="container mx-auto px-4 flex items-center justify-between h-9">
        <div className="flex items-center gap-5">
          <a href="tel:+911234567890" className="flex items-center gap-1.5 hover:text-primary transition-colors">
            <Phone className="w-3 h-3" /> +91 12345 67890
          </a>
          <a href="mailto:support@morki.in" className="hidden sm:flex items-center gap-1.5 hover:text-primary transition-colors">
            <Mail className="w-3 h-3" /> support@morki.in
          </a>
          <span className="hidden md:flex items-center gap-1.5 text-primary">
            <Truck className="w-3 h-3" /> Free shipping on orders over ₹999
          </span>
        </div>
        <div className="flex items-center gap-5">
          <a href="#" className="hidden sm:flex items-center gap-1.5 hover:text-primary transition-colors">
            <Package className="w-3 h-3" /> Track Order
          </a>
          <a href="#" className="flex items-center gap-1.5 hover:text-primary transition-colors">
            <User className="w-3 h-3" /> Account
          </a>
          <a href="#" className="hidden sm:flex items-center gap-1.5 hover:text-primary transition-colors">
            <Heart className="w-3 h-3" /> Wishlist
          </a>
        </div>
      </div>
    </div>
  );
}
