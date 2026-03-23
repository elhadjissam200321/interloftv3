<?php
/**
 * INTERloft — Ambiance Color Switcher
 * Pixel-perfect replica of the Next.js ColorSwitcher component.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>

<!-- ─── Ambiance Color Switcher ─────────────────────────────────────── -->
<div id="il-color-switcher" style="position:fixed;bottom:2rem;right:2rem;z-index:9999;display:flex;flex-direction:column;align-items:flex-end;gap:.75rem;">

    <!-- Panel (hidden by default) -->
    <div id="il-switcher-panel"
         style="display:none;width:240px;border:1px solid var(--border);background:var(--background);color:var(--foreground);overflow:hidden;box-shadow:0 20px 60px rgba(26,22,20,.15);">

        <!-- Header -->
        <div style="display:flex;align-items:center;justify-content:space-between;padding:.75rem 1rem;border-bottom:1px solid var(--border);">
            <span style="font-family:var(--font-sans);font-size:10px;letter-spacing:.22em;text-transform:uppercase;font-weight:500;">Ambiance</span>
            <div style="display:flex;align-items:center;gap:.5rem;">
                <button id="il-switcher-reset" title="Réinitialiser"
                        style="background:none;border:none;cursor:pointer;color:rgba(26,22,20,.4);padding:4px;transition:color .2s;">
                    <!-- RotateCcw icon -->
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                    </svg>
                </button>
                <button id="il-switcher-close"
                        style="background:none;border:none;cursor:pointer;color:rgba(26,22,20,.4);padding:4px;transition:color .2s;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Ambiance list -->
        <div style="padding:1rem;display:flex;flex-direction:column;gap:.5rem;" id="il-ambiance-list">

            <button class="il-ambiance-btn" data-ambiance="ivoire"
                    style="display:flex;align-items:center;gap:.75rem;width:100%;padding:.625rem .75rem;border:1px solid var(--border);background:none;cursor:pointer;text-align:left;transition:all .2s;">
                <div style="width:40px;height:32px;flex-shrink:0;border:1px solid rgba(226,218,208,.6);background:linear-gradient(135deg,#F8F5F0 0%,#EDE7DC 100%);"></div>
                <div style="flex:1;min-width:0;">
                    <p style="font-family:var(--font-sans);font-size:11px;font-weight:500;letter-spacing:.05em;color:var(--foreground);margin:0;">Ivoire</p>
                    <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.1em;color:rgba(26,22,20,.4);margin:2px 0 0;">Blanc chaud</p>
                </div>
                <div class="il-ambiance-dot" style="width:6px;height:6px;border-radius:50%;background:var(--foreground);display:none;flex-shrink:0;"></div>
            </button>

            <button class="il-ambiance-btn" data-ambiance="creme"
                    style="display:flex;align-items:center;gap:.75rem;width:100%;padding:.625rem .75rem;border:1px solid var(--border);background:none;cursor:pointer;text-align:left;transition:all .2s;">
                <div style="width:40px;height:32px;flex-shrink:0;border:1px solid rgba(226,218,208,.6);background:linear-gradient(135deg,#F2EDE4 0%,#DDD3C5 100%);"></div>
                <div style="flex:1;min-width:0;">
                    <p style="font-family:var(--font-sans);font-size:11px;font-weight:500;letter-spacing:.05em;color:var(--foreground);margin:0;">Crème</p>
                    <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.1em;color:rgba(26,22,20,.4);margin:2px 0 0;">Douceur sablée</p>
                </div>
                <div class="il-ambiance-dot" style="width:6px;height:6px;border-radius:50%;background:var(--foreground);display:none;flex-shrink:0;"></div>
            </button>

            <button class="il-ambiance-btn" data-ambiance="lin"
                    style="display:flex;align-items:center;gap:.75rem;width:100%;padding:.625rem .75rem;border:1px solid var(--border);background:none;cursor:pointer;text-align:left;transition:all .2s;">
                <div style="width:40px;height:32px;flex-shrink:0;border:1px solid rgba(226,218,208,.6);background:linear-gradient(135deg,#E8E0D5 0%,#D4C8B8 100%);"></div>
                <div style="flex:1;min-width:0;">
                    <p style="font-family:var(--font-sans);font-size:11px;font-weight:500;letter-spacing:.05em;color:var(--foreground);margin:0;">Lin</p>
                    <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.1em;color:rgba(26,22,20,.4);margin:2px 0 0;">Naturel tendre</p>
                </div>
                <div class="il-ambiance-dot" style="width:6px;height:6px;border-radius:50%;background:var(--foreground);display:none;flex-shrink:0;"></div>
            </button>

            <button class="il-ambiance-btn" data-ambiance="greige"
                    style="display:flex;align-items:center;gap:.75rem;width:100%;padding:.625rem .75rem;border:1px solid var(--border);background:none;cursor:pointer;text-align:left;transition:all .2s;">
                <div style="width:40px;height:32px;flex-shrink:0;border:1px solid rgba(226,218,208,.6);background:linear-gradient(135deg,#D9CFBF 0%,#C5B9A5 100%);"></div>
                <div style="flex:1;min-width:0;">
                    <p style="font-family:var(--font-sans);font-size:11px;font-weight:500;letter-spacing:.05em;color:var(--foreground);margin:0;">Greige</p>
                    <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.1em;color:rgba(26,22,20,.4);margin:2px 0 0;">Chaleur profonde</p>
                </div>
                <div class="il-ambiance-dot" style="width:6px;height:6px;border-radius:50%;background:var(--foreground);display:none;flex-shrink:0;"></div>
            </button>

        </div>

        <!-- Footer hint -->
        <div style="padding:.625rem 1rem;border-top:1px solid var(--border);background:rgba(26,22,20,.02);">
            <p style="font-family:var(--font-sans);font-size:9px;letter-spacing:.05em;color:rgba(26,22,20,.4);margin:0;">Ambiance enregistrée automatiquement.</p>
        </div>
    </div>

    <!-- Toggle button -->
    <button id="il-switcher-toggle"
            style="display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;border:1px solid var(--border);background:var(--background);color:var(--foreground);cursor:pointer;font-family:var(--font-sans);font-size:10px;letter-spacing:.2em;text-transform:uppercase;box-shadow:0 4px 20px rgba(26,22,20,.1);transition:box-shadow .2s;">
        <!-- Mini gradient preview -->
        <div id="il-switcher-swatch"
             style="width:14px;height:14px;border:1px solid rgba(226,218,208,.4);background:linear-gradient(135deg,#F8F5F0 0%,#EDE7DC 100%);flex-shrink:0;"></div>
        Ambiance
        <!-- ChevronRight -->
        <svg id="il-switcher-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             style="transition:transform .2s;flex-shrink:0;">
            <path d="M9 18l6-6-6-6"/>
        </svg>
    </button>

</div>
