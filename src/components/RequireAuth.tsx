import { Navigate, Outlet, useLocation } from "react-router-dom";
import { useAuth } from "@/hooks/useAuth";

function SessionLoading() {
  return <div className="container-x flex min-h-[40vh] items-center justify-center text-sm font-semibold text-muted">Checking your session…</div>;
}

export function RequireAuth() {
  const { status } = useAuth();
  const location = useLocation();

  if (status === "loading") {
    return <SessionLoading />;
  }

  if (status !== "authenticated") {
    return <Navigate to="/login" replace state={{ from: location.pathname }} />;
  }

  return <Outlet />;
}

export function RedirectIfAuthenticated() {
  const { status } = useAuth();

  if (status === "loading") {
    return <SessionLoading />;
  }

  if (status === "authenticated") {
    return <Navigate to="/profile" replace />;
  }

  return <Outlet />;
}
