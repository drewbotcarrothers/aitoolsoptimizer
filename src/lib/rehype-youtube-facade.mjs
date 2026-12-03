// Turns the pipeline's `<div class="video-embed"><iframe src="https://www.youtube-nocookie.com/embed/ID">` markup
// into a click-to-load facade (poster image + play button). The real iframe is only created on click,
// so no YouTube JavaScript loads with the page. A plain watch link stays in the HTML as a no-JS fallback.
const EMBED_RE = /^https:\/\/www\.youtube(?:-nocookie)?\.com\/embed\/([A-Za-z0-9_-]{11})(?:[?#].*)?$/;

const walk = (node, fn) => {
  if (!node || !Array.isArray(node.children)) return;
  node.children.forEach((child, i) => {
    const replacement = child.type === 'element' ? fn(child) : null;
    if (replacement) node.children[i] = replacement;
    else walk(child, fn);
  });
};

const el = (tagName, properties = {}, children = []) => ({ type: 'element', tagName, properties, children });
const text = (value) => ({ type: 'text', value });

const findIframe = (node) => {
  if (node.type === 'element' && node.tagName === 'iframe') return node;
  for (const c of node.children || []) { const f = findIframe(c); if (f) return f; }
  return null;
};

const esc = (v) => String(v).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const unesc = (v) => String(v).replace(/&quot;/g, '"').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&amp;/g, '&');
// Markdown keeps the pipeline's HTML block as a raw node: rewrite the whole <div class="video-embed">…</div> string.
const RAW_RE = /<div class="video-embed"[^>]*>\s*<iframe\b[^>]*?\bsrc="(https:\/\/www\.youtube(?:-nocookie)?\.com\/embed\/([A-Za-z0-9_-]{11})(?:[?#][^"]*)?)"[^>]*>\s*<\/iframe>\s*<\/div>/g;
const rawFacade = (block, id) => {
  const t = /\btitle="([^"]*)"/.exec(block);
  const title = t ? unesc(t[1]) : 'YouTube video';
  return `<div class="yt-facade" data-yt-id="${id}" data-yt-title="${esc(title)}"><a class="yt-facade-link" href="https://www.youtube.com/watch?v=${id}" target="_blank" rel="noopener noreferrer"><img src="https://i.ytimg.com/vi/${id}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async"><span class="yt-facade-play" aria-hidden="true"></span><span class="yt-facade-label">Watch: ${esc(title)}</span></a></div>`;
};

export function rehypeYoutubeFacade() {
  return (tree) => {
    (function fixRaw(n) {
      for (const c of n.children || []) {
        if (c.type === 'raw' && typeof c.value === 'string' && c.value.includes('video-embed')) {
          c.value = c.value.replace(RAW_RE, (block, _src, id) => rawFacade(block, id));
        } else fixRaw(c);
      }
    })(tree);
    walk(tree, (node) => {
      const cls = [].concat(node.properties?.className || []);
      if (node.tagName !== 'div' || !cls.includes('video-embed')) return null;
      const iframe = findIframe(node);
      const m = iframe && EMBED_RE.exec(String(iframe.properties?.src || ''));
      if (!m) return null;
      const id = m[1];
      const title = String(iframe.properties?.title || 'YouTube video');
      return el('div', { className: ['yt-facade'], dataYtId: id, dataYtTitle: title }, [
        el('a', { className: ['yt-facade-link'], href: `https://www.youtube.com/watch?v=${id}`, target: '_blank', rel: ['noopener', 'noreferrer'] }, [
          el('img', { src: `https://i.ytimg.com/vi/${id}/hqdefault.jpg`, alt: '', width: 480, height: 360, loading: 'lazy', decoding: 'async' }),
          el('span', { className: ['yt-facade-play'], ariaHidden: 'true' }, []),
          el('span', { className: ['yt-facade-label'] }, [text(`Watch: ${title}`)]),
        ]),
      ]);
    });
  };
}
