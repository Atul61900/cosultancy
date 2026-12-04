import { spawn } from "node:child_process";
import path from "node:path";
import process from "node:process";

const isWindows = process.platform === "win32";
const children = [];

function start(label, command, args, options = {}) {
  console.log(`\n[dev] Starting ${label}`);

  const child = spawn(command, args, {
    stdio: "inherit",
    ...options,
  });

  children.push(child);

  child.on("error", (error) => {
    console.error(`[dev] Could not start ${label}: ${error.message}`);
  });

  child.on("exit", (code) => {
    if (code !== null && code !== 0) {
      console.error(`[dev] ${label} stopped with exit code ${code}`);
    }
  });

  return child;
}

// The admin panel and /site-management are served by Laravel, so both servers
// must run together. Vite proxies /api, /admin and /site-management to Laravel.
start(
  "Laravel API (http://127.0.0.1:8173)",
  isWindows ? "php.exe" : "php",
  ["artisan", "serve", "--host=127.0.0.1", "--port=8173"],
  { cwd: "backend" },
);

start(
  "Vite frontend (http://localhost:5173)",
  process.execPath,
  [path.join("node_modules", "vite", "bin", "vite.js")],
);

let shuttingDown = false;

function shutdown(signal) {
  if (shuttingDown) return;
  shuttingDown = true;

  console.log(`\n[dev] Shutting down (${signal})...`);

  for (const child of children) {
    if (child.killed || !child.pid) continue;

    if (isWindows) {
      // npm.cmd -> vite is a process tree; taskkill stops the whole tree.
      spawn("taskkill", ["/pid", String(child.pid), "/T", "/F"], { stdio: "ignore" });
    } else {
      child.kill();
    }
  }

  setTimeout(() => process.exit(0), 300);
}

process.on("SIGINT", () => shutdown("SIGINT"));
process.on("SIGTERM", () => shutdown("SIGTERM"));
