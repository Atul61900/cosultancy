import { Clock, Mail, MessageCircle, Phone, UserCheck } from "lucide-react";
import { BookingGate } from "@/components/forms/BookingGate";
import { SmartImage } from "@/components/ui/SmartImage";
import { Reveal } from "@/components/ui/Reveal";
import { useSite } from "@/hooks/useSite";
import { IMG } from "@/data/images";
import { usePageTitle } from "@/hooks/usePageTitle";

const POINTS = [
  { icon: MessageCircle, title: "Free initial counselling", text: "A sample offering, editable. Your first conversation carries no obligation." },
  { icon: UserCheck, title: "Professional guidance", text: "Speak with trained counsellors who know the application journey well." },
  { icon: Clock, title: "Personalized discussion", text: "We focus on your background, goals, budget and timeline." },
];

export default function BookingPage() {
  usePageTitle("Book a Consultation");
  const site = useSite();
  return (
    <section className="bg-ivory">
      <div className="container-x grid gap-12 py-14 sm:py-20 lg:grid-cols-[0.95fr_1.05fr] lg:gap-16 lg:py-24 xl:gap-24">
        <div>
          <Reveal>
            <p className="eyebrow mb-5 flex items-center gap-3"><span className="h-px w-8 bg-gold" aria-hidden /> Book a consultation</p>
            <h1 className="text-[2.2rem] font-extrabold leading-[1.08] sm:text-5xl">Let's Plan Your <span className="accent accent-mark">Future</span> Together.</h1>
            <p className="mt-6 max-w-lg text-lg leading-relaxed text-muted">Speak with our education counsellors and take the next step towards your international education journey.</p>
          </Reveal>

          <ul className="mt-10 space-y-6">
            {POINTS.map((p, i) => (
              <Reveal key={p.title} delay={0.1 + i * 0.08}>
                <li className="flex gap-4">
                  <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-[10px] bg-navy text-gold"><p.icon className="h-5 w-5" aria-hidden /></span>
                  <div><h2 className="text-lg font-extrabold">{p.title}</h2><p className="mt-1 text-[15px] leading-relaxed text-muted">{p.text}</p></div>
                </li>
              </Reveal>
            ))}
          </ul>

          <Reveal className="mt-12 hidden lg:block">
            <SmartImage src={IMG.counsellor} alt="A counsellor speaking with a student at a desk" className="aspect-[16/10] rounded-[18px] shadow-lift" sizes="45vw" />
          </Reveal>

          <Reveal className="mt-10 grid gap-5 border-t border-line pt-8 sm:grid-cols-2">
            <div className="flex gap-3"><Phone className="mt-1 h-5 w-5 shrink-0 text-gold-dark" aria-hidden /><div><p className="text-xs font-bold uppercase tracking-wider text-muted">Phone</p><p className="font-bold text-navy">{site.phone}</p></div></div>
            <div className="flex gap-3"><Mail className="mt-1 h-5 w-5 shrink-0 text-gold-dark" aria-hidden /><div className="min-w-0"><p className="text-xs font-bold uppercase tracking-wider text-muted">Email</p><p className="break-all font-bold text-navy">{site.email}</p></div></div>
          </Reveal>
        </div>

        <Reveal y={32}>
          <BookingGate />
        </Reveal>
      </div>
    </section>
  );
}
