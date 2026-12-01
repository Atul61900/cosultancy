import { useMemo } from "react";
import { Clock, Mail, MapPin, Phone } from "lucide-react";
import { PageHeader } from "@/components/ui/PageHeader";
import { Reveal } from "@/components/ui/Reveal";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { Accordion } from "@/components/ui/Accordion";
import { ContactForm } from "@/components/forms/ContactForm";
import { CONTACT_FAQS } from "@/data/content";
import { OFFICE_LOCATION } from "@/data/brand";
import { IMG } from "@/data/images";
import { useApiData } from "@/hooks/useApiData";
import { usePageTitle } from "@/hooks/usePageTitle";
import { useSite } from "@/hooks/useSite";
import type { FaqItem } from "@/types";

export default function ContactPage() {
  usePageTitle("Contact");
  const site = useSite();
  const { data: faqs } = useApiData<FaqItem[]>("/faqs", CONTACT_FAQS);
  const contactFaqs = useMemo(() => {
    const questions = CONTACT_FAQS.map((f) => f.q);
    const selected = questions.map((q) => faqs.find((f) => f.q === q)).filter(Boolean) as FaqItem[];
    const included = new Set(selected.map((f) => f.q));

    return [...selected, ...faqs.filter((f) => f.category === "Consultation" && !included.has(f.q))];
  }, [faqs]);
  const cards = [
    { icon: MapPin, title: "Office", lines: [site.address, ...(site.addressNote ? [`(${site.addressNote})`] : [])].filter(Boolean) as string[] },
    { icon: Phone, title: "Phone", lines: [site.phone, site.mobile].filter(Boolean) as string[] },
    { icon: Mail, title: "Email", lines: [site.email].filter(Boolean) as string[] },
    { icon: Clock, title: "Business hours", lines: site.hours.map((h) => `${h.days}: ${h.time}`) },
  ];
  return (
    <>
      <PageHeader tall eyebrow="Contact us" title={<>We'd Love to <span className="accent">Hear</span> From You.</>} description="Questions about studying abroad? Visit our Kathmandu office, call, or send us a message." image={IMG.contactHero} imageAlt="Boudhanath Stupa with prayer flags in Kathmandu" crumbs={[{ label: "Home", to: "/" }, { label: "Contact" }]} />

      <section className="relative bg-ivory pb-4">
        <div className="container-x">
          <ul className="relative z-10 -mt-12 grid gap-px overflow-hidden rounded-[14px] border border-line bg-line shadow-lift sm:grid-cols-2 lg:grid-cols-4">
            {cards.map((c) => (
              <li key={c.title} className="bg-white p-6 sm:p-7">
                <c.icon className="h-6 w-6 text-gold-dark" aria-hidden />
                <h2 className="mt-4 text-base font-extrabold">{c.title}</h2>
                <div className="mt-2 space-y-0.5 text-[15px] leading-relaxed text-muted">{c.lines.map((l) => <p key={l} className="break-words">{l}</p>)}</div>
                {c.title === "Office" && (
                  <a href={OFFICE_LOCATION.listingUrl} target="_blank" rel="noopener noreferrer" className="mt-2 inline-block text-[12px] font-bold text-navy underline underline-offset-2">
                    View on map
                  </a>
                )}
              </li>
            ))}
          </ul>
          <div className="mt-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-[13px] text-muted">
            {site.website && <span>Website: <a className="font-bold text-navy underline underline-offset-2" href={`https://${site.website.replace(/^https?:\/\//, "")}`} target="_blank" rel="noopener noreferrer">{site.website}</a></span>}
            {site.openingStatus && <span><span className="font-bold text-green-700">●</span> {site.openingStatus}</span>}
            {site.ratingLabel && <span>{site.ratingLabel}</span>}
          </div>
        </div>

        <div className="container-x section-y grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
          <Reveal><ContactForm /></Reveal>
          <Reveal delay={0.1} className="flex flex-col">
            <div className="relative min-h-[360px] flex-1 overflow-hidden rounded-[18px] border border-line bg-mist shadow-card">
              <iframe
                title={`Map showing the ${site.name} office${site.address ? ` at ${site.address}` : ""}`}
                src={OFFICE_LOCATION.embedUrl}
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
                allowFullScreen
                className="absolute inset-0 h-full w-full border-0"
              />
            </div>
            <div className="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
              {site.address && (
                <span className="inline-flex items-center gap-1.5">
                  <MapPin className="h-3.5 w-3.5 shrink-0 text-gold-dark" aria-hidden />
                  {site.address}
                </span>
              )}
              <a href={OFFICE_LOCATION.listingUrl} target="_blank" rel="noopener noreferrer" className="font-bold text-navy underline underline-offset-2">
                Open in Google Maps
              </a>
              <a href={OFFICE_LOCATION.directionsUrl} target="_blank" rel="noopener noreferrer" className="font-bold text-navy underline underline-offset-2">
                Get directions
              </a>
            </div>
          </Reveal>
        </div>
      </section>

      <section className="section-y bg-white">
        <div className="container-x grid gap-12 lg:grid-cols-[0.7fr_1.3fr] lg:gap-20">
          <SectionHeading eyebrow="Quick answers" title={<>Before you <span className="accent">write</span></>} subtitle="A few of the questions we hear most often." />
          <Reveal><Accordion items={contactFaqs} /></Reveal>
        </div>
      </section>
    </>
  );
}
