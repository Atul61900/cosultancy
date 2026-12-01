import { motion } from "framer-motion";
import { cn } from "@/utils/cn";

export function Hamburger({ open, onClick, className }: { open: boolean; onClick: () => void; className?: string }) {
  const t = { duration: 0.3, ease: [0.22, 1, 0.36, 1] as const };
  return (
    <button
      type="button"
      onClick={onClick}
      aria-label={open ? "Close menu" : "Open menu"}
      aria-expanded={open}
      className={cn("relative flex h-11 w-11 items-center justify-center rounded-[10px] border border-line bg-white text-navy", className)}
    >
      <span className="relative block h-3.5 w-5" aria-hidden>
        <motion.span className="absolute left-0 top-0 h-0.5 w-5 rounded bg-navy" animate={open ? { y: 6, rotate: 45 } : { y: 0, rotate: 0 }} transition={t} />
        <motion.span className="absolute left-0 top-[6px] h-0.5 w-5 rounded bg-navy" animate={open ? { opacity: 0, x: 8 } : { opacity: 1, x: 0 }} transition={t} />
        <motion.span className="absolute left-0 top-[12px] h-0.5 w-5 rounded bg-navy" animate={open ? { y: -6, rotate: -45 } : { y: 0, rotate: 0 }} transition={t} />
      </span>
    </button>
  );
}
