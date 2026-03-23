import { getGlobalSettings } from '@/lib/data-client'
import NavbarClient from './navbar-client'
import { createClient } from '@/lib/supabase/server'

export default async function Navbar() {
  const globals = await getGlobalSettings()

  let isAdmin = false
  try {
    const supabase = await createClient()
    if (supabase) {
      const { data } = await supabase.auth.getUser()
      if (data?.user) {
        isAdmin =
          data.user.user_metadata?.is_admin === true ||
          data.user.user_metadata?.is_admin === 'true'
      }
    }
  } catch {}

  return <NavbarClient uiStrings={globals.ui_strings} isAdmin={isAdmin} />
}
