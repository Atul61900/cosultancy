import { useEffect, useMemo, useRef, useState } from "react";
import { Link, NavLink, useLocation, useNavigate } from "react-router-dom";
import { AnimatePresence, motion } from "framer-motion";
import { ArrowRight, CalendarDays, ChevronDown, LayoutDashboard, LogOut, Mail, Phone, UserRound } from "lucide-react";
import { Logo } from "@/components/ui/Logo";
import { Button } from "@/components/ui/Button";
import { Flag } from "@/components/ui/Flag";
import { DESTINATIONS } from "@/data/destinations";
import { NAV_LINKS, SERVICES, SERVICE_NAV } from "@/data/content";
import { useApiData } from "@/hooks/useApiData";
import { useAuth } from "@/hooks/useAuth";
import { useScrollY } from "@/hooks/useScrollY";
import { useSite } from "@/hooks/useSite";
import type { AuthUser, Destination, NavItem, Service } from "@/types";
import { cn } from "@/utils/cn";
import { MobileNav } from "./MobileNav";
import { Hamburger } from "./Hamburger";

// Primary navigation typography. The account and booking actions live in the
// slim utility bar above, so this row is free to use a generous 16.5px label
// with wide 12px gutters instead of squeezing everything together.
const linkBase = "nav-link-line relative inline-flex h-10 items-center whitespace-nowrap rounded-[8px] px-3 text-[16.5px] font-semibold text-ink/80 transition-colors hover:text-navy";

function Dropdown({ label, to, active, children, width }: { label: string; to: string; active: boolean; children: React.ReactNode; width: string }) {
  const [open, setOpen] = useState(false);
  const timer = useRef<number>(0);
  const { pathname, hash } = useLocation();

  useEffect(() => setOpen(false), [pathname, hash]);

  const show = () => {
    window.clearTimeout(timer.current);
    setOpen(true);
  };
  const hide = () => {
    timer.current = window.setTimeout(() => setOpen(false), 120);
  };

  return (
    <div
      className="relative"
      onMouseEnter={show}
      onMouseLeave={hide}
      onBlur={(e) => !e.currentTarget.contains(e.relatedTarget as Node) && setOpen(false)}
      onKeyDown={(e) => e.key === "Escape" && setOpen(false)}
    >
      <Link to={to} data-active={active} className={cn(linkBase, "gap-1.5", active && "text-navy")} aria-haspopup="true" aria-expanded={open}>
        {label}
        <ChevronDown className={cn("h-3.5 w-3.5 transition-transform duration-300", open && "rotate-180")} aria-hidden />
      </Link>
      <AnimatePresence>
        {open && (
          <div className="absolute left-1/2 top-full z-50 -translate-x-1/2 pt-3">
            <motion.div
              initial={{ opacity: 0, y: 8, scale: 0.98 }}
              animate={{ opacity: 1, y: 0, scale: 1 }}
              exit={{ opacity: 0, y: 6, scale: 0.98 }}
              transition={{ duration: 0.22, ease: [0.22, 1, 0.36, 1] }}
              className={cn("rounded-[14px] border border-line bg-white p-3 shadow-lift", width)}
            >
              {children}
            </motion.div>
          </div>
        )}
      </AnimatePresence>
    </div>
  );
}

