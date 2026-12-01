import { Hero } from "@/components/sections/Hero";
import { StatsStrip } from "@/components/sections/StatsStrip";
import { DestinationsGrid } from "@/components/sections/DestinationsGrid";
import { ExploreMapSection } from "@/components/sections/ExploreMapSection";
import { WhyChoose } from "@/components/sections/WhyChoose";
import { UniversitySlider } from "@/components/sections/UniversitySlider";
import { ProcessTimeline } from "@/components/sections/ProcessTimeline";
import { Stories } from "@/components/sections/Stories";
import { CTABanner } from "@/components/sections/CTABanner";
import { usePageTitle } from "@/hooks/usePageTitle";

export default function HomePage() {
  usePageTitle("International Education Consultancy in Nepal");
  return (
    <>
      <Hero />
      <StatsStrip />
      <DestinationsGrid />
      <ExploreMapSection />
      <WhyChoose />
      <UniversitySlider />
      <ProcessTimeline />
      <Stories />
      <CTABanner />
    </>
  );
}
