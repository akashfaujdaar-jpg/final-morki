import { createFileRoute } from "@tanstack/react-router";
import { TopBar } from "@/components/morki/TopBar";
import { Header } from "@/components/morki/Header";
import { NavMenu } from "@/components/morki/NavMenu";
import { Hero } from "@/components/morki/Hero";
import { CategoryGrid } from "@/components/morki/CategoryGrid";
import { FeaturedProducts } from "@/components/morki/FeaturedProducts";
import { PromoBanner } from "@/components/morki/PromoBanner";
import { WhyChooseUs } from "@/components/morki/WhyChooseUs";
import { Footer } from "@/components/morki/Footer";

export const Route = createFileRoute("/")({
  component: Index,
  head: () => ({
    meta: [
      { title: "Morki Electronics — Components, Robotics & Drone Parts in India" },
      { name: "description", content: "Shop genuine electronics components, Arduino, Raspberry Pi, sensors, motors, drone parts and robotics kits. Free shipping over ₹999." },
    ],
  }),
});

function Index() {
  return (
    <div className="min-h-screen bg-background">
      <TopBar />
      <Header />
      <NavMenu />
      <main>
        <Hero />
        <CategoryGrid />
        <FeaturedProducts />
        <PromoBanner />
        <WhyChooseUs />
      </main>
      <Footer />
    </div>
  );
}
