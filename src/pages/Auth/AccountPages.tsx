import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { CalendarDays, Mail, MapPin, Phone, UserRound } from "lucide-react";
import { Button } from "@/components/ui/Button";
import { PageHeader } from "@/components/ui/PageHeader";
import { useAuth } from "@/hooks/useAuth";
import { usePageTitle } from "@/hooks/usePageTitle";
import type { BookingRecord } from "@/types";
import { ApiError, apiFetch } from "@/utils/api";

export function ProfilePage() {
  const { user } = useAuth();
  usePageTitle("My Profile");

  if (!user) return null;

  const initials = user.name
    .split(" ")
    .map((part) => part[0])
    .filter(Boolean)
    .slice(0, 2)
    .join("")
    .toUpperCase();

  const details = [
    { icon: Mail, label: "Email address", value: user.email },
    { icon: Phone, label: "Phone number", value: user.phone || "Not provided" },
    { icon: MapPin, label: "Country of interest", value: user.interested_country || "Not selected" },
    { icon: CalendarDays, label: "Member since", value: user.created_at ? new Date(user.created_at).toLocaleDateString() : "—" },
  ];

  return (
    <>
      <PageHeader
        eyebrow="Your account"
        title="My Profile"
        description="Your EDUCITY account details and consultation history in one place."
        crumbs={[{ label: "Home", to: "/" }, { label: "My Profile" }]}
      />
      <section className="container-x py-16 sm:py-20">
        <div className="grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-12">
          <aside className="rounded-[14px] border border-line bg-white p-8 shadow-card">
            <div className="flex h-16 w-16 items-center justify-center rounded-full bg-navy text-xl font-extrabold text-white">{initials || <UserRound className="h-7 w-7" aria-hidden />}</div>
            <h2 className="mt-6 text-2xl font-extrabold text-navy">{user.name}</h2>
            <p className="mt-1 text-sm text-muted">{user.email}</p>
            <p className="eyebrow mt-6">Student account</p>
            <Button to="/bookings" variant="outline" className="mt-5" full>
              View my bookings
            </Button>
            <Button to="/academic-profile" variant="outline" className="mt-3" full>
              Academic profile
            </Button>
          </aside>

          <div className="rounded-[14px] border border-line bg-white p-8 shadow-card">
            <h2 className="text-xl font-extrabold text-navy">Account details</h2>
            <dl className="mt-6 divide-y divide-line">
              {details.map(({ icon: Icon, label, value }) => (
                <div key={label} className="flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                  <Icon className="mt-0.5 h-5 w-5 shrink-0 text-gold-dark" aria-hidden />
                  <div>
                    <dt className="eyebrow !text-[0.62rem]">{label}</dt>
                    <dd className="mt-1 font-semibold text-ink">{value}</dd>
                  </div>
                </div>
              ))}
            </dl>
          </div>
        </div>
      </section>
    </>
  );
}

export function BookingsPage() {
  const [bookings, setBookings] = useState<BookingRecord[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  usePageTitle("My Bookings");

  useEffect(() => {
    let active = true;

    apiFetch<BookingRecord[]>("/me/bookings")
      .then((data) => {
        if (active) setBookings(data);
      })
      .catch((reason: unknown) => {
        if (!active) return;
        setError(reason instanceof ApiError ? reason.message : "Unable to load your bookings right now.");
      })
      .finally(() => {
        if (active) setLoading(false);
      });

    return () => {
      active = false;
    };
  }, []);

  return (
    <>
      <PageHeader
        eyebrow="Your journey"
        title="My Bookings"
        description="Consultation requests you have submitted through EDUCITY."
        crumbs={[{ label: "Home", to: "/" }, { label: "My Profile", to: "/profile" }, { label: "My Bookings" }]}
      />
      <section className="container-x py-16 sm:py-20">
        {error && (
          <p role="alert" className="mb-8 rounded-[12px] border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">
            {error}
          </p>
        )}

        {loading ? (
          <p className="text-sm font-semibold text-muted">Loading your bookings…</p>
        ) : bookings.length === 0 ? (
          <div className="rounded-[14px] border border-line bg-white p-8 text-center shadow-card">
            <h2 className="text-xl font-extrabold text-navy">No bookings yet</h2>
            <p className="mt-2 text-muted">When you request a consultation, it will appear here.</p>
            <Button to="/book-consultation" className="mt-6">Book a Consultation</Button>
          </div>
        ) : (
          <ul className="grid gap-5">
            {bookings.map((booking) => (
              <li key={booking.id} className="rounded-[14px] border border-line bg-white p-7 shadow-card">
                <div className="flex flex-wrap items-start justify-between gap-4">
                  <div>
                    <p className="eyebrow !text-[0.62rem]">Request #{booking.id}</p>
                    <h2 className="mt-2 text-xl font-extrabold text-navy">{booking.interested_country}</h2>
                  </div>
                  <span className="rounded-full bg-mist px-3 py-1 text-xs font-bold capitalize text-navy">{booking.status}</span>
                </div>
                <dl className="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                  <div>
                    <dt className="eyebrow !text-[0.6rem]">Preferred date</dt>
                    <dd className="mt-1 font-semibold text-ink">{booking.preferred_date}</dd>
                  </div>
                  <div>
                    <dt className="eyebrow !text-[0.6rem]">Preferred time</dt>
                    <dd className="mt-1 font-semibold text-ink">{booking.preferred_time}</dd>
                  </div>
                  <div>
                    <dt className="eyebrow !text-[0.6rem]">Consultation</dt>
                    <dd className="mt-1 font-semibold text-ink">{booking.consultation_type}</dd>
                  </div>
                  <div>
                    <dt className="eyebrow !text-[0.6rem]">Study level</dt>
                    <dd className="mt-1 font-semibold text-ink">{booking.study_level}</dd>
                  </div>
                </dl>
                {booking.admin_notes && (
                  <p className="mt-6 rounded-[10px] bg-ivory p-4 text-sm text-ink">
                    <span className="font-bold text-navy">Counsellor note: </span>
                    {booking.admin_notes}
                  </p>
                )}
              </li>
            ))}
          </ul>
        )}

        <p className="mt-8 text-sm text-muted">
          Need another consultation? <Link to="/book-consultation" className="font-bold text-navy underline-offset-4 hover:underline">Book a Consultation</Link>
        </p>
      </section>
    </>
  );
}
