'use client'

import { useState, useEffect } from 'react'
import { Save, Plus, Trash2, Check } from 'lucide-react'

const STORAGE_KEY = 'interloft-ambiance-v3'
const DEFAULT_AMBIANCE = 'ivoire'

const AMBIANCES = [
  {
    id: 'ivoire',
    name: 'Ivoire',
    desc: 'Blanc chaud',
    from: '#F8F5F0',
    to: '#EDE7DC',
  },
  {
    id: 'creme',
    name: 'Crème',
    desc: 'Douceur sablée',
    from: '#F2EDE4',
    to: '#DDD3C5',
  },
  {
    id: 'lin',
    name: 'Lin',
    desc: 'Naturel tendre',
    from: '#E8E0D5',
    to: '#D4C8B8',
  },
  {
    id: 'greige',
    name: 'Greige',
    desc: 'Chaleur profonde',
    from: '#D9CFBF',
    to: '#C5B9A5',
  },
]

const defaultSettings = {
  phone: '+212 660-252070',
  email: 'contact@interloft.ma',
  instagram: 'https://instagram.com/interloft',
  whatsapp: '212660252070',
  footer_text: 'Interloft',
  showrooms: ['Casablanca (en cours)', 'Marrakech (en cours)', 'Rabat (en cours)'],
}

