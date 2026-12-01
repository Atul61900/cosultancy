import { useMemo, useState } from "react";
import { Link, NavLink } from "react-router-dom";
import { AnimatePresence, motion } from "framer-motion";
import { CalendarDays, ChevronDown, LayoutDashboard, LogOut, UserRound } from "lucide-react";
import { Logo } from "@/components/ui/Logo";
import { Button } from "@/components/ui/Button";
import { Flag } from "@/components/ui/Flag";
import { DESTINATIONS } from "@/data/destinations";
import { SERVICES, SERVICE_NAV } from "@/data/content";
import { useApiData } from "@/hooks/useApiData";
import { useAuth } from "@/hooks/useAuth";
import { useBodyLock } from "@/hooks/useBodyLock";
import type { Destination, NavItem, Service } from "@/types";
import { cn } from "@/utils/cn";
import { Hamburger } from "./Hamburger";

const row = "flex min-h-[52px] w-full items-center justify-between border-b border-line text-[1.05rem] font-bold text-navy";

function Group({ label, children }: { label: string; children: React.ReactNode }) {
  const [open, setOpen] = useState(false);
  return (
    <div>
      <button type="button" className={row} aria-expanded={open} onClick={() => setOpen((o) => !o)}>
        {label}
        <ChevronDown className={cn("h-5 w-5 text-muted transition-transform duration-300", open && "rotate-180")} aria-hidden />
      </button>
      <AnimatePresence initial={false}>
        {open && (
          <motion.div initial={{ height: 0, opacity: 0 }} animate={{ height: "auto", opacity: 1 }} exit={{ height: 0, opacity: 0 }} transition={{ duration: 0.3 }} className="overflow-hidden">
            <div className="py-2 pl-1">{children}</div>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
}

interface MobileNavProps {
  open: boolean;
  onClose: () => void;
  onLogout: () => Promise<void>;
}

export function MobileNav({ open, onClose, onLogout }: MobileNavProps) {
  useBodyLock(open);
  const { user, initializing } = useAuth();
  const { data: destinations } = useApiData<Destination[]>("/destinations", DESTINATIONS);
  const { data: services } = useApiData<Service[]>("/services", SERVICES);
  const serviceLinks = useMemo<NavItem[]>(() => {
    const links = [...SERVICE_NAV];
    const known = new Set(links.map((link) => link.to));

    for (const service of services) {
      const to = `/services#${service.slug}`;
      if (!known.has(to)) links.push({ label: service.title, to });
    }

    return links;
  }, [services]);
  const sub = "flex min-h-[44px] items-center gap-3 rounded-lg px-2 text-[15px] font-semibold text-ink/85 hover:bg-mist";

  return (
    <AnimatePresence>
      {open && (
        <div className="fixed inset-0 z-[60] xl:hidden">
          <motion.div className="absolute inset-0 bg-navy-deep/60 backdrop-blur-sm" initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} onClick={onClose} />
          <motion.aside
            aria-label="Mobile navigation"
            className="absolute inset-y-0 right-0 flex w-[90%] max-w-[400px] flex-col bg-ivory shadow-lift"
            initial={{ x: "100%" }}
            animate={{ x: 0 }}
            exit={{ x: "100%" }}
            transition={{ duration: 0.4, ease: [0.22, 1, 0.36, 1] }}
          >
            <div className="flex h-[76px] shrink-0 items-center justify-between border-b border-line px-5">
              <Logo compact />
              <Hamburger open onClick={onClose} />
            </div>
            <nav className="flex-1 overflow-y-auto px-5 pb-6 pt-2" onClick={(e) => (e.target as HTMLElement).closest("a") && onClose()}>
              <NavLink to="/" end className={row}>Home</NavLink>
              <Group label="Study Destinations">
                <ul className="grid grid-cols-1 gap-0.5">
                  {destinations.map((d) => (
                    <li key={d.slug}>
                      <Link to={`/destinations/${d.slug}`} className={sub}>
                        <Flag code={d.code} size="md" /> {d.name}
                      </Link>
                    </li>
                  ))}
                  <li>
                    <Link to="/destinations" className={cn(sub, "font-bold text-gold-dark")}>View all destinations</Link>
                  </li>
                </ul>
              </Group>
              <NavLink to="/universities" className={row}>Universities</NavLink>
              <NavLink to="/courses" className={row}>Courses</NavLink>
              <Group label="Services">
                <ul>
                  {serviceLinks.map((s) => (
                    <li key={s.to}>
                      <Link to={s.to} className={sub}>{s.label}</Link>
                    </li>
                  ))}
                </ul>
              </Group>
              <NavLink to="/about" className={row}>About Us</NavLink>
              <NavLink to="/contact" className={row}>Contact</NavLink>
              <NavLink to="/faq" className={row}>FAQ</NavLink>
            </nav>
            <div className="shrink-0 space-y-3 border-t border-line bg-white p-5">
              {initializing ? (
                <span className="block h-14 w-full animate-pulse rounded-[10px] bg-navy/5" aria-hidden />
              ) : user?.role === "admin" ? (
                <Button href="/admin" size="lg" full arrow>Dashboard</Button>
              ) : (
                <Button to="/book-consultation" size="lg" full arrow>Book a Consultation</Button>
              )}
              {initializing ? (
                <p className="flex h-12 items-center justify-center text-[15px] font-semibold text-muted">Checking session…</p>
              ) : user ? (
                <>
                  <div className="border-b border-line pb-3 text-center">
                    <p className="eyebrow !text-[0.58rem]">Signed in as</p>
                    <p className="mt-1 truncate text-sm font-bold text-navy">{user.name}</p>
                  </div>
                  <Link to="/profile" onClick={onClose} className="flex h-12 items-center justify-center gap-2 rounded-[10px] border border-line text-[15px] font-semibold text-navy">
                    <UserRound className="h-[18px] w-[18px]" aria-hidden /> My Profile
                  </Link>
                  <Link to="/bookings" onClick={onClose} className="flex h-12 items-center justify-center gap-2 rounded-[10px] border border-line text-[15px] font-semibold text-navy">
                    <CalendarDays className="h-[18px] w-[18px]" aria-hidden /> My Bookings
                  </Link>
                  {user?.role !== "admin" && (
                    <Link to="/dashboard" onClick={onClose} className="flex h-12 items-center justify-center gap-2 rounded-[10px] border border-line text-[15px] font-semibold text-navy">
                      <LayoutDashboard className="h-[18px] w-[18px]" aria-hidden /> My Dashboard
                    </Link>
                  )}
                  <button
                    type="button"
                    onClick={() => { onClose(); void onLogout(); }}
                    className="flex h-12 w-full items-center justify-center gap-2 rounded-[10px] border border-line text-[15px] font-semibold text-navy"
                  >
                    <LogOut className="h-[18px] w-[18px]" aria-hidden /> Logout
                  </button>
                </>
              ) : (
                <>
                  <Link to="/login" onClick={onClose} className="flex h-12 items-center justify-center gap-2 rounded-[10px] border border-line text-[15px] font-semibold text-navy">
                    <UserRound className="h-[18px] w-[18px]" aria-hidden /> Login
                  </Link>
                  <Link to="/register" onClick={onClose} className="flex h-12 items-center justify-center gap-2 rounded-[10px] border border-line text-[15px] font-semibold text-navy">
                    Register
                  </Link>
                </>
              )}
            </div>
          </motion.aside>
        </div>
      )}
    </AnimatePresence>
  );
}
