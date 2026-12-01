import { SearchX } from "lucide-react";
import { Button } from "./Button";

export function EmptyState({ title, text, onReset }: { title: string; text: string; onReset?: () => void }) {
  return (
    <div className="rounded-[14px] border border-dashed border-navy/20 bg-white px-6 py-16 text-center">
      <span className="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-mist text-navy"><SearchX className="h-6 w-6" aria-hidden /></span>
      <h3 className="mt-5 text-xl font-extrabold">{title}</h3>
      <p className="mx-auto mt-2 max-w-sm text-muted">{text}</p>
      {onReset && <Button variant="outline" className="mt-6" onClick={onReset}>Reset filters</Button>}
    </div>
  );
}
