const API_URL = 'http://localhost/pantau-backend/routes'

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