function AccountMenu({ user, onLogout }: { user: AuthUser; onLogout: () => Promise<void> }) {
  const [open, setOpen] = useState(false);
  const [busy, setBusy] = useState(false);
  const timer = useRef<number>(0);
  const { pathname, hash } = useLocation();
  const navigate = useNavigate();

  useEffect(() => setOpen(false), [pathname, hash]);

  const show = () => {
    window.clearTimeout(timer.current);
    setOpen(true);
  };
  const hide = () => {
    timer.current = window.setTimeout(() => setOpen(false), 120);
  };
  const go = (to: string) => {
    setOpen(false);
    navigate(to);
  };
  const signOut = async () => {
    if (busy) return;
    setBusy(true);
    setOpen(false);
    await onLogout();
    setBusy(false);
  };

  const item = "flex w-full items-center gap-3 rounded-[10px] px-3 py-2.5 text-left text-[15px] font-semibold text-ink transition-colors hover:bg-mist hover:text-navy";
  // The account menu lives in the dark utility bar, so its trigger is light.
  const trigger = "flex h-8 items-center gap-2 rounded-[8px] px-2 text-[14px] font-semibold text-white/85 transition-colors hover:bg-white/10 hover:text-white";

  return (
    <div
      className="relative"
      onMouseEnter={show}
      onMouseLeave={hide}
      onBlur={(e) => !e.currentTarget.contains(e.relatedTarget as Node) && setOpen(false)}
      onKeyDown={(e) => e.key === "Escape" && setOpen(false)}
    >
      <button type="button" className={trigger} aria-haspopup="true" aria-expanded={open}>
        <UserRound className="h-4 w-4" aria-hidden />
        <span className="max-w-[140px] truncate">{user.name}</span>
        <ChevronDown className={cn("h-3.5 w-3.5 transition-transform duration-300", open && "rotate-180")} aria-hidden />
      </button>
      <AnimatePresence>
        {open && (
          <div className="absolute right-0 top-full z-50 pt-3">
            <motion.div
              initial={{ opacity: 0, y: 8, scale: 0.98 }}
              animate={{ opacity: 1, y: 0, scale: 1 }}
              exit={{ opacity: 0, y: 6, scale: 0.98 }}
              transition={{ duration: 0.22, ease: [0.22, 1, 0.36, 1] }}
              className="w-[240px] rounded-[14px] border border-line bg-white p-3 shadow-lift"
            >
              <div className="border-b border-line px-2 pb-3">
                <p className="eyebrow !text-[0.58rem]">Signed in as</p>
                <p className="mt-1 truncate text-sm font-bold text-navy">{user.name}</p>
                <p className="truncate text-xs text-muted">{user.email}</p>
              </div>
              <ul className="pt-2">
                <li>
                  <button type="button" className={item} onClick={() => go("/profile")}>
                    <UserRound className="h-[18px] w-[18px] text-gold-dark" aria-hidden /> My Profile
                  </button>
                </li>
                <li>
                  <button type="button" className={item} onClick={() => go("/bookings")}>
                    <CalendarDays className="h-[18px] w-[18px] text-gold-dark" aria-hidden /> My Bookings
                  </button>
                </li>
                {user.role !== "admin" && (
                  <li>
                    <button type="button" className={item} onClick={() => go("/dashboard")}>
                      <LayoutDashboard className="h-[18px] w-[18px] text-gold-dark" aria-hidden /> My Dashboard
                    </button>
                  </li>
                )}
                <li>
                  <button type="button" className={cn(item, "text-red-600 hover:bg-red-50 hover:text-red-700")} disabled={busy} onClick={() => void signOut()}>
                    <LogOut className="h-[18px] w-[18px]" aria-hidden /> {busy ? "Logging out…" : "Logout"}
                  </button>
                </li>
              </ul>
            </motion.div>
          </div>
        )}
      </AnimatePresence>
    </div>
  );
}

