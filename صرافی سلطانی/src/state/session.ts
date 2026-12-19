export interface SessionUser {
  id: number;
  uid: string;
  name: string;
  username: string;
  role: "admin" | "manager" | "viewer" | string;
  branch_id: string;
  permissions?: string;
}

const KEY = "soltani.session.v1";

export function getSession(): SessionUser | null {
  try {
    const raw = localStorage.getItem(KEY);
    if (!raw) return null;
    const s = JSON.parse(raw) as SessionUser;
    return s && s.username ? s : null;
  } catch { return null; }
}

export function setSession(u: SessionUser): void {
  localStorage.setItem(KEY, JSON.stringify(u));
}

export function clearSession(): void {
  localStorage.removeItem(KEY);
}

export function canWrite(): boolean {
  return getSession()?.role !== "viewer";
}

export function isAdmin(): boolean {
  return getSession()?.role === "admin";
}

export function can(permission: string): boolean {
  const s = getSession();
  if (!s) return false;
  if (s.role === "admin") return true;
  if (s.role === "viewer") return ["view"].includes(permission);
  const perms = (s.permissions || "").split(",").map((p) => p.trim());
  return perms.includes(permission);
}
