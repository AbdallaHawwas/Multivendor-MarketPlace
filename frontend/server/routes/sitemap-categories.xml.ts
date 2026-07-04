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
    <changefreq>weekly</changefreq>
    <priority>0.7</priority>
  </url>`
}

export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig()
  const base = (config.public.appUrl as string).replace(/\/$/, '')
  const apiBase = config.public.siteApiBase as string

  let categories: { slug: string; updated_at?: string }[] = []

  try {
    const res = await $fetch<{ data: { slug: string; updated_at?: string }[] }>(
      `${apiBase.replace(/\/$/, '')}/sitemap/categories`,
      { headers: { Accept: 'application/json' } },
    )
    categories = res.data ?? []
  } catch {
    categories = []
  }

  const staticPages = ['', '/search']
  const urls: string[] = []

  for (const page of staticPages) {
    for (const locale of ['en', 'ar']) {
      urls.push(urlEntry(`${base}/${locale}${page}`))
    }
  }

  for (const cat of categories) {
    for (const locale of ['en', 'ar']) {
      urls.push(urlEntry(`${base}/${locale}/categories/${cat.slug}`, cat.updated_at?.split('T')[0]))
    }
  }

  const xml = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls.join('\n')}
</urlset>`

  setHeader(event, 'Content-Type', 'application/xml; charset=utf-8')
  return xml
})
