import { createContext, useCallback, useContext, useEffect, useMemo, useRef, useState, type ReactNode } from "react";
import type { AuthUser, LoginPayload, RegisterPayload, ResetPasswordPayload } from "@/types";
import { apiFetch, ApiError, UNAUTHORIZED_EVENT } from "@/utils/api";

export type AuthStatus = "loading" | "authenticated" | "guest";

interface AuthContextValue {
  user: AuthUser | null;
  status: AuthStatus;
  isAuthenticated: boolean;
  initializing: boolean;
  login: (payload: LoginPayload) => Promise<AuthUser>;
  register: (payload: RegisterPayload) => Promise<AuthUser>;
  logout: () => Promise<void>;
  fetchUser: () => Promise<AuthUser | null>;
  refresh: () => Promise<void>;
  requestPasswordReset: (email: string) => Promise<void>;
  resetPassword: (payload: ResetPasswordPayload) => Promise<void>;
}

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<AuthUser | null>(null);
  const [initializing, setInitializing] = useState(true);
  const started = useRef(false);
  const userRef = useRef<AuthUser | null>(null);

  userRef.current = user;

  const fetchUser = useCallback(async (): Promise<AuthUser | null> => {
    try {
      const authenticated = await apiFetch<AuthUser>("/user");
      setUser(authenticated);

      return authenticated;
    } catch (error) {
      // Only a real 401 means the session ended. Network failures or backend
      // errors must not silently sign the visitor out.
      if (error instanceof ApiError && error.status === 401) {
        setUser(null);
      }

      return userRef.current;
    } finally {
      setInitializing(false);
    }
  }, []);

  const refresh = useCallback(async () => {
    await fetchUser();
  }, [fetchUser]);

  useEffect(() => {
    if (started.current) return;
    started.current = true;
    void fetchUser();
  }, [fetchUser]);

  useEffect(() => {
    const clearUser = () => setUser(null);
    const revalidate = () => {
      if (userRef.current) void refresh();
    };

    window.addEventListener(UNAUTHORIZED_EVENT, clearUser);
    window.addEventListener("focus", revalidate);

    return () => {
      window.removeEventListener(UNAUTHORIZED_EVENT, clearUser);
      window.removeEventListener("focus", revalidate);
    };
  }, [refresh]);

  const login = useCallback(async (payload: LoginPayload) => {
    const authenticated = await apiFetch<AuthUser>("/login", {
      method: "POST",
      body: JSON.stringify(payload),
    });
    setUser(authenticated);
    setInitializing(false);

    return authenticated;
  }, []);

  const register = useCallback(async (payload: RegisterPayload) => {
    const created = await apiFetch<AuthUser>("/register", {
      method: "POST",
      body: JSON.stringify(payload),
    });
    setUser(created);
    setInitializing(false);

    return created;
  }, []);

  const logout = useCallback(async () => {
    try {
      await apiFetch<{ message: string }>("/logout", { method: "POST" });
    } finally {
      setUser(null);
      setInitializing(false);
    }
  }, []);

  const requestPasswordReset = useCallback(async (email: string) => {
    await apiFetch<{ message: string }>("/forgot-password", {
      method: "POST",
      body: JSON.stringify({ email }),
    });
  }, []);

  const resetPassword = useCallback(async (payload: ResetPasswordPayload) => {
    await apiFetch<{ message: string }>("/reset-password", {
      method: "POST",
      body: JSON.stringify(payload),
    });
  }, []);

  const status: AuthStatus = initializing ? "loading" : user ? "authenticated" : "guest";
  const value = useMemo<AuthContextValue>(
    () => ({
      user,
      status,
      isAuthenticated: status === "authenticated",
      initializing,
      login,
      register,
      logout,
      fetchUser,
      refresh,
      requestPasswordReset,
      resetPassword,
    }),
    [user, status, initializing, login, register, logout, fetchUser, refresh, requestPasswordReset, resetPassword],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth(): AuthContextValue {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error("useAuth must be used inside AuthProvider.");
  }

  return context;
}
