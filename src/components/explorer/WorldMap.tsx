import { useEffect, useMemo, useState } from "react";
import { cn } from "@/utils/cn";
import type { Destination } from "@/types";

interface WorldFeature { n: string; r: number[][][] }

const NAME_TO_SLUG: Record<string, string> = {
  Australia: "australia",
  USA: "usa",
  Canada: "canada",
  England: "uk",
  Germany: "germany",
  Japan: "japan",
  "South Korea": "south-korea",
  "New Zealand": "new-zealand",
};

const project = (lon: number, lat: number): [number, number] => [
  ((lon + 180) / 360) * 1000,
  ((85 - lat) / 145) * 500,
];

function pathFor(rings: number[][][]): string {
  return rings
    .map((ring) =>
      ring
        .map(([lon, lat], index) => {
          const [x, y] = project(lon, lat);
          return `${index === 0 ? "M" : "L"}${x.toFixed(1)} ${y.toFixed(1)}`;
        })
        .join(" ") + " Z",
    )
    .join(" ");
}

interface WorldMapProps {
  countries: Destination[];
  selectedSlug: string | null;
  onSelect: (slug: string) => void;
}

export function WorldMap({ countries, selectedSlug, onSelect }: WorldMapProps) {
  const [features, setFeatures] = useState<WorldFeature[] | null>(null);
  const [hovered, setHovered] = useState<{ name: string; slug?: string } | null>(null);

  useEffect(() => {
    let alive = true;
    import("@/data/worldCountries.json").then((module) => {
      if (alive) setFeatures((module.default ?? module) as unknown as WorldFeature[]);
    });
    return () => { alive = false; };
  }, []);

  const availableSlugs = useMemo(() => new Set(countries.map((c) => c.slug)), [countries]);

  const paths = useMemo(() => {
    if (!features) return [];
    return features.map((feature) => {
      const slug = NAME_TO_SLUG[feature.n];
      return { name: feature.n, slug: availableSlugs.has(slug ?? "") ? slug : undefined, d: pathFor(feature.r) };
    });
  }, [features, availableSlugs]);

  return (
    <div className="relative overflow-hidden rounded-[14px] border border-line bg-mist">
      <div className="flex flex-wrap items-center justify-between gap-2 border-b border-line bg-white px-4 py-2.5">
        <p className="text-[12px] font-bold text-navy">
          {hovered ? (hovered.slug ? `Explore ${hovered.name}` : hovered.name) : "Hover over a country · click a highlighted country to explore"}
        </p>
        <div className="flex items-center gap-3 text-[11px] font-semibold text-muted">
          <span className="flex items-center gap-1.5"><span className="h-2.5 w-2.5 rounded-sm bg-gold" /> Available</span>
          <span className="flex items-center gap-1.5"><span className="h-2.5 w-2.5 rounded-sm bg-navy" /> Selected</span>
        </div>
      </div>

      {!features ? (
        <div className="flex h-[260px] items-center justify-center sm:h-[360px]">
          <span className="flex items-center gap-2 text-[13px] font-semibold text-muted">
            <span className="h-4 w-4 animate-spin rounded-full border-2 border-line border-t-navy" aria-hidden /> Loading world map…
          </span>
        </div>
      ) : (
        <svg viewBox="0 0 1000 500" className="h-auto w-full" role="img" aria-label="Interactive world map of study destinations">
          <defs>
            <pattern id="map-grid" width="50" height="50" patternUnits="userSpaceOnUse">
              <path d="M 50 0 L 0 0 0 50" fill="none" stroke="#dfe6ee" strokeWidth="1" />
            </pattern>
          </defs>
          <rect width="1000" height="500" fill="url(#map-grid)" />
          {paths.map((path) => {
            const isSelected = path.slug && path.slug === selectedSlug;
            const isHovered = path.slug && hovered?.slug === path.slug;
            return (
              <path
                key={path.name}
                d={path.d}
                fill={isSelected ? "#10243a" : isHovered ? "#1b3550" : path.slug ? "#c5a46d" : "#e7e9ec"}
                stroke="#ffffff"
                strokeWidth={isSelected || isHovered ? 1.4 : 0.6}
                className={cn("transition-[fill,stroke-width] duration-300", path.slug ? "cursor-pointer" : "cursor-default")}
                onMouseEnter={() => setHovered({ name: path.name, slug: path.slug })}
                onMouseLeave={() => setHovered(null)}
                onClick={() => path.slug && onSelect(path.slug)}
                aria-label={path.slug ? `${path.name} — click to explore` : path.name}
              >
                <title>{path.slug ? `${path.name} — click to explore` : path.name}</title>
              </path>
            );
          })}
        </svg>
      )}
    </div>
  );
}
