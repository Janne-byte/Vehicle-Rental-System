/**
 * Format a decimal money string for display, e.g. "60000.00" → "MWK 60,000.00".
 * Works on the string's digits so no floating-point rounding is involved.
 */
export function formatMoney(
    amount: string | null | undefined,
    currency = 'MWK',
): string {
    if (amount === null || amount === undefined || amount === '') {
        return '—';
    }

    const negative = amount.startsWith('-');
    const [whole, fraction = ''] = amount.replace('-', '').split('.');
    const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

    return `${negative ? '-' : ''}${currency} ${grouped}.${fraction.padEnd(2, '0').slice(0, 2)}`;
}

/** "2026-12-11" or an ISO datetime → "11 Dec 2026". */
export function formatDate(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    const date = new Date(value.length === 10 ? `${value}T00:00:00` : value);

    return date.toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

/** ISO datetime → "11 Dec 2026, 14:05". */
export function formatDateTime(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

export function formatNumber(value: number): string {
    return value.toLocaleString('en-GB');
}

/** "pending_payment" → "Pending payment". */
export function humanize(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    const text = value.replace(/_/g, ' ');

    return text.charAt(0).toUpperCase() + text.slice(1);
}
