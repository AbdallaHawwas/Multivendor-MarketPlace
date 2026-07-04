import { getDemoData } from '~/mocks/mock-api'

/** Direct access to static demo data (same source as mock API). */
export function useDemoData() {
  return getDemoData()
}
