import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));

const BASE = "https://www.xogangbrazil.com";
const OUT_DIR = path.join(process.cwd(), "src", "data");

const HOME_COLLECTIONS = [
  { handle: "slide-nike-mind", title: "Slides Nike Mind", subtitle: "" },
  { handle: "frontpage", title: "Mais vendidos", subtitle: "Confira os modelos mais queridinhos" },
  { handle: "new-balance-204l", title: "New Balance 204L", subtitle: "Essencial, versátil e feito para o dia a dia." },
  { handle: "lancamentos", title: "Lançamentos", subtitle: "As novidades mais quentes." },
  { handle: "pronta-entrega", title: "Pronta entrega", subtitle: "Receba em 7 dias na sua casa." },
  { handle: "new-balance", title: "New Balance", subtitle: "Os daddy shoes hypados da vez" },
  { handle: "onitsuka", title: "Onitsuka Tiger", subtitle: "Descubra a diferença!" },
  { handle: "trending-sneakers", title: "Trending sneakers", subtitle: "Os modelos em alta no mundo da moda" },
  { handle: "vomero-premium", title: "Nike Vomero Premium", subtitle: "Performance, conforto e resistência!" },
];

const NAV = [
  { handle: "pronta-entrega", title: "Pronta Entrega" },
  {
    handle: "nike",
    title: "Nike",
    children: [
      { handle: "dunk", title: "Dunk" },
      { handle: "slide-nike-mind", title: "Mind" },
      { handle: "air-force-1", title: "Air Force 1" },
      { handle: "shox", title: "Shox" },
      {
        handle: "air-max",
        title: "Air Max",
        children: [
          { handle: "air-max-scorpion", title: "Air Max Scorpion" },
          { handle: "tn", title: "TN" },
          { handle: "air-max-90", title: "Air Max 90" },
          { handle: "nike-air-max-97", title: "Air Max 97" },
        ],
      },
      { handle: "nocta", title: "Nocta" },
      { handle: "sacai", title: "Sacai" },
      { handle: "uptempo", title: "Uptempo" },
      { handle: "zoom-fly", title: "Zoom Fly" },
      { handle: "vomero-premium", title: "Vomero Premium" },
      { handle: "metcon", title: "Metcon" },
    ],
  },
  {
    handle: "new-balance",
    title: "New Balance",
    children: [
      { handle: "new-balance-530", title: "New Balance 530" },
      { handle: "new-balance-550", title: "New Balance 550" },
      { handle: "new-balance-740", title: "New Balance 740" },
      { handle: "new-balance-9060", title: "New Balance 9060" },
      { handle: "new-balance-1000", title: "New Balance 1000" },
      { handle: "new-balance-1906", title: "New Balance 1906" },
      { handle: "new-balance-2002r", title: "New Balance 2002R" },
      { handle: "new-balance-204l", title: "New Balance 204L" },
    ],
  },
  {
    handle: "jordan",
    title: "Jordan",
    children: [
      { handle: "jordan-1-high", title: "Jordan 1 High" },
      { handle: "jordan-1-low", title: "Jordan 1 Low" },
      { handle: "jordan-3", title: "Jordan 3" },
      { handle: "jordan-7", title: "Jordan 4" },
      { handle: "jordan-5", title: "Jordan 5" },
      { handle: "jordan-6", title: "Jordan 6" },
      { handle: "jordan-11", title: "Jordan 11" },
      { handle: "jordan-12", title: "Jordan 12" },
    ],
  },
  {
    handle: "adidas",
    title: "Adidas",
    children: [
      { handle: "ultra-boost", title: "Ultra Boost" },
      { handle: "adizero", title: "Adizero" },
      { handle: "bad-bunny", title: "Bad Bunny" },
      { handle: "adidas-campus-00-s", title: "Campus 00" },
      { handle: "gazelle", title: "Gazelle" },
      { handle: "adidas-sl-72", title: "Adidas SL 72" },
      { handle: "samba", title: "Samba" },
      { handle: "sambae", title: "Sambae" },
      {
        handle: "yeezy",
        title: "Yeezy",
        children: [
          { handle: "350", title: "350" },
          { handle: "380", title: "380" },
          { handle: "450", title: "450" },
          { handle: "yeezy-500", title: "500" },
          { handle: "yeezy-700", title: "700" },
          { handle: "foam", title: "Foam" },
        ],
      },
      { handle: "spezial", title: "Spezial" },
    ],
  },
  {
    handle: "all",
    title: "Todas as Coleções",
    children: [
      { handle: "birkenstock", title: "Birkenstock" },
      { handle: "asics", title: "Asics" },
      { handle: "puma", title: "Puma" },
      { handle: "travis-scott", title: "Travis Scott" },
      { handle: "off-white", title: "Off White" },
      { handle: "salomon", title: "Salomon" },
      { handle: "balenciaga", title: "Balenciaga" },
      { handle: "louis-vuitton", title: "Louis Vuitton" },
      { handle: "alexander-mcqueen", title: "Alexander Mcqueen" },
      { handle: "stussy", title: "Stussy" },
      { handle: "on-running-cloudtilt", title: "On Running Cloudtilt" },
      { handle: "golden-goose", title: "Golden Goose" },
      { handle: "esporte", title: "Esporte" },
    ],
  },
];

