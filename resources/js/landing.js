// ====================== THEME ======================
function getTheme() {
    return localStorage.getItem('theme') || 'dark';
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    // Also support class-based dark mode if you use it
    if (theme === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
    localStorage.setItem('theme', theme);
}

function toggleTheme() {
    const newTheme = getTheme() === 'dark' ? 'light' : 'dark';
    applyTheme(newTheme);
    updateThemeButtons();
}

function updateThemeButtons() {
    const current = getTheme();
    document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
        btn.setAttribute('title', `Current: ${current.toUpperCase()} mode`);
    });
}

// Apply theme as early as possible
applyTheme(getTheme());

// ====================== FAQ TOGGLE ======================
window.toggleFaq = function (faqId) {
    const ans = document.getElementById(`faq-ans-${faqId}`);
    const chev = document.getElementById(`faq-chevron-${faqId}`);

    if (ans) ans.classList.toggle('hidden');
    if (chev) chev.classList.toggle('rotate-180');
};

// ====================== DEMO TABS ======================
window.switchDemoTab = function (tabKey) {
    const tabs = ['dash', 'proj', 'inv', 'vault'];

    tabs.forEach(key => {
        const btn = document.getElementById(`demo-tab-btn-${key}`);
        const content = document.getElementById(`demo-content-${key}`);

        if (btn && content) {
            if (key === tabKey) {
                btn.className = 'px-3 py-1.5 rounded-lg bg-[var(--primary)] text-slate-950 font-black shadow-xs transition-all';
                content.classList.remove('hidden');
            } else {
                btn.className = 'px-3 py-1.5 rounded-lg text-[var(--text-muted)] hover:text-[var(--text-main)] transition-all';
                content.classList.add('hidden');
            }
        }
    });
};

// ====================== PRICING TOGGLE ======================
let isAnnualBilling = false;

window.toggleBillingCycle = function () {
    isAnnualBilling = !isAnnualBilling;

    const growthPrice  = document.getElementById('price-growth');
    const growthPeriod = document.getElementById('period-growth');
    const agencyPrice  = document.getElementById('price-agency');
    const agencyPeriod = document.getElementById('period-agency');
    const toggleDot    = document.getElementById('pricing-toggle-dot');

    if (toggleDot) {
        toggleDot.style.transform = isAnnualBilling ? 'translateX(24px)' : 'translateX(0px)';
    }

    if (growthPrice && growthPeriod) {
        growthPrice.textContent  = isAnnualBilling ? '$15' : '$19';
        growthPeriod.textContent = isAnnualBilling ? '/ month (billed annually)' : '/ month';
    }

    if (agencyPrice && agencyPeriod) {
        agencyPrice.textContent  = isAnnualBilling ? '$39' : '$49';
        agencyPeriod.textContent = isAnnualBilling ? '/ month (billed annually)' : '/ month';
    }
};

// ====================== ROI CALCULATOR + MOBILE MENU ======================
document.addEventListener('DOMContentLoaded', () => {

    // Theme buttons
    document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            toggleTheme();
        });
    });
    updateThemeButtons();

    // ROI Calculator
    const clientsSlider = document.getElementById('roi-clients-slider');
    const rateSlider    = document.getElementById('roi-rate-slider');
    const clientsVal    = document.getElementById('roi-clients-val');
    const rateVal       = document.getElementById('roi-rate-val');
    const annualRevEl   = document.getElementById('roi-annual-rev');
    const hoursSavedEl  = document.getElementById('roi-hours-saved');

    function formatCurrency(num) {
        return '$' + Number(num).toLocaleString('en-US');
    }

    function updateRoiCalculations() {
        if (!clientsSlider || !rateSlider) return;

        const clients = parseInt(clientsSlider.value, 10) || 20;
        const rate    = parseInt(rateSlider.value, 10) || 2500;

        if (clientsVal) clientsVal.textContent = `${clients} Client${clients === 1 ? '' : 's'}`;
        if (rateVal)    rateVal.textContent    = `${formatCurrency(rate)} / mo`;

        if (annualRevEl) annualRevEl.textContent = formatCurrency(clients * rate * 12);
        if (hoursSavedEl) hoursSavedEl.textContent = `~${Math.round(clients * 0.75)} hrs / mo`;
    }

    if (clientsSlider && rateSlider) {
        clientsSlider.addEventListener('input', updateRoiCalculations);
        rateSlider.addEventListener('input', updateRoiCalculations);
        updateRoiCalculations();
    }

    // Mobile Menu
    const mobileBtn    = document.getElementById('mobile-menu-toggle-btn');
    const mobileDrawer = document.getElementById('mobile-menu-drawer');

    if (mobileBtn && mobileDrawer) {
        mobileBtn.addEventListener('click', () => {
            mobileDrawer.classList.toggle('hidden');
        });
    }
});

