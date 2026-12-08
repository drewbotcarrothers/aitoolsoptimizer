import type { APIRoute } from 'astro';
import { getCollection } from 'astro:content';
import { categories, SITE } from '../data/categories';
import { getAiNews } from '../data/aiNews';
import modelsData from '../data/models.json';
import { byPopularity } from '../data/popularity';

export const GET: APIRoute = async ({ site }) => {
  const base = import.meta.env.BASE_URL.replace(/\/$/, '');
  const abs = (p: string) => new URL(base + p, site).href;
  const tools = (await getCollection('tools')).sort(byPopularity);
  const news = (await getAiNews()).slice(0, 10);

  const lines: string[] = [
    `# ${SITE.name}`,
    '',
    `> ${SITE.tagline} Curated directory of ${tools.length} AI tools with official pricing, free plans and features, a ${modelsData.models.length}-model frontier AI comparison table (updated ${modelsData.lastUpdated}), and daily AI news roundups.`,
    '',
    '## Core Pages',
    `- [Home](${abs('/')}): Overview of AI tools, categories, frontier models and latest guides.`,
    `- [AI Tools Directory](${abs('/tools/')}): Searchable directory of ${tools.length} AI tools across ${Object.keys(categories).length} categories.`,
    `- [Frontier AI Models Comparison](${abs('/models/')}): Release dates, context windows, open-weight status and USD API prices per 1M tokens for ${modelsData.models.length} models.`,
    `- [LLM API Cost Calculator](${abs('/calculators/llm-api-cost/')}): Interactive monthly and annual token cost calculator comparing 25 frontier AI models.`,
    `- [AI Subscription Stack Optimizer](${abs('/tools/stack-optimizer/')}): Interactive audit to detect overlapping AI subscriptions and calculate annual savings.`,
    `- [AI Tool Finder Quiz](${abs('/finder/')}): 4-step interactive quiz returning a ranked top-6 shortlist from ${tools.length} verified AI tools.`,
    `- [AI Price-Change Tracker](${abs('/price-tracker/')}): Verified timeline of AI API price drops, promo expirations, and subscription changes.`,
    `- [State of AI API Pricing Study](${abs('/blog/state-of-ai-api-pricing/')}): Original analysis of the 100x price gap across 25 frontier models and 14 labs.`,
    `- [AI Videos](${abs('/videos/')}): Short plain-English video breakdowns of new models, API pricing math, and AI news.`,
    `- [Daily AI News](${abs('/ai-news/')}): Daily afternoon roundups of AI launches, policy and industry news.`,
    `- [Blog & Guides](${abs('/blog/')}): Comparisons, pricing explainers and practical AI guides.`,
    `- [How We Research](${abs('/methodology/')}): Sourcing, pricing verification and editorial standards.`,
    `- [RSS Feed (All Posts)](${abs('/rss.xml')}) | [RSS Feed (AI News)](${abs('/ai-news/rss.xml')})`,
    '',
    '## Tool Categories',
    ...Object.entries(categories).map(
      ([slug, c]) => `- [${c.name}](${abs(`/tools/category/${slug}/`)}): ${c.blurb}`
    ),
    '',
    '## Most Popular AI Tools',
    ...tools.slice(0, 25).map(
      (t) => `- [${t.data.name}](${abs(`/tools/${t.id}/`)}): ${t.data.tagline}${t.data.startingPrice ? ` (${t.data.startingPrice})` : ''}`
    ),
    '',
    '## Latest Daily AI News',
    ...news.map((p) => `- [${p.data.title}](${abs(`/blog/${p.id}/`)}): ${p.data.description}`),
    '',
  ];

  return new Response(lines.join('\n'), {
    headers: { 'Content-Type': 'text/plain; charset=utf-8' },
  });
};
