function escapeXml(value: string): string {
  return value
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
}

function urlEntry(loc: string, lastmod?: string): string {
  return `  <url>
    <loc>${escapeXml(loc)}</loc>${lastmod ? `\n    <lastmod>${escapeXml(lastmod)}</lastmod>` : ''}
    <changefreq>daily</changefreq>
    <priority>0.8</priority>
  </url>`
}

export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()
  const base = (config.public.appUrl as string).replace(/\/$/, '')
  const page = Number(getRouterParam(event, 'page') || '1')
  const apiBase = config.public.siteApiBase as string

  let entries: { slug: string; updated_at?: string }[] = []

  try {
    const res = await $fetch<{ data: { slug: string; updated_at?: string }[] }>(
      `${apiBase.replace(/\/$/, '')}/sitemap/listings?page=${page}`,
      { headers: { Accept: 'application/json' } },
    )
    entries = res.data ?? []
  } catch {
    entries = []
  }

  const urls = entries.flatMap((item) =>
    ['en', 'ar'].map((locale) => {
      const loc = `${base}/${locale}/listings/${item.slug}`
      const lastmod = item.updated_at?.split('T')[0]
      return urlEntry(loc, lastmod)
    }),
  )

  const xml = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
${urls.join('\n')}
</urlset>`

  setHeader(event, 'Content-Type', 'application/xml; charset=utf-8')
  return xml
})
