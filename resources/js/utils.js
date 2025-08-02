// Utility function to format currency to Tanzanian Shilling (TZS)
export function formatTZS(value) {
  if (typeof value !== 'number') value = Number(value) || 0;
  return new Intl.NumberFormat('en-TZ', { style: 'currency', currency: 'TZS', minimumFractionDigits: 0 }).format(value);
}

// Utility function to format a date (e.g., created_at) in a readable format
export function formatDate(dateString) {
  if (!dateString) return '';
  const date = new Date(dateString);
  if (isNaN(date)) return dateString;
  return new Intl.DateTimeFormat('en-GB', {
    year: 'numeric',
    month: 'short',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  }).format(date);
}
