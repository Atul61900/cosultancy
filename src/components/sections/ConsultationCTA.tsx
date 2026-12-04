import { CalendarCheck } from "lucide-react";
import type { ReactNode } from "react";
import { Button } from "@/components/ui/Button";
import { Reveal } from "@/components/ui/Reveal";

interface Props {
  title?: string;
  text?: ReactNode;
}

/** Reusable consultation call-to-action band used at the end of inner pages. */
export function ConsultationCTA({
  title = "Ready to take the next step?",
  text = "Speak with an education counsellor about your goals. Your first conversation is a sample free offering that can be edited.",
}: Props) {
  return (
    <section className="section-y pt-0 md:pt-0 xl:pt-0">
      <div className="container-x">
        <Reveal>
          <div className="on-dark dot-pattern relative overflow-hidden rounded-[18px] bg-gradient-to-br from-navy to-navy-deep px-7 py-12 text-white sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-12 lg:px-16 lg:py-16">
            <div className="absolute -right-16 -top-16 h-56 w-56 rounded-full border border-gold/20" aria-hidden />
            <div className="relative max-w-xl">
              <p className="eyebrow mb-4">Book a consultation</p>
              <h2 className="text-3xl font-extrabold text-white sm:text-4xl">{title}</h2>
              <p className="mt-4 leading-relaxed text-white/70">{text}</p>
            </div>
            <div className="relative mt-8 flex flex-col gap-3 sm:flex-row lg:mt-0 lg:shrink-0">
              <Button to="/book-consultation" variant="gold" size="lg" arrow>
                <CalendarCheck className="h-5 w-5" aria-hidden /> Book Free Consultation
              </Button>
              <Button to="/contact" variant="outlineLight" size="lg">Contact Us</Button>
            </div>
          </div>
        </Reveal>
      </div>
    </section>
  );
}
