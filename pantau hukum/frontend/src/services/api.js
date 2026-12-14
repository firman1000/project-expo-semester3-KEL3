const API_URL = 'http://localhost:8000/routes'

export async function apiRequest(endpoint, options = {}) {
  const response = await fetch(`${API_URL}/${endpoint}`, {
    ...options,
    credentials: 'include',
    headers: {
      'Content-Type': 'application/json',
      ...options.headers
    }
  })

  const result = await response.json()

  if (!response.ok) {
    throw new Error(result.pesan || 'Terjadi kesalahan pada server.')
  }

  return result
}
