import { motion } from "framer-motion";
import { Globe, HeartHandshake, ShieldCheck } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { Flag } from "@/components/ui/Flag";
import { SmartImage } from "@/components/ui/SmartImage";
import { IMG } from "@/data/images";

const TRUST = [
  { icon: ShieldCheck, label: "Trusted Guidance" },
  { icon: Globe, label: "Global University Network" },
  { icon: HeartHandshake, label: "Student-Focused Support" },
];

export function Hero() {
  const rise = (delay: number) => ({
    initial: { opacity: 0, y: 24 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.7, delay, ease: [0.22, 1, 0.36, 1] as const },
  });

  return (
    <section className="relative overflow-hidden bg-ivory">
      <div className="container-x grid items-center gap-12 py-12 sm:py-16 lg:min-h-[690px] lg:grid-cols-[1.02fr_1fr] lg:gap-10 lg:py-14 xl:gap-16">
        <div>
          <motion.p {...rise(0.05)} className="eyebrow mb-6 flex items-center gap-3">
            <span className="h-px w-10 bg-gold" aria-hidden /> Your journey. Our guidance.
          </motion.p>
          <motion.h1 {...rise(0.12)} className="text-[2.6rem] font-extrabold leading-[1.04] sm:text-6xl xl:text-[4.4rem]">
            Your <span className="accent accent-mark">Global Future</span> Starts Here.
          </motion.h1>
          <motion.p {...rise(0.22)} className="mt-6 max-w-[34rem] text-base leading-relaxed text-muted sm:text-lg">
            Discover world-class education opportunities with expert guidance from your first counselling session to your arrival abroad.
          </motion.p>
          <motion.div {...rise(0.32)} className="mt-9 flex flex-col gap-3 sm:flex-row">
            <Button to="/destinations" size="lg" arrow>Explore Destinations</Button>
            <Button to="/book-consultation" size="lg" variant="outline">Book Free Consultation</Button>
          </motion.div>
          <motion.ul {...rise(0.45)} className="mt-10 grid gap-4 border-t border-line pt-7 sm:grid-cols-3 sm:gap-6">
            {TRUST.map(({ icon: Icon, label }) => (
              <li key={label} className="flex items-center gap-3">
                <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-white text-navy shadow-soft">
                  <Icon className="h-[18px] w-[18px]" aria-hidden />
                </span>
                <span className="text-sm font-bold leading-snug text-navy">{label}</span>
              </li>
            ))}
          </motion.ul>
        </div>

        {/* Image composition */}
        <div className="relative mx-auto h-[420px] w-full max-w-[640px] sm:h-[540px] lg:h-[620px] lg:max-w-none">
          <motion.div
            className="absolute right-0 top-0 h-[88%] w-[86%] overflow-hidden rounded-[18px] shadow-lift"
            initial={{ clipPath: "inset(0 0 100% 0 round 18px)" }}
            animate={{ clipPath: "inset(0 0 0% 0 round 18px)" }}
            transition={{ duration: 1, delay: 0.15, ease: [0.22, 1, 0.36, 1] }}
          >
            <motion.div className="h-full w-full" initial={{ scale: 1.12 }} animate={{ scale: 1 }} transition={{ duration: 1.6, ease: [0.22, 1, 0.36, 1] }}>
              <SmartImage src={IMG.heroMain} alt="Students walking across a green university quadrangle with historic stone buildings" priority sizes="(min-width:1024px) 45vw, 90vw" className="h-full w-full" />
            </motion.div>
          </motion.div>

          <motion.div
            className="absolute bottom-0 left-0 h-[40%] w-[42%] overflow-hidden rounded-[14px] border-[6px] border-ivory shadow-lift"
            initial={{ opacity: 0, y: 30 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.8, delay: 0.7, ease: [0.22, 1, 0.36, 1] }}
          >
            <SmartImage src={IMG.heroSecondary} alt="International students laughing together on campus" priority sizes="25vw" className="h-full w-full" />
          </motion.div>

          <motion.div
            className="absolute left-0 top-8 max-w-[220px] rounded-[14px] border border-line bg-white p-4 shadow-lift sm:left-[-18px] sm:top-12 sm:max-w-[250px] sm:p-5"
            initial={{ opacity: 0, x: -20 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.7, delay: 0.95, ease: [0.22, 1, 0.36, 1] }}
          >
            <p className="eyebrow !text-[0.62rem]">Study abroad</p>
            <p className="mt-2 text-[15px] font-extrabold leading-snug text-navy sm:text-base">Your Study Abroad Journey Starts Here.</p>
            <div className="mt-3.5 flex items-center gap-1.5 border-t border-line pt-3.5">
              {(["au", "gb", "ca", "us", "nz"] as const).map((c) => (
                <Flag key={c} code={c} size="sm" />
              ))}
              <span className="ml-1 text-xs font-bold text-muted">+3</span>
            </div>
          </motion.div>
        </div>
      </div>
    </section>
  );
}
