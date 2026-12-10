export type StoreInfo = {
    name: string;
    phones: string[];
    whatsapp: string;
    facebook: string;
    email: string;
    address: string;
    tagline: string;
    logo_primary: string;
    logo_secondary: string;
};

export type HomeBannerSlide = {
    id: string;
    image: string;
    image_path?: string | null;
    eyebrow: string;
    title: string;
    title_accent: string;
    subtitle: string;
    cta_primary: string;
    cta_secondary: string;
};

export type HomeBanner = {
    slides: HomeBannerSlide[];
};

export type ProductColor = {
    name: string;
    hex: string | null;
};

export type Product = {
    id: string | number;
    name: string;
    brand: string | null;
    type: string | null;
    price: number | null;
    api_price?: number | null;
    previous_price?: number | null;
    is_offer?: boolean;
    image: string | null;
    stock: number | null;
    description: string | null;
    code: string | null;
    slug?: string | null;
    seo_title?: string | null;
    seo_description?: string | null;
    characteristics?: string[];
    colors?: ProductColor[];
};

export type PageSeo = {
    title: string;
    description: string;
    canonical: string;
    image: string;
    type: string;
    robots: string;
    siteName: string;
    locale: string;
    jsonLd?: Record<string, unknown> | Array<Record<string, unknown>> | null;
};

export type ShopFilters = {
    marca: string | null;
    tipo: string | null;
    precio_min: number | null;
    precio_max: number | null;
    q: string | null;
};

export type FilterOptions = {
    brands: string[];
    types: string[];
    priceMin: number | null;
    priceMax: number | null;
};

export type ShopPagination = {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
};