export function Navbar() {
  const y = useScrollY();
  // The utility bar is 40px tall and scrolls away, so the compact header state
  // only kicks in once it has left the viewport.
  const scrolled = y > 44;
  const [mobileOpen, setMobileOpen] = useState(false);
  const [loggingOut, setLoggingOut] = useState(false);
  const { pathname } = useLocation();
  const navigate = useNavigate();
  const site = useSite();
  const { user, logout, initializing } = useAuth();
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

  useEffect(() => setMobileOpen(false), [pathname]);

  const handleLogout = async () => {
    if (loggingOut) return;
    setLoggingOut(true);
    try {
      await logout();
      navigate("/", { replace: true });
    } finally {
      setLoggingOut(false);
    }
  };

  return (
    <>
      {/*
        Utility bar: contact details on the left, the account links and the
        booking action on the right. It is deliberately NOT sticky, so it
        scrolls away and leaves the primary navigation row uncluttered.
      */}
      <div className="hidden bg-navy-deep text-white/70 xl:block">
        <div className="container-x flex h-10 items-center justify-between gap-8">
          <ul className="flex items-center gap-6 text-[13.5px]">
            {site.phone && (
              <li>
                <a href={`tel:${site.phone.replace(/[^\d+]/g, "")}`} className="flex items-center gap-2 transition-colors hover:text-white">
                  <Phone className="h-3.5 w-3.5 text-gold" aria-hidden />
                  {site.phone}
                </a>
              </li>
            )}
            {site.email && (
              <li>
                <a href={`mailto:${site.email}`} className="flex items-center gap-2 transition-colors hover:text-white">
                  <Mail className="h-3.5 w-3.5 text-gold" aria-hidden />
                  {site.email}
                </a>
              </li>
            )}
          </ul>

          <div className="flex items-center gap-3">
            {initializing ? (
              <span className="h-4 w-24 animate-pulse rounded bg-white/10" aria-hidden />
            ) : user ? (
              <AccountMenu user={user} onLogout={handleLogout} />
            ) : (
              <>
                <Link to="/login" className="text-[14px] font-semibold text-white/85 transition-colors hover:text-white">
                  Login
                </Link>
                <span className="h-3.5 w-px bg-white/20" aria-hidden />
                <Link to="/register" className="text-[14px] font-semibold text-white/85 transition-colors hover:text-white">
                  Register
                </Link>
              </>
            )}
            {user?.role === "admin" ? (
              <Button href="/admin" size="sm" variant="gold" className="h-8 px-3.5 text-[13.5px]">
                Dashboard
              </Button>
            ) : (
              <Button to="/book-consultation" size="sm" variant="gold" className="h-8 px-3.5 text-[13.5px]">
                Book a Consultation
              </Button>
            )}
          </div>
        </div>
      </div>

      <header
        className={cn(
          "sticky top-0 z-50 border-b bg-ivory/95 backdrop-blur-md transition-[box-shadow,border-color] duration-300",
          scrolled ? "border-line shadow-[0_8px_24px_-16px_rgba(16,36,58,0.35)]" : "border-line/70",
        )}
      >
        <div className={cn("container-x flex items-center justify-between gap-3 transition-[height] duration-300 xl:gap-4", scrolled ? "h-[68px] xl:h-[72px]" : "h-[76px] xl:h-[88px]")}>
          <Logo />

          <nav aria-label="Primary" className="hidden items-center gap-1 xl:flex">
            <NavLink to="/" end className={({ isActive }) => cn(linkBase, isActive && "text-navy")} data-active={pathname === "/"}>
              Home
            </NavLink>

            <Dropdown label="Study Destinations" to="/destinations" active={pathname.startsWith("/destinations")} width="w-[480px]">
              <ul className="grid grid-cols-2 gap-1">
                {destinations.map((d) => (
                  <li key={d.slug}>
                    <Link to={`/destinations/${d.slug}`} className="flex items-center gap-3 rounded-[10px] px-3 py-2.5 text-[15.5px] font-semibold text-ink transition-colors hover:bg-mist hover:text-navy">
                      <Flag code={d.code} size="md" />
                      {d.name}
                    </Link>
                  </li>
                ))}
              </ul>
              <Link to="/destinations" className="mt-2 flex items-center justify-between rounded-[10px] bg-ivory px-4 py-3 text-[15px] font-bold text-navy hover:text-gold-dark">
                View all destinations <ArrowRight className="h-4 w-4" aria-hidden />
              </Link>
            </Dropdown>

            {NAV_LINKS.filter((l) => ["/universities", "/courses"].includes(l.to)).map((l) => (
              <NavLink key={l.to} to={l.to} className={({ isActive }) => cn(linkBase, isActive && "text-navy")} data-active={pathname.startsWith(l.to)}>
                {l.label}
              </NavLink>
            ))}

            <Dropdown label="Services" to="/services" active={pathname.startsWith("/services") || pathname.startsWith("/test-preparation")} width="w-[300px]">
              <ul>
                {serviceLinks.map((s) => (
                  <li key={s.to}>
                    <Link to={s.to} className="group flex items-center gap-3 rounded-[10px] px-3 py-2.5 text-[15.5px] font-semibold text-ink transition-colors hover:bg-mist hover:text-navy">
                      <span className="h-px w-3 bg-gold transition-all duration-300 group-hover:w-5" aria-hidden />
                      {s.label}
                    </Link>
                  </li>
                ))}
              </ul>
            </Dropdown>

            {NAV_LINKS.filter((l) => ["/about", "/contact"].includes(l.to)).map((l) => (
              <NavLink key={l.to} to={l.to} className={({ isActive }) => cn(linkBase, isActive && "text-navy")} data-active={pathname.startsWith(l.to)}>
                {l.label}
              </NavLink>
            ))}
          </nav>

          {/*
            Account links and the booking action live in the utility bar on
            desktop. Below xl they stay here (and in the mobile drawer) so the
            primary action is never more than one tap away.
          */}
          <div className="flex items-center gap-2 xl:hidden">
            {initializing ? (
              <span className="hidden h-11 w-40 animate-pulse rounded-[10px] bg-navy/5 sm:inline-block" aria-hidden />
            ) : user?.role === "admin" ? (
              <Button href="/admin" size="md" className="hidden h-11 sm:inline-flex">Dashboard</Button>
            ) : (
              <Button to="/book-consultation" size="md" className="hidden h-11 px-4 sm:inline-flex">
                Book a Consultation
              </Button>
            )}
            <Hamburger open={mobileOpen} onClick={() => setMobileOpen((o) => !o)} className="xl:hidden" />
          </div>
        </div>
      </header>
      <MobileNav open={mobileOpen} onClose={() => setMobileOpen(false)} onLogout={handleLogout} />
    </>
  );
}
