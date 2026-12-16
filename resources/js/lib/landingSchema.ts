import type { LandingFaq } from '@/components/landing/LandingExtras.vue';

interface LandingSchemaInput {
    /** URL lengkap halaman ini (props.ziggy.location). */
    url: string;
    /** Nama layanan, mis. "Banner Wedding Makassar". */
    name: string;
    description: string;
    faqs: LandingFaq[];
    image?: string;
}

/**
 * Data terstruktur untuk halaman layanan lokal: Service (dengan penyedia
 * LocalBusiness di Makassar), FAQPage dan BreadcrumbList.
 */
export function landingSchema({ url, name, description, faqs, image }: LandingSchemaInput): object[] {
    let origin = '';
    try {
        origin = new URL(url).origin;
    } catch {
        // biarkan kosong: URL relatif tetap valid untuk Google
    }

    const schema: object[] = [
        {
            '@context': 'https://schema.org',
            '@type': 'Service',
            name,
            serviceType: name,
            description,
            url,
            ...(image ? { image: image.startsWith('http') ? image : `${origin}${image}` } : {}),
            areaServed: { '@type': 'City', name: 'Makassar' },
            provider: {
                '@type': 'LocalBusiness',
                name: 'Daeng Digital Printing',
                url: `${origin}/`,
                address: {
                    '@type': 'PostalAddress',
                    addressLocality: 'Makassar',
                    addressRegion: 'Sulawesi Selatan',
                    addressCountry: 'ID',
                },
            },
        },
        {
            '@context': 'https://schema.org',
            '@type': 'BreadcrumbList',
            itemListElement: [
                { '@type': 'ListItem', position: 1, name: 'Beranda', item: `${origin}/` },
                { '@type': 'ListItem', position: 2, name, item: url },
            ],
        },
    ];

    if (faqs.length) {
        schema.push({
            '@context': 'https://schema.org',
            '@type': 'FAQPage',
            mainEntity: faqs.map((faq) => ({
                '@type': 'Question',
                name: faq.q,
                acceptedAnswer: { '@type': 'Answer', text: faq.a },
            })),
        });
    }

    return schema;
}