export default function AdminParametres() {
  const [settings, setSettings] = useState(defaultSettings)
  const [saved, setSaved] = useState(false)
  const [activeAmbiance, setActiveAmbiance] = useState(DEFAULT_AMBIANCE)
  const [ambianceSaved, setAmbianceSaved] = useState(false)

  // Load saved ambiance on mount
  useEffect(() => {
    try {
      const saved = localStorage.getItem(STORAGE_KEY)
      if (saved && AMBIANCES.find(a => a.id === saved)) {
        setActiveAmbiance(saved)
      }
    } catch {}
  }, [])

  function handleSelectAmbiance(id: string) {
    setActiveAmbiance(id)
    // Apply immediately on the page
    document.documentElement.setAttribute('data-ambiance', id)
  }

  function handleSaveAmbiance() {
    try {
      localStorage.setItem(STORAGE_KEY, activeAmbiance)
    } catch {}
    document.documentElement.setAttribute('data-ambiance', activeAmbiance)
    setAmbianceSaved(true)
    setTimeout(() => setAmbianceSaved(false), 2500)
  }

  function handleSave() {
    // In production: save to Supabase/DB
    setSaved(true)
    setTimeout(() => setSaved(false), 2500)
  }

  function addShowroom() {
    setSettings(s => ({ ...s, showrooms: [...s.showrooms, ''] }))
  }

  function updateShowroom(i: number, val: string) {
    setSettings(s => ({ ...s, showrooms: s.showrooms.map((r, idx) => idx === i ? val : r) }))
  }

  function removeShowroom(i: number) {
    setSettings(s => ({ ...s, showrooms: s.showrooms.filter((_, idx) => idx !== i) }))
  }

  return (
    <div className="p-6 md:p-10 pt-20 md:pt-10 max-w-2xl">
      <div className="flex items-center justify-between mb-8">
        <div>
          <h1 className="font-serif text-3xl font-light tracking-wide text-foreground mb-1">Paramètres</h1>
          <p className="text-sm font-sans text-foreground/40 font-light">Informations de contact, branding et ambiance.</p>
        </div>
        <button
          onClick={handleSave}
          className={`flex items-center gap-2 px-4 py-2.5 text-sm font-sans font-light tracking-wide rounded-lg transition-all ${
            saved ? 'bg-green-600 text-white' : 'bg-black text-white hover:bg-black/80'
          }`}
        >
          <Save size={15} strokeWidth={1.5} />
          {saved ? 'Enregistré !' : 'Enregistrer'}
        </button>
      </div>

      <div className="flex flex-col gap-6">

        {/* ── Ambiance (Color Theme) ── */}
        <div className="bg-white rounded-xl border border-black/8 p-6">
          <div className="flex items-center justify-between mb-5">
            <h2 className="text-[10px] tracking-[0.25em] uppercase font-sans text-foreground/35">Ambiance — Thème de couleur</h2>
            <button
              onClick={handleSaveAmbiance}
              className={`flex items-center gap-1.5 px-3 py-1.5 text-[10px] tracking-[0.15em] uppercase font-sans rounded-lg transition-all ${
                ambianceSaved ? 'bg-green-600 text-white' : 'bg-black/8 text-foreground/60 hover:bg-black/12 hover:text-foreground'
              }`}
            >
              {ambianceSaved ? <Check size={11} strokeWidth={2} /> : <Save size={11} strokeWidth={1.5} />}
              {ambianceSaved ? 'Appliqué' : 'Appliquer'}
            </button>
          </div>
          <p className="text-xs font-sans text-foreground/40 font-light mb-4 leading-relaxed">
            Choisissez l'ambiance de couleur affichée sur l'ensemble du site. Ce réglage remplace le sélecteur frontal.
          </p>
          <div className="grid grid-cols-2 gap-3">
            {AMBIANCES.map((amb) => {
              const isActive = activeAmbiance === amb.id
              return (
                <button
                  key={amb.id}
                  onClick={() => handleSelectAmbiance(amb.id)}
                  className={`flex items-center gap-3 w-full px-3 py-3 border rounded-lg transition-all cursor-pointer text-left ${
                    isActive
                      ? 'border-foreground/40 bg-foreground/[0.03] shadow-sm'
                      : 'border-black/8 hover:border-foreground/20 hover:bg-foreground/[0.02]'
                  }`}
                >
                  {/* Gradient swatch */}
                  <div
                    className="w-10 h-8 flex-shrink-0 rounded border border-black/10"
                    style={{
                      background: `linear-gradient(135deg, ${amb.from} 0%, ${amb.to} 100%)`,
                    }}
                  />
                  <div className="flex-1 min-w-0">
                    <p className="font-sans text-[11px] font-medium tracking-wide text-foreground">
                      {amb.name}
                    </p>
                    <p className="font-sans text-[9px] tracking-[0.1em] text-muted-foreground mt-0.5">
                      {amb.desc}
                    </p>
                  </div>
                  {isActive && (
                    <div className="w-2 h-2 rounded-full bg-foreground flex-shrink-0" />
                  )}
                </button>
              )
            })}
          </div>
        </div>

        {/* Contact */}
        <Section title="Contact">
          <Field label="Téléphone" value={settings.phone} onChange={v => setSettings(s => ({ ...s, phone: v }))} />
          <Field label="Email" value={settings.email} onChange={v => setSettings(s => ({ ...s, email: v }))} />
          <Field label="WhatsApp (numéro sans +)" value={settings.whatsapp} onChange={v => setSettings(s => ({ ...s, whatsapp: v }))} />
        </Section>

        {/* Réseaux sociaux */}
        <Section title="Réseaux sociaux">
          <Field label="Lien Instagram" value={settings.instagram} onChange={v => setSettings(s => ({ ...s, instagram: v }))} />
        </Section>

        {/* Showrooms */}
        <Section title="Showrooms">
          <div className="flex flex-col gap-3">
            {settings.showrooms.map((room, i) => (
              <div key={i} className="flex items-center gap-2">
                <input
                  type="text"
                  value={room}
                  onChange={e => updateShowroom(i, e.target.value)}
                  className="flex-1 px-3 py-2.5 bg-[#f7f6f4] border border-black/10 rounded-lg text-sm font-sans font-light text-foreground focus:outline-none focus:border-black/30 transition-colors"
                  placeholder="Ex: Casablanca — Maarif"
                />
                <button
                  onClick={() => removeShowroom(i)}
                  className="p-2 rounded-lg text-foreground/40 hover:text-red-600 hover:bg-red-50 transition-colors"
                >
                  <Trash2 size={14} strokeWidth={1.5} />
                </button>
              </div>
            ))}
            <button
              onClick={addShowroom}
              className="flex items-center gap-2 text-sm font-sans font-light text-foreground/40 hover:text-foreground transition-colors"
            >
              <Plus size={14} strokeWidth={1.5} />
              Ajouter un showroom
            </button>
          </div>
        </Section>

        {/* Footer */}
        <Section title="Footer">
          <Field label="Texte copyright" value={settings.footer_text} onChange={v => setSettings(s => ({ ...s, footer_text: v }))} />
        </Section>
      </div>
    </div>
  )
}

function Section({ title, children }: { title: string; children: React.ReactNode }) {
  return (
    <div className="bg-white rounded-xl border border-black/8 p-6">
      <h2 className="text-[10px] tracking-[0.25em] uppercase font-sans text-foreground/35 mb-5">{title}</h2>
      <div className="flex flex-col gap-4">{children}</div>
    </div>
  )
}

function Field({ label, value, onChange }: { label: string; value: string; onChange: (v: string) => void }) {
  return (
    <div>
      <label className="block text-[10px] tracking-[0.2em] uppercase font-sans text-foreground/40 mb-2">{label}</label>
      <input
        type="text"
        value={value}
        onChange={e => onChange(e.target.value)}
        className="w-full px-3 py-2.5 bg-[#f7f6f4] border border-black/10 rounded-lg text-sm font-sans font-light text-foreground focus:outline-none focus:border-black/30 transition-colors"
      />
    </div>
  )
}
