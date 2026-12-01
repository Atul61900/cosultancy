import { useEffect } from "react";
import { useSite } from "@/hooks/useSite";

export function usePageTitle(title: string) {
  const { name } = useSite();

  useEffect(() => {
    document.title = `${title} | ${name}`;
  }, [title, name]);
}
