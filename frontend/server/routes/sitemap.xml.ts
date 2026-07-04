function escapeXml(value: string): string {
  return value
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
}

export default defineEventHandler((event) => {
  const config = useRuntimeConfig()
  const base = (config.public.appUrl as string).replace(/\/$/, '')

  const sitemaps = [
    `${base}/sitemap-listings/1`,
    `${base}/sitemap-categories.xml`,
  ]

  const xml = `<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${sitemaps
  .map(
    (loc) => `  <sitemap>
    <loc>${escapeXml(loc)}</loc>
  </sitemap>`,
  )
  .join('\n')}
</sitemapindex>`

  setHeader(event, 'Content-Type', 'application/xml; charset=utf-8')
  return xml
})
