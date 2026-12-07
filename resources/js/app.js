import Alpine from 'alpinejs';
import { registerPropertyMedia } from './property-media';
import Chart from 'chart.js/auto';
import {
    createIcons, Activity, AlertTriangle, Archive, ArrowUpRight, BarChart2,
    Building2, Check, CheckCircle2, CircleUser, ClipboardList, Compass, Cpu,
    Download, FileBarChart2, FileSearch, FileSpreadsheet, FlaskConical,
    GitCompare, Inbox, LogOut, Menu, Moon, PanelLeft, Pencil, Plus,
    RefreshCw, ScanText, Search, SearchX, ShieldCheck, SlidersHorizontal,
    Sparkles, Sun, UserPlus, Users, X,
} from 'lucide';

const icons = {
    Activity, AlertTriangle, Archive, ArrowUpRight, BarChart2, Building2,
    Check, CheckCircle2, CircleUser, ClipboardList, Compass, Cpu, Download,
    FileBarChart2, FileSearch, FileSpreadsheet, FlaskConical, GitCompare,
    Inbox, LogOut, Menu, Moon, PanelLeft, Pencil, Plus, RefreshCw, ScanText,
    Search, SearchX, ShieldCheck, SlidersHorizontal, Sparkles, Sun, UserPlus, Users, X,
};

window.Alpine = Alpine;
window.Chart = Chart;
window.refreshIcons = () => createIcons({ icons, attrs: { 'aria-hidden': 'true' } });

Alpine.data('appShell', () => ({
    sidebarOpen: false,
    collapsed: false,
    mobile: window.innerWidth < 1024,
    dark: document.documentElement.classList.contains('dark'),
    init() {
        try { this.collapsed = localStorage.getItem('ardila_sidebar') === 'collapsed'; } catch {}
        window.addEventListener('resize', () => { this.mobile = window.innerWidth < 1024; if (!this.mobile) this.sidebarOpen = false; });
    },
    toggleCollapsed() {
        this.collapsed = !this.collapsed;
        try { localStorage.setItem('ardila_sidebar', this.collapsed ? 'collapsed' : 'expanded'); } catch {}
    },
    openSidebar() {
        this.sidebarOpen = true;
        this.$nextTick(() => this.$refs.sidebar.querySelector('a, button').focus());
    },
    closeSidebar() {
        this.sidebarOpen = false;
        this.$nextTick(() => this.$refs.menuButton?.focus());
    },
    trapSidebar(event) {
        if (!this.mobile || !this.sidebarOpen || event.key !== 'Tab') return;
        const items = [...this.$refs.sidebar.querySelectorAll('a, button')].filter(el => el.getClientRects().length);
        const target = event.shiftKey && document.activeElement === items[0] ? items.at(-1)
            : !event.shiftKey && document.activeElement === items.at(-1) ? items[0] : null;
        if (target) { event.preventDefault(); target.focus(); }
    },
}));

// Theme store (Light Editorial A <-> Obsidian Dark B)
window.ardilaTheme = {
    get() {
        return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    },
    toggle() {
        const isDark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('ardila_theme', isDark ? 'dark' : 'light'); } catch {}
        window.dispatchEvent(new CustomEvent('ardila-theme-changed', { detail: { theme: isDark ? 'dark' : 'light' } }));
        return isDark ? 'dark' : 'light';
    },
};

registerPropertyMedia(Alpine);
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    window.refreshIcons();
});
