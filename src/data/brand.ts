// Fallback values only. The live site information is served by the Laravel
// backend at GET /api/site and rendered through the SiteProvider.
import type { SiteInfo } from "@/types";

export const BRAND: SiteInfo = {
  name: "EDUCITY",
  shortName: "EduCity",
  tagline: "International Education Pvt. Ltd.",
  description:
    "Educity International Education is an education and career consultancy established with the aim to provide abroad study and career guidance services to students.",
  email: "info@educity.com.np",
  phone: "01-5315603",
  mobile: null,
  website: "educity.com.np",
  address: "Bagbazar, Kathmandu, Nepal",
  addressNote: null,
  openingStatus: "Open now",
  ratingLabel: "Not yet rated (0 reviews)",
  hours: [
    { days: "Sunday – Friday", time: "9:30 AM – 5:30 PM" },
    { days: "Saturday", time: "Closed" },
  ],
  social: [],
};

/**
 * Exact office location from the business listing on Google Maps
 * (EduCity International Education Pvt. Ltd., Bagbazar, Kathmandu).
 *
 * Listing: https://maps.app.goo.gl/6ErH8gXN6ow3N5gj7
 * Coordinates: 27.7054955, 85.3219908
 */
export const OFFICE_LOCATION = {
  latitude: 27.7054955,
  longitude: 85.3219908,
  /**
   * Keyless Google Maps embed. The place query resolves to the same coordinates
   * as the business listing (verified 27.7054955, 85.3219908) and labels the pin
   * with the office name. Swap in `q=27.7054955,85.3219908` if the listing is
   * ever renamed.
   */
  embedUrl: "https://www.google.com/maps?q=EduCity%20International%20Education%20Pvt.%20Ltd.%2C%20Bagbazar%2C%20Kathmandu&hl=en&z=17&output=embed",
  /** The business listing (name, photos, reviews) on Google Maps. */
  listingUrl: "https://maps.app.goo.gl/6ErH8gXN6ow3N5gj7",
  /** Turn-by-turn directions to the office. */
  directionsUrl: "https://www.google.com/maps/dir/?api=1&destination=27.7054955,85.3219908",
} as const;

// Editable placeholder figures. Replace with verified business data before launch.
export const STATS = [
  { value: 10, suffix: "+", label: "Years of Experience" },
  { value: 1000, suffix: "+", label: "Students Guided" },
  { value: 15, suffix: "+", label: "Global Destinations" },
  { value: 100, suffix: "+", label: "University Partners" },
];
