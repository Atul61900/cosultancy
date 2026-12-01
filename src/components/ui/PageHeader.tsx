import type { ReactNode } from "react";
import { Link } from "react-router-dom";
import { motion } from "framer-motion";
import { ChevronRight } from "lucide-react";
import { SmartImage } from "./SmartImage";
import { cn } from "@/utils/cn";

interface PageHeaderProps {
  eyebrow?: string;
  title: ReactNode;
  description?: ReactNode;
  image?: string;
  imageAlt?: string;
  crumbs?: { label: string; to?: string }[];
  children?: ReactNode;
  tall?: boolean;
  caption?: string;
}

export function PageHeader({ eyebrow, title, description, image, imageAlt = "", crumbs, children, tall, caption }: PageHeaderProps) {
  const rise = (delay: number) => ({
    initial: { opacity: 0, y: 22 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.65, delay, ease: [0.22, 1, 0.36, 1] as const },
  });
  return (
    <section className="on-dark relative isolate overflow-hidden bg-navy-deep text-white">
      {image ? (
        <>
          <SmartImage src={image} alt={imageAlt} priority sizes="100vw" className="absolute inset-0 -z-20" />
          <div className="absolute inset-0 -z-10 bg-gradient-to-r from-navy-deep/95 via-navy-deep/75 to-navy-deep/35" />
          <div className="absolute inset-x-0 bottom-0 -z-10 h-1/3 bg-gradient-to-t from-navy-deep/70 to-transparent" />
        </>
      ) : (
        <div className="dot-pattern absolute inset-0 -z-10 bg-gradient-to-br from-navy via-navy to-navy-deep" />
      )}
      <div className={cn("container-x relative", tall ? "py-24 sm:py-28 lg:py-36" : "py-16 sm:py-20 lg:py-28")}>
        {crumbs && (
          <motion.nav aria-label="Breadcrumb" {...rise(0)} className="mb-6">
            <ol className="flex flex-wrap items-center gap-1.5 text-[13px] font-medium text-white/65">
              {crumbs.map((c, i) => (
                <li key={c.label} className="flex items-center gap-1.5">
                  {c.to ? <Link to={c.to} className="hover:text-white">{c.label}</Link> : <span className="text-white/90">{c.label}</span>}
                  {i < crumbs.length - 1 && <ChevronRight className="h-3.5 w-3.5" aria-hidden />}
                </li>
              ))}
            </ol>
          </motion.nav>
        )}
        {eyebrow && (
          <motion.p {...rise(0.05)} className="eyebrow mb-5 flex items-center gap-3">
            <span className="h-px w-8 bg-gold" aria-hidden /> {eyebrow}
          </motion.p>
        )}
        <motion.h1 {...rise(0.1)} className="max-w-3xl text-[2.25rem] font-extrabold leading-[1.08] text-white sm:text-5xl lg:text-[3.6rem]">
          {title}
        </motion.h1>
        {description && (
          <motion.p {...rise(0.2)} className="mt-6 max-w-xl text-base leading-relaxed text-white/75 sm:text-lg">
            {description}
          </motion.p>
        )}
        {children && <motion.div {...rise(0.3)} className="mt-9">{children}</motion.div>}
      </div>
      {caption && <p className="container-x relative pb-4 text-xs text-white/50">{caption}</p>}
    </section>
  );
}
