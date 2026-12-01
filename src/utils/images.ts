/** Builds a responsive srcset for Pexels-style URLs that carry `w=` and `h=` crop parameters. */
export function buildSrcSet(src: string): string | undefined {
  const m = src.match(/[?&]w=(\d+)&h=(\d+)/);
  if (!m || !src.includes("images.pexels.com")) return undefined;
  const w = Number(m[1]);
  const h = Number(m[2]);
  const widths = [480, 800, 1200, 1600, 2000].filter((x) => x <= w);
  if (!widths.includes(w)) widths.push(w);
  return widths
    .map((x) => `${src.replace(/w=\d+&h=\d+/, `w=${x}&h=${Math.round((x * h) / w)}`)} ${x}w`)
    .join(", ");
}

/** Re-crops a Pexels URL to a different size. */
export function resized(src: string, w: number, h: number) {
  return src.replace(/w=\d+&h=\d+/, `w=${w}&h=${h}`);
}
