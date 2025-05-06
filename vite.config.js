import path from "path";
import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

const ROOT = path.resolve("../../../");
const BASE = __dirname.replace(ROOT, "");

const unhashedFiles = ["critical.css"];

export default defineConfig(({ mode }) => {
  // https://vite.dev/config/#using-environment-variables-in-config
  // Load env file based on `mode` in the current working directory.
  // Set the third parameter to '' to load all env regardless of the
  // `VITE_` prefix.
  const env = loadEnv(mode, process.cwd(), "");
  return {
    // vite config
    define: {
      __APP_ENV__: JSON.stringify(env.APP_ENV),
    },
    base: `${BASE}/dist/`,
    build: {
      manifest: "manifest.json",
      emptyOutDir: true,
      outDir: "dist",
      assetsDir: "assets",
      sourcemap: true,
      rollupOptions: {
        input: [
          "resources/scripts/main.js",
          "resources/styles/styles.css",
          // "resources/styles/critical.css",
        ],
        output: {
          entryFileNames: `[hash].js`,
          assetFileNames: function (file) {
            return unhashedFiles.includes(file.name)
              ? `assets/[name].[ext]`
              : `assets/[hash].[ext]`;
          },
        },
      },
    },
    plugins: [
      tailwindcss(),
      laravel({
        publicDirectory: "dist",
        input: ["resources/scripts/main.js", "resources/styles/styles.css"],
        // refresh: ["**.php", "**.twig"],
      }),
      {
        name: "php",
        handleHotUpdate({ file, server }) {
          if (file.endsWith(".php")) {
            server.hot.send({ type: "full-reload" });
          }
        },
      },
      {
        name: "twig",
        handleHotUpdate({ file, server }) {
          if (file.endsWith(".twig")) {
            server.hot.send({ type: "full-reload" });
          }
        },
      },
    ],
    resolve: {
      alias: [
        {
          find: /~(.+)/,
          replacement: process.cwd() + "/node_modules/$1",
        },
      ],
    },
  };
});
