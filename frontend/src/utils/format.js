export function formatCurrency (value) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR'
    }).format(value)
} 

export function formatDate (value) {
    return new Date(value).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    })
}

export function formatDateTime (value) {
    return new Date(value).toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

export function calculatePrecentage (collected, target) {
    if (!target || target <= 0) return 0
    const result = (collected / target) * 100
    return result < 1 ? Number(result.toFixed(1)) : Math.min(Math.round(result), 100)
}

export function estimateGoal (nominal, amount, target) {
    const remainder = Math.max(0, target - amount)
    return Math.ceil(remainder / nominal)
}