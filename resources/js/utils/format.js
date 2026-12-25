export function shortenAddress(address, start = 6, end = 4) {
    if (!address) return 'Not deployed';
    if (address.length <= start + end + 2) return address;
    return `${address.slice(0, start)}...${address.slice(-end)}`;
}

export function formatUsd(value, compact = true) {
    const num = Number(value || 0);
    if (!Number.isFinite(num)) return '$0';
    if (compact) {
        if (num >= 1_000_000_000) return `$${(num / 1_000_000_000).toFixed(2)}B`;
        if (num >= 1_000_000) return `$${(num / 1_000_000).toFixed(2)}M`;
        if (num >= 1_000) return `$${(num / 1_000).toFixed(1)}K`;
    }
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: num < 0.01 && num > 0 ? 6 : 2,
    }).format(num);
}

export function formatPrice(value) {
    const num = Number(value || 0);
    if (num === 0) return '$0.00';
    if (num < 0.0001) return `$${num.toFixed(8).replace(/0+$/, '')}`;
    if (num < 1) return `$${num.toFixed(4)}`;
    return `$${num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 4 })}`;
}

export function formatSupply(value) {
    const raw = String(value || '0').replace(/[^0-9]/g, '');
    if (!raw) return '0';
    try {
        const n = BigInt(raw);
        if (n >= 1_000_000_000_000n) return `${Number(n / 1_000_000_000n) / 1000}T`;
        if (n >= 1_000_000_000n) return `${(Number(n / 1_000_000n) / 1000).toFixed(2).replace(/\.00$/, '')}B`;
        if (n >= 1_000_000n) return `${(Number(n / 1_000n) / 1000).toFixed(2).replace(/\.00$/, '')}M`;
        return n.toLocaleString('en-US');
    } catch {
        return raw;
    }
}

export function formatNumber(value) {
    const num = Number(value || 0);
    if (!Number.isFinite(num)) return '0';
    return num.toLocaleString('en-US', { maximumFractionDigits: 4 });
}

export function timeRemaining(dateStr) {
    if (!dateStr) return 'TBD';
    const diff = new Date(dateStr).getTime() - Date.now();
    if (diff <= 0) return 'Ended';
    const days = Math.floor(diff / 86400000);
    const hours = Math.floor((diff % 86400000) / 3600000);
    const mins = Math.floor((diff % 3600000) / 60000);
    if (days > 0) return `${days}d ${hours}h left`;
    if (hours > 0) return `${hours}h ${mins}m left`;
    return `${mins}m left`;
}

export function timeAgo(dateStr) {
    if (!dateStr) return '';
    const diff = Math.floor((Date.now() - new Date(dateStr).getTime()) / 1000);
    if (diff < 60) return 'Just now';
    if (diff < 3600) return `${Math.floor(diff / 60)}m ago`;
    if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
    return `${Math.floor(diff / 86400)}d ago`;
}

export function explorerAddressUrl(chain, address) {
    if (!chain?.explorer_url || !address) return null;
    return `${chain.explorer_url.replace(/\/$/, '')}/address/${address}`;
}

export function explorerTxUrl(chain, txHash) {
    if (!chain?.explorer_url || !txHash) return null;
    return `${chain.explorer_url.replace(/\/$/, '')}/tx/${txHash}`;
}

export const LOGO_GRADIENTS = [
    { label: 'Lunar Violet', class: 'from-violet-600 via-indigo-500 to-cyan-400' },
    { label: 'Cobalt Orbit', class: 'from-blue-600 via-indigo-600 to-violet-500' },
    { label: 'Solar Flare', class: 'from-amber-500 via-orange-500 to-rose-500' },
    { label: 'Neon Pulse', class: 'from-purple-600 via-fuchsia-500 to-pink-500' },
    { label: 'Cyber Mint', class: 'from-emerald-500 via-teal-500 to-cyan-500' },
    { label: 'Arctic Wave', class: 'from-cyan-500 via-sky-500 to-indigo-600' },
];
