import type { ReactNode } from "react";
import { motion } from "framer-motion";
import { Logo } from "@/components/ui/Logo";
import { SmartImage } from "@/components/ui/SmartImage";

interface Props {
  image: string;
  imageAlt: string;
  heading: ReactNode;
  text: string;
  children: ReactNode;
}

export function AuthLayout({ image, imageAlt, heading, text, children }: Props) {
  return (
    <div className="grid min-h-[calc(100vh-76px)] lg:grid-cols-[1.05fr_1fr] xl:min-h-[calc(100vh-88px)]">
      <aside className="on-dark relative hidden overflow-hidden text-white lg:block">
        <SmartImage src={image} alt={imageAlt} priority sizes="50vw" className="absolute inset-0" />
        <div className="absolute inset-0 bg-navy-deep/75" />
        <div className="absolute inset-0 bg-gradient-to-t from-navy-deep via-transparent to-navy-deep/40" />
        <div className="relative flex h-full flex-col justify-between p-12 xl:p-16">
          <Logo light />
          <div>
            <p className="eyebrow mb-5 flex items-center gap-3"><span className="h-px w-8 bg-gold" aria-hidden /> Student portal</p>
            <h2 className="max-w-md text-4xl font-extrabold leading-[1.1] text-white xl:text-5xl">{heading}</h2>
            <p className="mt-5 max-w-sm leading-relaxed text-white/70">{text}</p>
          </div>
        </div>
      </aside>
      <div className="flex items-center justify-center bg-ivory px-5 py-12 sm:px-10 sm:py-16">
        <motion.div className="w-full max-w-[460px]" initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.6, delay: 0.1 }}>
          {children}
        </motion.div>
      </div>
    </div>
  );
}

export function GoogleButton({ label = "Continue with Google" }: { label?: string }) {
  return (
    <button type="button" className="flex h-12 w-full items-center justify-center gap-3 rounded-[10px] border border-line bg-white text-[15px] font-semibold text-navy transition-all hover:-translate-y-0.5 hover:border-navy/30 hover:shadow-soft">
      <svg viewBox="0 0 24 24" className="h-5 w-5" aria-hidden>
        <path fill="#4285F4" d="M22.5 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h5.9a5.04 5.04 0 0 1-2.19 3.31v2.75h3.55c2.08-1.91 3.24-4.73 3.24-8.09Z" />
        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.55-2.75c-.98.66-2.24 1.05-3.73 1.05-2.87 0-5.3-1.94-6.17-4.55H2.17v2.84A11 11 0 0 0 12 23Z" />
        <path fill="#FBBC05" d="M5.83 14.09a6.6 6.6 0 0 1 0-4.18V7.07H2.17a11 11 0 0 0 0 9.86l3.66-2.84Z" />
        <path fill="#EA4335" d="M12 5.36c1.62 0 3.07.56 4.21 1.65l3.15-3.15C17.45 2.09 14.97 1 12 1A11 11 0 0 0 2.17 7.07l3.66 2.84C6.7 7.3 9.13 5.36 12 5.36Z" />
      </svg>
      {label}
    </button>
  );
}

export function OrDivider() {
  return (
    <div className="my-6 flex items-center gap-4 text-xs font-semibold uppercase tracking-widest text-muted">
      <span className="h-px flex-1 bg-line" /> or <span className="h-px flex-1 bg-line" />
    </div>
  );
}
