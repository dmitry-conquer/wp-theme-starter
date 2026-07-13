<?php

namespace WP_Theme_Starter;

if (!defined("ABSPATH")) {
  exit();
}

final class DevIndicator
{
  private const DEFAULT_DEV_SERVER = "http://localhost:5173";

  public static function register(): void
  {
    add_action("wp_footer", [self::class, "render"], PHP_INT_MAX);
  }

  public static function render(): void
  {
    if (!self::should_render()) {
      return;
    }

    $configured_url = Assets::dev_server();
    $dev_enabled = $configured_url !== "";
    $dev_server = $dev_enabled ? $configured_url : self::DEFAULT_DEV_SERVER;
    ?>
    <style>
      #theme-dev-indicator {
        --indicator-color: #64748b;
        position: fixed;
        right: 16px;
        bottom: 16px;
        z-index: 2147483647;
        width: min(320px, calc(100vw - 32px));
        padding: 12px 40px 12px 14px;
        border: 1px solid #e7e5e4;
        border-radius: 8px;
        background: #fff;
        color: #1c1917;
        box-shadow: 0 8px 24px rgb(0 0 0 / 12%);
        font: 12px/1.4 ui-sans-serif, system-ui, sans-serif;
      }

      #theme-dev-indicator[hidden] {
        display: none;
      }

      #theme-dev-indicator[data-status="active"] {
        --indicator-color: #16a34a;
      }

      #theme-dev-indicator[data-status="server-only"] {
        --indicator-color: #d97706;
      }

      #theme-dev-indicator[data-status="config-only"] {
        --indicator-color: #dc2626;
      }

      #theme-dev-indicator[data-status="disabled"] {
        --indicator-color: #64748b;
      }

      #theme-dev-indicator[data-view="collapsed"] {
        width: auto;
        padding: 8px 42px 8px 10px;
        border-radius: 999px;
      }

      #theme-dev-indicator[data-view="collapsed"] ul,
      #theme-dev-indicator[data-view="collapsed"] [data-dev-indicator-title] {
        display: none;
      }

      #theme-dev-indicator [data-dev-indicator-short] {
        display: none;
      }

      #theme-dev-indicator[data-view="collapsed"] [data-dev-indicator-short] {
        display: inline;
      }

      #theme-dev-indicator[data-view="collapsed"] strong {
        margin: 0;
      }

      #theme-dev-indicator strong {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 2px;
        font-size: 13px;
      }

      #theme-dev-indicator strong::before {
        width: 8px;
        height: 8px;
        flex: 0 0 auto;
        border-radius: 999px;
        background: var(--indicator-color);
        content: "";
      }

      #theme-dev-indicator ul {
        display: grid;
        gap: 4px;
        margin: 8px 0 0;
        padding: 0;
        list-style: none;
      }

      #theme-dev-indicator li {
        display: grid;
        grid-template-columns: 8px 1fr auto 16px;
        gap: 8px;
        align-items: center;
      }

      #theme-dev-indicator li::before {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: #dc2626;
        content: "";
      }

      #theme-dev-indicator li[data-enabled="true"]::before {
        background: #16a34a;
      }

      #theme-dev-indicator [data-dev-value] {
        color: #78716c;
      }

      #theme-dev-indicator .theme-dev-help {
        position: relative;
        z-index: 1;
      }

      #theme-dev-indicator .theme-dev-help button {
        display: grid;
        width: 16px;
        height: 16px;
        padding: 0;
        border: 1px solid #d6d3d1;
        border-radius: 999px;
        background: transparent;
        color: #78716c;
        cursor: help;
        font: 600 10px/1 ui-sans-serif, system-ui, sans-serif;
        place-items: center;
      }

      #theme-dev-indicator .theme-dev-help small {
        position: absolute;
        z-index: 10;
        right: 0;
        bottom: calc(100% + 6px);
        display: none;
        box-sizing: border-box;
        width: min(240px, calc(100vw - 64px));
        padding: 7px 9px;
        border-radius: 6px;
        background: #292524;
        color: #fff;
        box-shadow: 0 4px 12px rgb(0 0 0 / 18%);
        font-size: 11px;
        font-weight: 400;
        overflow-wrap: anywhere;
      }

      #theme-dev-indicator .theme-dev-help:hover small,
      #theme-dev-indicator .theme-dev-help:focus-within small {
        display: block;
      }

      #theme-dev-indicator .theme-dev-help button:focus-visible {
        outline: 2px solid var(--indicator-color);
        outline-offset: 1px;
      }

      #theme-dev-indicator [data-dev-indicator-collapse] {
        position: absolute;
        top: 8px;
        right: 8px;
        display: grid;
        width: 26px;
        height: 26px;
        padding: 0;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #a8a29e;
        cursor: pointer;
        font: 18px/1 ui-sans-serif, system-ui, sans-serif;
        place-items: center;
      }

      #theme-dev-indicator[data-view="collapsed"] [data-dev-indicator-collapse] {
        top: 50%;
        transform: translateY(-50%);
      }

      #theme-dev-indicator [data-dev-indicator-collapse]:hover {
        background: #f5f5f4;
        color: #57534e;
      }

      #theme-dev-indicator [data-dev-indicator-collapse]:focus-visible {
        outline: 2px solid var(--indicator-color);
        outline-offset: 1px;
      }
    </style>

    <aside id="theme-dev-indicator" data-status="checking" data-view="expanded" aria-live="polite" hidden>
      <strong><span data-dev-indicator-title>Development: checking</span><span data-dev-indicator-short>Dev</span></strong>
      <ul>
        <li data-dev-status="vite" data-enabled="false">
          <span>Vite server</span>
          <span data-dev-value>Disabled</span>
          <span class="theme-dev-help">
            <button type="button" aria-label="Vite server setup" aria-describedby="theme-dev-help-vite">?</button>
            <small id="theme-dev-help-vite" role="tooltip">Run the "dev" script from package.json.</small>
          </span>
        </li>
        <li data-dev-status="config" data-enabled="<?php echo $dev_enabled ? "true" : "false"; ?>">
          <span>WP config</span>
          <span data-dev-value><?php echo $dev_enabled ? "Enabled" : "Disabled"; ?></span>
          <span class="theme-dev-help">
            <button type="button" aria-label="WP config setup" aria-describedby="theme-dev-help-config">?</button>
            <small id="theme-dev-help-config" role="tooltip">Add define("WP_THEME_STARTER_VITE_DEV_SERVER", true); to wp-config.php.</small>
          </span>
        </li>
      </ul>
      <button type="button" data-dev-indicator-collapse aria-label="Collapse development notice" aria-expanded="true">−</button>
    </aside>

    <script>
      (() => {
        const indicator = document.querySelector("#theme-dev-indicator");
        const title = indicator?.querySelector("[data-dev-indicator-title]");
        const collapseButton = indicator?.querySelector("[data-dev-indicator-collapse]");
        const statuses = {
          vite: indicator?.querySelector('[data-dev-status="vite"]'),
          config: indicator?.querySelector('[data-dev-status="config"]'),
        };
        const devEnabled = <?php echo wp_json_encode($dev_enabled); ?>;
        const devServer = <?php echo wp_json_encode($dev_server); ?>;
        const storageKey = "wp-theme-starter-dev-indicator";

        if (!indicator || !title || !collapseButton || Object.values(statuses).some(status => !status)) return;

        const readView = () => {
          try {
            return window.localStorage.getItem(storageKey);
          } catch {
            return null;
          }
        };

        const saveView = view => {
          try {
            window.localStorage.setItem(storageKey, view);
          } catch {}
        };

        const savedView = readView();
        const setView = collapsed => {
          indicator.dataset.view = collapsed ? "collapsed" : "expanded";
          collapseButton.textContent = collapsed ? "+" : "−";
          collapseButton.setAttribute("aria-label", collapsed ? "Expand development notice" : "Collapse development notice");
          collapseButton.setAttribute("aria-expanded", String(!collapsed));
        };

        setView(savedView === "collapsed");
        indicator.hidden = false;

        collapseButton.addEventListener("click", () => {
          const collapsed = indicator.dataset.view !== "collapsed";
          setView(collapsed);
          saveView(collapsed ? "collapsed" : "expanded");
        });

        const setStatus = (name, enabled) => {
          const status = statuses[name];
          status.dataset.enabled = String(enabled);
          status.querySelector("[data-dev-value]").textContent = enabled ? "Enabled" : "Disabled";
        };

        const update = (status, heading, running) => {
          indicator.dataset.status = status;
          title.textContent = heading;
          setStatus("vite", running);
          setStatus("config", devEnabled);
        };

        const checkServer = async () => {
          const controller = new AbortController();
          const timeout = window.setTimeout(() => controller.abort(), 1500);
          let running = false;

          try {
            const response = await fetch(`${devServer}/__theme-dev-status`, {
              cache: "no-store",
              signal: controller.signal,
            });
            const data = response.ok ? await response.json() : null;
            running = data?.service === "theme-vite-dev-server" && data?.status === "ready";
          } catch {
            running = false;
          } finally {
            window.clearTimeout(timeout);
          }

          if (devEnabled && running) {
            update("active", "Development: active", running);
          } else if (devEnabled) {
            update("config-only", "Development: Vite offline", running);
          } else if (running) {
            update("server-only", "Development: config missing", running);
          } else {
            update("disabled", "Development: disabled", running);
          }
        };

        checkServer();
        window.setInterval(checkServer, 5000);
      })();
    </script>
    <?php
  }

  private static function should_render(): bool
  {
    if (!current_user_can("manage_options")) {
      return false;
    }

    // These source-only files are not copied into release/wp-theme-starter.
    // Their presence explicitly distinguishes the development starter from a
    // packaged production theme, regardless of WordPress environment settings.
    return is_readable(WP_THEME_STARTER_DIR . "/package.json") && is_readable(WP_THEME_STARTER_DIR . "/vite.config.js");
  }
}