const BRANDS = [
  { handle: "new-balance", title: "New Balance" },
  { handle: "adidas", title: "Adidas" },
  { handle: "jordan", title: "Jordan" },
  { handle: "nike", title: "Nike" },
  { handle: "asics", title: "Asics" },
  { handle: "off-white", title: "Off-White" },
  { handle: "the-north-face", title: "The North Face" },
  { handle: "corteiz", title: "Corteiz" },
  { handle: "on-running-cloudtilt", title: "On Running" },
  { handle: "birkenstock", title: "Birkenstock" },
];

async function fetchJson(url) {
  const res = await fetch(url, {
    headers: { "User-Agent": "Mozilla/5.0 (compatible; KicksCatalog/1.0)" },
  });
  if (!res.ok) throw new Error(`${res.status} ${url}`);
  return res.json();
}

function compactProduct(p) {
  const variants = (p.variants || []).map((v) => ({
    id: String(v.id),
    title: v.title,
    price: Number(v.price),
    compareAt: v.compare_at_price ? Number(v.compare_at_price) : null,
    available: Boolean(v.available),
    option1: v.option1,
    option2: v.option2,
  }));
  const prices = variants.map((v) => v.price).filter((n) => n > 0);
  const compares = variants.map((v) => v.compareAt).filter(Boolean);
  return {
    id: String(p.id),
    handle: p.handle,
    title: p.title,
    vendor: p.vendor,
    type: p.product_type || "",
    tags: typeof p.tags === "string" ? p.tags.split(", ").filter(Boolean) : p.tags || [],
    images: (p.images || []).map((img) => img.src).filter(Boolean).slice(0, 8),
    options: (p.options || []).map((o) => ({ name: o.name, values: o.values })),
    variants,
    price: prices.length ? Math.min(...prices) : 0,
    compareAt: compares.length ? Math.max(...compares) : null,
    available: variants.some((v) => v.available),
    createdAt: p.created_at,
  };
}

async function fetchAllProducts() {
  const products = [];
  const seen = new Set();
  for (let page = 1; page <= 12; page++) {
    const data = await fetchJson(`${BASE}/products.json?limit=250&page=${page}`);
    const batch = data.products || [];
    if (!batch.length) break;
    for (const p of batch) {
      if (seen.has(p.id)) continue;
      seen.add(p.id);
      products.push(compactProduct(p));
    }
    console.log(`products page ${page}: +${batch.length} (total ${products.length})`);
    if (batch.length < 250) break;
  }
  return products;
}

async function fetchCollectionHandles(handle, max = 48) {
  const ids = [];
  for (let page = 1; page <= 3; page++) {
    try {
      const data = await fetchJson(
        `${BASE}/collections/${handle}/products.json?limit=250&page=${page}`
      );
      const batch = data.products || [];
      for (const p of batch) ids.push(p.handle);
      if (batch.length < 250 || ids.length >= max) break;
    } catch (err) {
      console.warn(`collection ${handle}: ${err.message}`);
      break;
    }
  }
  return [...new Set(ids)].slice(0, max);
}

async function main() {
  fs.mkdirSync(OUT_DIR, { recursive: true });
  console.log("Fetching products...");
  const products = await fetchAllProducts();

  const collectionMap = {};
  const needed = new Set([
    ...HOME_COLLECTIONS.map((c) => c.handle),
    ...BRANDS.map((b) => b.handle),
    "dunk",
    "air-force-1",
    "jordan",
  ]);

  function walk(items) {
    for (const item of items) {
      if (item.handle && item.handle !== "all") needed.add(item.handle);
      if (item.children) walk(item.children);
    }
  }
  walk(NAV);

  for (const handle of needed) {
    const max = HOME_COLLECTIONS.some((c) => c.handle === handle) ? 24 : 80;
    console.log(`collection ${handle}...`);
    collectionMap[handle] = await fetchCollectionHandles(handle, max);
  }

  const catalog = {
    generatedAt: new Date().toISOString(),
    products,
    collections: collectionMap,
    home: HOME_COLLECTIONS,
    nav: NAV,
    brands: BRANDS,
  };

  fs.writeFileSync(path.join(OUT_DIR, "catalog.json"), JSON.stringify(catalog));
  console.log(`Wrote ${products.length} products`);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
