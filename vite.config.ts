import path from "path";
import { fileURLToPath } from "url";
import tailwindcss from "@tailwindcss/vite";
import react from "@vitejs/plugin-react";
import { defineConfig, loadEnv } from "vite";
import { viteSingleFile } from "vite-plugin-singlefile";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, __dirname, "");
  const backendUrl = env.VITE_API_PROXY_TARGET || "http://127.0.0.1:8173";

  return {
    plugins: [react(), tailwindcss(), viteSingleFile()],
    resolve: {
      alias: {
        "@": path.resolve(__dirname, "src"),
      },
    },
    server: {
      proxy: {
        // Public, auth and admin JSON API → Laravel (routes live under /api).
        "/api": {
          target: backendUrl,
          changeOrigin: true,
        },
        // Sanctum SPA cookie endpoints → Laravel.
        "/sanctum": {
          target: backendUrl,
          changeOrigin: true,
        },
        // Server-rendered admin sign-in page, served under the frontend origin
        // at http://localhost:5173/site-management.
        "/site-management": {
          target: backendUrl,
          changeOrigin: false,
        },
        // Server-rendered admin panel (Blade) served under the frontend origin
        // so the dashboard is reachable at http://localhost:5173/admin.
        // changeOrigin stays false: the Host header must remain localhost:5173
        // so Laravel's route() URLs keep pointing at the frontend origin.
        "/admin": {
          target: backendUrl,
          changeOrigin: false,
        },
        // Laravel public assets used by the admin panel (logo, favicon) and
        // uploaded files. Without these the Blade pages request /images/... and
        // /storage/... from the Vite origin, which answers with the SPA shell
        // instead of an image.
        "/images": {
          target: backendUrl,
          changeOrigin: false,
        },
        "/storage": {
          target: backendUrl,
          changeOrigin: false,
        },
      },
    },
  };
});
