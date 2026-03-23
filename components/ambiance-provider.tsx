'use client'

import { useEffect } from 'react'

const STORAGE_KEY = 'interloft-ambiance-v3'
const DEFAULT_AMBIANCE = 'ivoire'
const VALID = ['ivoire', 'creme', 'lin', 'greige']

export default function AmbianceProvider() {
  useEffect(() => {
    try {
      const saved = localStorage.getItem(STORAGE_KEY)
      const id = saved && VALID.includes(saved) ? saved : DEFAULT_AMBIANCE
      document.documentElement.setAttribute('data-ambiance', id)
    } catch {
      document.documentElement.setAttribute('data-ambiance', DEFAULT_AMBIANCE)
    }
  }, [])

  return null
}
