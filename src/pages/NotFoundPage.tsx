import { Compass } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { usePageTitle } from "@/hooks/usePageTitle";

export default function NotFoundPage() {
  usePageTitle("Page not found");
  return (
    <section className="section-y bg-ivory">
      <div className="container-x flex flex-col items-center text-center">
        <span className="flex h-16 w-16 items-center justify-center rounded-full bg-navy text-gold"><Compass className="h-7 w-7" aria-hidden /></span>
        <p className="eyebrow mt-8">Error 404</p>
        <h1 className="mt-3 text-4xl font-extrabold sm:text-6xl">This page took <span className="accent">a wrong turn.</span></h1>
        <p className="mt-5 max-w-md text-lg text-muted">The page you are looking for doesn't exist or may have moved. Let's get you back on track.</p>
        <div className="mt-9 flex flex-col gap-3 sm:flex-row">
          <Button to="/" size="lg" arrow>Back to Home</Button>
          <Button to="/destinations" size="lg" variant="outline">Explore Destinations</Button>
        </div>
      </div>
    </section>
  );
}
