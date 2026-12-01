import type { ReactNode } from "react";
import { cn } from "@/utils/cn";
import { Reveal } from "./Reveal";

interface SectionHeadingProps {
  eyebrow?: string;
  title: ReactNode;
  subtitle?: ReactNode;
  align?: "left" | "center";
  light?: boolean;
  className?: string;
  as?: "h1" | "h2";
}

export function SectionHeading({ eyebrow, title, subtitle, align = "left", light, className, as: Tag = "h2" }: SectionHeadingProps) {
  return (
    <Reveal className={cn("max-w-2xl", align === "center" && "mx-auto text-center", light && "on-dark", className)}>
      {eyebrow && (
        <p className={cn("eyebrow mb-4 flex items-center gap-3", align === "center" && "justify-center")}>
          <span className="h-px w-8 bg-gold" aria-hidden />
          {eyebrow}
        </p>
      )}
      <Tag className={cn("font-extrabold text-[1.95rem] sm:text-4xl lg:text-[2.7rem] lg:leading-[1.1]", light && "text-white")}>{title}</Tag>
      {subtitle && <p className={cn("mt-5 text-base leading-relaxed sm:text-lg", light ? "text-white/75" : "text-muted")}>{subtitle}</p>}
    </Reveal>
  );
}
