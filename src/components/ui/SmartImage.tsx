import { useState } from "react";
import { GraduationCap } from "lucide-react";
import { cn } from "@/utils/cn";
import { buildSrcSet } from "@/utils/images";

interface SmartImageProps {
  src: string;
  alt: string;
  className?: string;
  imgClassName?: string;
  sizes?: string;
  priority?: boolean;
}

/** Responsive cover image with a loading placeholder and an elegant fallback if the image fails. */
export function SmartImage({ src, alt, className, imgClassName, sizes = "(min-width:1024px) 50vw, 100vw", priority }: SmartImageProps) {
  const [failed, setFailed] = useState(false);
  const [loaded, setLoaded] = useState(false);

  return (
    <div className={cn("relative overflow-hidden bg-navy/10", className)}>
      {failed ? (
        <div
          role="img"
          aria-label={alt}
          className="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-navy via-navy-soft to-navy-deep"
        >
          <GraduationCap className="h-10 w-10 text-gold/70" aria-hidden />
        </div>
      ) : (
        <img
          src={src}
          srcSet={buildSrcSet(src)}
          sizes={sizes}
          alt={alt}
          loading={priority ? "eager" : "lazy"}
          decoding="async"
          onLoad={() => setLoaded(true)}
          onError={() => setFailed(true)}
          className={cn(
            "absolute inset-0 h-full w-full object-cover transition-opacity duration-700",
            loaded ? "opacity-100" : "opacity-0",
            imgClassName,
          )}
        />
      )}
    </div>
  );
}
