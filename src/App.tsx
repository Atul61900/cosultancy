import { AuthProvider } from "@/hooks/useAuth";
import { SiteProvider } from "@/hooks/useSite";
import { AppRoutes } from "@/routes";

export default function App() {
  return (
    <SiteProvider>
      <AuthProvider>
        <AppRoutes />
      </AuthProvider>
    </SiteProvider>
  );
}
