import { Button } from "@/components/ui/Button";
import { Reveal } from "@/components/ui/Reveal";
import { SmartImage } from "@/components/ui/SmartImage";
import { IMG } from "@/data/images";

export function CTABanner() {
  return (
    <section className="on-dark relative isolate overflow-hidden text-white">
      <SmartImage src={IMG.ctaCampus} alt="Sandstone arches of a historic university campus" sizes="100vw" className="absolute inset-0 -z-20" />
      <div className="absolute inset-0 -z-10 bg-navy-deep/85" />
      <div className="absolute inset-0 -z-10 bg-gradient-to-r from-navy-deep via-navy-deep/60 to-transparent" />
      <div className="container-x py-24 sm:py-28 lg:py-36">
        <Reveal className="max-w-2xl">
          <p className="eyebrow mb-5 flex items-center gap-3"><span className="h-px w-8 bg-gold" aria-hidden /> Begin today</p>
          <h2 className="text-[2.1rem] font-extrabold leading-[1.1] text-white sm:text-5xl">
            Your Dream University Is <span className="accent">Closer</span> Than You Think.
          </h2>
          <p className="mt-6 max-w-lg text-lg leading-relaxed text-white/75">Take the first step towards your international education journey.</p>
          <div className="mt-9 flex flex-col gap-3 sm:flex-row">
            <Button to="/book-consultation" variant="gold" size="lg" arrow>Book Free Consultation</Button>
            <Button to="/destinations" variant="outlineLight" size="lg">Explore Destinations</Button>
          </div>
        </Reveal>
      </div>
    </section>
  );
}
