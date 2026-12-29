const API_URL = 'http://localhost:8000/routes'

export async function apiRequest(endpoint, options = {}) {
  const headers = { ...options.headers }

  if (!(options.body instanceof FormData)) {
    headers['Content-Type'] = 'application/json'
  }

  const response = await fetch(`${API_URL}/${endpoint}`, {
    ...options,
    credentials: 'include',
    headers
  })

  const result = await response.json()

  if (!response.ok) {
    throw new Error(result.pesan || 'Terjadi kesalahan pada server.')
  }

  return result
}

export function parseWaktuIndonesia(tanggal) {
  if (!tanggal) return null

  const nilai = String(tanggal).trim()
  if (/[zZ]|[+-]\d{2}:?\d{2}$/.test(nilai)) {
    const date = new Date(nilai)
    return Number.isNaN(date.getTime()) ? null : date
  }

  const date = new Date(nilai.includes('T') ? `${nilai}+07:00` : `${nilai.replace(' ', 'T')}+07:00`)
  return Number.isNaN(date.getTime()) ? null : date
}

export function zonaWaktuIndonesia() {
  const zona = Intl.DateTimeFormat().resolvedOptions().timeZone

  if (zona === 'Asia/Makassar' || zona === 'Asia/Dili') {
    return { label: 'WITA', zone: 'Asia/Makassar' }
  }
  if (zona === 'Asia/Jayapura') {
    return { label: 'WIT', zone: 'Asia/Jayapura' }
  }
  return { label: 'WIB', zone: 'Asia/Jakarta' }
}

export function formatWaktuIndonesia(tanggal, opsi = {}) {
  const date = parseWaktuIndonesia(tanggal)
  if (!date) return '—'

  const zona = zonaWaktuIndonesia()
  return date.toLocaleTimeString('id-ID', {
    timeZone: zona.zone,
    hour: '2-digit',
    minute: '2-digit',
    hour12: false,
    ...opsi
  }) + ` ${zona.label}`
}

export function formatTanggalWaktuIndonesia(tanggal) {
  const date = parseWaktuIndonesia(tanggal)
  if (!date) return '—'

  const zona = zonaWaktuIndonesia()
  const tanggalFormat = date.toLocaleDateString('id-ID', {
    timeZone: zona.zone,
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  })
  const waktuFormat = formatWaktuIndonesia(tanggal)
  return `${tanggalFormat}\n${waktuFormat}`
}
