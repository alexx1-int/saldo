import { createIcons, ChevronDown, LogOut, ArrowRight, Wallet, ChevronLeft, ChevronRight, CalendarDays, ArrowLeft, Plus, Trash2, Coffee, ShoppingBasket, ShoppingBag, Briefcase, Popcorn, HeartPulse, House, Bus, Target, Check, Pencil, ArrowDownLeft, ArrowUpRight } from 'lucide';

createIcons({ icons: { ChevronDown, LogOut, ArrowRight, Wallet, ChevronLeft, ChevronRight, CalendarDays, ArrowLeft, Plus, Trash2, Coffee, ShoppingBasket, ShoppingBag, Briefcase, Popcorn, HeartPulse, House, Bus, Target, Check, Pencil, ArrowDownLeft, ArrowUpRight } });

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
