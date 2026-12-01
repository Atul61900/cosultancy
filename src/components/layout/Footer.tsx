import { Link } from "react-router-dom";
import { Clock, Mail, MapPin, Phone } from "lucide-react";
import { Logo } from "@/components/ui/Logo";
import { SOCIAL_ICONS } from "@/components/ui/SocialIcons";
import { OFFICE_LOCATION } from "@/data/brand";
import { DESTINATIONS } from "@/data/destinations";
import { useApiData } from "@/hooks/useApiData";
import { useSite } from "@/hooks/useSite";
import type { Destination } from "@/types";

const QUICK = [
  { label: "Home", to: "/" },
  { label: "Destination Explorer", to: "/explorer" },
  { label: "About Us", to: "/about" },
  { label: "Services", to: "/services" },
  { label: "Universities", to: "/universities" },
  { label: "Saved Universities", to: "/shortlist" },
  { label: "Study Destination Finder", to: "/study-destination-finder" },
  { label: "Study Cost Calculator", to: "/study-cost-calculator" },
  { label: "Document Checklist", to: "/document-checklist" },
  { label: "Scholarship Finder", to: "/scholarship-finder" },
  { label: "Courses", to: "/courses" },
  { label: "FAQ", to: "/faq" },
  { label: "Contact", to: "/contact" },
];
const SHORT: Record<string, string> = { uk: "UK", usa: "USA" };

const heading = "mb-6 text-xs font-bold uppercase tracking-[0.2em] text-gold";
const link = "text-[15px] text-white/70 transition-colors hover:text-white";

export function Footer() {
  const site = useSite();
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);

  return (
    <footer className="on-dark bg-navy-deep text-white">
      <div className="container-x grid gap-12 pb-12 pt-16 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.4fr] lg:gap-14 lg:pt-20">
        <div>
          <Logo light />
          <p className="mt-6 max-w-sm text-[15px] leading-relaxed text-white/65">{site.description}</p>
          <ul className="mt-7 flex gap-3">
            {site.social.map((s) => (
              <li key={s.label}>
                <a href={s.href} aria-label={s.label} className="flex h-10 w-10 items-center justify-center rounded-[10px] border border-white/15 text-white/80 transition-all hover:-translate-y-0.5 hover:border-gold hover:text-gold">
                  {SOCIAL_ICONS[s.label]}
                </a>
              </li>
            ))}
          </ul>
        </div>

        <nav aria-label="Quick links">
          <h2 className={heading}>Quick Links</h2>
          <ul className="space-y-3">
            {QUICK.map((l) => (
              <li key={l.to}>
                <Link to={l.to} className={link}>{l.label}</Link>
              </li>
            ))}
          </ul>
        </nav>

        <nav aria-label="Study destinations">
          <h2 className={heading}>Study Destinations</h2>
          <ul className="space-y-3">
            {destinations.map((d) => (
              <li key={d.slug}>
                <Link to={`/destinations/${d.slug}`} className={link}>{SHORT[d.slug] ?? d.name}</Link>
              </li>
            ))}
          </ul>
        </nav>

        <div>
          <h2 className={heading}>Contact</h2>
          <ul className="space-y-4 text-[15px] text-white/70">
            <li className="flex gap-3"><MapPin className="mt-1 h-4 w-4 shrink-0 text-gold" aria-hidden /><span><a href={OFFICE_LOCATION.listingUrl} target="_blank" rel="noopener noreferrer" className="underline-offset-2 hover:text-white hover:underline">{site.address}</a>{site.addressNote && <><br /><span className="text-xs text-white/40">({site.addressNote})</span></>}</span></li>
            <li className="flex gap-3"><Phone className="mt-1 h-4 w-4 shrink-0 text-gold" aria-hidden /><span>{site.phone}</span></li>
            <li className="flex gap-3"><Mail className="mt-1 h-4 w-4 shrink-0 text-gold" aria-hidden /><span className="break-all">{site.email}</span></li>
            {site.website && <li className="flex gap-3"><Clock className="mt-1 h-4 w-4 shrink-0 text-gold" aria-hidden /><a className="break-all hover:text-white" href={`https://${site.website.replace(/^https?:\/\//, "")}`} target="_blank" rel="noopener noreferrer">{site.website}</a></li>}
            {site.hours[0] && <li className="flex gap-3"><Clock className="mt-1 h-4 w-4 shrink-0 text-gold" aria-hidden /><span>{site.hours[0].days}<br />{site.hours[0].time}</span></li>}
            {site.openingStatus && <li className="text-xs text-white/50">{site.openingStatus}</li>}
            {site.ratingLabel && <li className="text-xs text-white/50">{site.ratingLabel}</li>}
          </ul>
        </div>
      </div>

      <div className="border-t border-white/10">
        <div className="container-x flex flex-col items-start justify-between gap-3 py-6 text-sm text-white/50 sm:flex-row sm:items-center">
          <p>© {new Date().getFullYear()} {site.name}. All rights reserved.</p>
          <div className="flex gap-6">
            <Link to="/privacy-policy" className="hover:text-white">Privacy Policy</Link>
            <Link to="/terms-and-conditions" className="hover:text-white">Terms &amp; Conditions</Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
