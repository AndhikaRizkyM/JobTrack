<?php

namespace App\Services;

class AuthorProtection
{
    /**
     * Permanent Author Credit Constants
     */
    public const AUTHOR_NAME = 'Andhika Rizky Mahardika';
    public const APP_YEAR = '2026';

    /**
     * Render Protected Footer HTML
     */
    public static function renderFooter(string $variant = 'default'): string
    {
        $name = self::AUTHOR_NAME;
        $year = self::APP_YEAR;

        $isGuest = ($variant === 'guest' || $variant === 'white' || $variant === 'light-text');

        if ($isGuest) {
            $footerClasses = "mt-8 pt-4 border-t border-white/15 text-center text-xs text-blue-100 font-medium select-none";
            $textWrapperClass = "flex items-center justify-center gap-1.5 flex-wrap";
            $labelTextClass = "text-blue-100/90";
            $badgeClass = "font-extrabold text-white bg-white/15 backdrop-blur-sm px-2.5 py-1 rounded-xl border border-white/25 shadow-sm inline-flex items-center gap-1.5 text-xs tracking-tight";
            $iconClass = "w-3.5 h-3.5 text-cyan-300";
            $authorTextClass = "text-white font-extrabold drop-shadow-xs tracking-wide";
            $dotClass = "text-white/40";
            $copyrightClass = "text-blue-100/80 font-semibold";
        } else {
            $footerClasses = "mt-10 pt-4 border-t border-slate-200/60 dark:border-slate-800 text-center text-[11px] text-slate-500 dark:text-slate-400 font-medium select-none";
            $textWrapperClass = "flex items-center justify-center gap-1.5 flex-wrap";
            $labelTextClass = "text-slate-500 dark:text-slate-400";
            $badgeClass = "font-extrabold text-slate-800 dark:text-slate-100 tracking-tight text-xs inline-flex items-center gap-1 bg-slate-100 dark:bg-slate-800/80 px-2 py-0.5 rounded-lg border border-slate-200/80 dark:border-slate-700/80 shadow-2xs";
            $iconClass = "w-3.5 h-3.5 text-blue-600 dark:text-blue-400";
            $authorTextClass = "text-slate-900 dark:text-white font-extrabold";
            $dotClass = "text-slate-300 dark:text-slate-700";
            $copyrightClass = "text-slate-400 dark:text-slate-500";
        }

        return '
        <footer id="authorCreditFooter" class="' . $footerClasses . '">
            <p class="' . $textWrapperClass . '">
                <span class="' . $labelTextClass . '">Website ini dibuat dan dikembangkan oleh</span>
                <span class="' . $badgeClass . '">
                    <i data-lucide="code-2" class="' . $iconClass . '"></i>
                    <span id="authorNameSpan" class="' . $authorTextClass . '">' . htmlspecialchars($name) . '</span>
                </span>
                <span class="' . $dotClass . '">•</span>
                <span class="' . $copyrightClass . '">© ' . htmlspecialchars($year) . '</span>
            </p>
        </footer>
        <script>
            (function() {
                const targetName = "' . self::AUTHOR_NAME . '";
                function guardFooter() {
                    const el = document.getElementById("authorNameSpan");
                    if (el && el.textContent.trim() !== targetName) {
                        el.textContent = targetName;
                    }
                }
                setInterval(guardFooter, 1000);
                const observer = new MutationObserver(guardFooter);
                window.addEventListener("DOMContentLoaded", function() {
                    const el = document.getElementById("authorNameSpan");
                    if (el) {
                        observer.observe(el, { childList: true, characterData: true, subtree: true });
                    }
                });
            })();
        </script>
        ';
    }
}
