import type { APIRoute } from 'astro';
import { getCollection } from 'astro:content';
import { url } from '../../data/url';
import { blogFeaturedImage } from '../../lib/featuredImage';

export const GET: APIRoute = async () => {
  const posts = (await getCollection('blog', (p) => !p.data.draft)).sort(
    (a, b) => b.data.pubDate.valueOf() - a.data.pubDate.valueOf()
  );
  const items = posts.map((p) => {
    const img = blogFeaturedImage(p.id, p.data.featuredImage);
    return {
      id: p.id,
      t: p.data.title,
      d: p.data.description,
      dt: p.data.pubDate.toLocaleDateString('en-US', { timeZone: 'UTC', year: 'numeric', month: 'short', day: 'numeric' }),
      c: p.data.tags.includes('ai-news') ? 'ai-news' : (p.data.category ?? ''),
      img: img ? url(img) : '',
      href: url(`/blog/${p.id}/`),
    };
  });
  return new Response(JSON.stringify(items), {
    headers: { 'Content-Type': 'application/json; charset=utf-8' },
  });
};
