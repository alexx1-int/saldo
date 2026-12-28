import {
    createIcons, Wallet, ChevronDown, ChevronLeft, ChevronRight, LogOut, CalendarDays, ArrowLeft,
    ArrowRight, Plus, ArrowDownLeft, ArrowUpRight, Trash2, Bell, Pencil, Target, Check, Coffee,
    ShoppingBasket, ShoppingBag, Briefcase, Popcorn, HeartPulse, House, Bus,
} from 'lucide';

createIcons({ icons: {
    Wallet, ChevronDown, ChevronLeft, ChevronRight, LogOut, CalendarDays, ArrowLeft, ArrowRight,
    Plus, ArrowDownLeft, ArrowUpRight, Trash2, Bell, Pencil, Target, Check, Coffee, ShoppingBasket,
    ShoppingBag, Briefcase, Popcorn, HeartPulse, House, Bus,
} });

document.querySelector('[data-demo]')?.addEventListener('click', () => {
    document.getElementById('email').value = 'demo@example.test';
    document.getElementById('password').value = 'Budget2026';
});

const month = document.querySelector('[data-month]');
month?.addEventListener('change', () => {
    if (!month.value || !month.validity.valid) return;
    const url = new URL(location.href);
    url.searchParams.set('month', month.value);
    url.searchParams.delete('page');
    location.assign(url);
});

const type = document.getElementById('type');
if (type) {
    const updateLimit = () => {
        document.getElementById('limit-box').hidden = type.value === 'income';
    };
    type.addEventListener('change', updateLimit);
    updateLimit();
}
document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

const chart = document.querySelector('[data-parts]');
if (chart) {
    const palette = ['#137e65', '#90c28b', '#f3bd55', '#7889da', '#ed9377', '#60b2c5'];
    const values = JSON.parse(chart.dataset.parts);
    const total = values.reduce((sum, value) => sum + value, 0);
    const colors = document.querySelectorAll('.legend .dot');
    const context = chart.getContext('2d');
    context.lineWidth = 68;
    let angle = -Math.PI / 2;
    values.forEach((value, i) => {
        const color = palette[i] ?? 'hsl(' + (i * 137.5 % 360) + ' 55% 52%)';
        const arc = 2 * Math.PI * value / total;
        const gap = values.length === 1 ? 0 : Math.min(arc / 6, 0.012);
        colors[i].style.background = color;
        context.beginPath();
        context.strokeStyle = color;
        context.arc(250, 250, 213, angle + gap, angle + arc - gap);
        context.stroke();
        angle += arc;
    });
}
