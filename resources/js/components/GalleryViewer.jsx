import { useEffect, useState } from 'react';

function GalleryViewer({ images }) {
    const categories = [
        'Semua',
        ...new Set(
            images
                .map((image) => image.category)
                .filter((category) => category && category !== 'Semua'),
        ),
    ];
    const [activeCategory, setActiveCategory] = useState('Semua');
    const [activeImageIndex, setActiveImageIndex] = useState(null);
    const visibleImages = images.filter(
        (image) => activeCategory === 'Semua' || image.category === activeCategory,
    );
    const activeImage =
        activeImageIndex === null ? null : visibleImages[activeImageIndex] ?? null;

    useEffect(() => {
        if (!activeImage) {
            return undefined;
        }

        const handleKeyDown = (event) => {
            if (event.key === 'Escape') {
                setActiveImageIndex(null);
            }

            if (event.key === 'ArrowRight') {
                setActiveImageIndex((index) => (index + 1) % visibleImages.length);
            }

            if (event.key === 'ArrowLeft') {
                setActiveImageIndex(
                    (index) => (index - 1 + visibleImages.length) % visibleImages.length,
                );
            }
        };

        document.addEventListener('keydown', handleKeyDown);

        return () => document.removeEventListener('keydown', handleKeyDown);
    }, [activeImage, visibleImages.length]);

    useEffect(() => {
        if (!activeImage) {
            return undefined;
        }

        const previousOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';

        return () => {
            document.body.style.overflow = previousOverflow;
        };
    }, [activeImage]);

    return (
        <div className="grid gap-8">
            {categories.length > 1 && (
                <div className="flex flex-wrap gap-2" aria-label="Filter kategori galeri">
                    {categories.map((category) => (
                        <button
                            key={category}
                            type="button"
                            onClick={() => {
                                setActiveCategory(category);
                                setActiveImageIndex(null);
                            }}
                            aria-pressed={activeCategory === category}
                            className={`rounded-full border px-4 py-2.5 text-sm font-semibold transition ${
                                activeCategory === category
                                ? 'border-[#0757df] bg-[#0757df] text-white'
                                : 'border-[#dce5f0] bg-white text-[#344866] hover:border-[#0757df]'
                            }`}
                        >
                            {category}
                        </button>
                    ))}
                </div>
            )}

            {visibleImages.length > 0 ? (
                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {visibleImages.map((image, index) => (
                        <button
                            key={image.id}
                            type="button"
                            onClick={() => setActiveImageIndex(index)}
                            aria-label={`Lihat foto ${image.title}`}
                            className="group relative aspect-[4/3] overflow-hidden rounded-[26px] bg-slate-200 text-left focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0757df]"
                        >
                            <img
                                src={image.src}
                                alt={image.caption || image.title}
                                loading="lazy"
                                className="size-full object-contain"
                            />
                            <span className="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071e4b]/90 via-[#071e4b]/35 to-transparent p-5 pt-14 text-white">
                                <span className="block text-[10px] font-extrabold uppercase tracking-[0.16em] text-lime-300">
                                    {image.category}
                                </span>
                                <span className="mt-1 block font-semibold">{image.title}</span>
                                {image.caption && (
                                    <span className="mt-1 block line-clamp-2 text-xs leading-5 text-white/80">
                                        {image.caption}
                                    </span>
                                )}
                            </span>
                        </button>
                    ))}
                </div>
            ) : (
                <div className="grid min-h-56 place-items-center rounded-[26px] border border-dashed border-[#dce5f0] bg-white px-6 text-center">
                    <div className="grid max-w-md justify-items-center gap-3">
                        <span
                            className="grid size-12 place-items-center rounded-2xl bg-[#e8f4ff] text-xl text-[#0757df]"
                            aria-hidden="true"
                        >
                            ✳
                        </span>
                        <h2 className="text-lg font-bold text-[#102d5c]">Belum ada dokumentasi kegiatan</h2>
                        <p className="text-sm leading-6 text-[#52637e]">
                            Foto kegiatan sekolah akan ditampilkan di sini setelah tersedia.
                        </p>
                    </div>
                </div>
            )}

            {activeImage && (
                <div
                    className="fixed inset-0 z-50 grid place-items-center bg-[#071e4b]/95 p-4 sm:p-8"
                    role="dialog"
                    aria-modal="true"
                    aria-label={`Foto: ${activeImage.title}`}
                    onClick={() => setActiveImageIndex(null)}
                >
                    <button
                        type="button"
                        onClick={() => setActiveImageIndex(null)}
                        aria-label="Tutup foto"
                        className="absolute right-4 top-4 grid size-11 place-items-center rounded-full border border-white/20 text-2xl text-white transition hover:bg-white/10 sm:right-8 sm:top-8"
                    >
                        ×
                    </button>

                    {visibleImages.length > 1 && (
                        <>
                            <button
                                type="button"
                                onClick={(event) => {
                                    event.stopPropagation();
                                    setActiveImageIndex(
                                        (index) =>
                                            (index - 1 + visibleImages.length) %
                                            visibleImages.length,
                                    );
                                }}
                                aria-label="Foto sebelumnya"
                                className="absolute left-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/20 bg-[#071e4b]/40 text-xl text-white transition hover:bg-[#071e4b] sm:left-8"
                            >
                                ←
                            </button>
                            <button
                                type="button"
                                onClick={(event) => {
                                    event.stopPropagation();
                                    setActiveImageIndex(
                                        (index) => (index + 1) % visibleImages.length,
                                    );
                                }}
                                aria-label="Foto berikutnya"
                                className="absolute right-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/20 bg-[#071e4b]/40 text-xl text-white transition hover:bg-[#071e4b] sm:right-8"
                            >
                                →
                            </button>
                        </>
                    )}

                    <figure
                        className="grid max-h-full max-w-6xl justify-items-center gap-4"
                        onClick={(event) => event.stopPropagation()}
                    >
                        <img
                            src={activeImage.src}
                            alt={activeImage.caption || activeImage.title}
                            className="max-h-[78vh] max-w-full rounded-2xl object-contain"
                        />
                        <figcaption className="grid justify-items-center gap-1 text-center text-white">
                            <span className="text-xs font-extrabold uppercase tracking-[0.16em] text-lime-300">
                                {activeImage.category}
                            </span>
                            <span className="font-semibold">{activeImage.title}</span>
                            {activeImage.caption && (
                                <span className="text-sm text-white/70">{activeImage.caption}</span>
                            )}
                        </figcaption>
                    </figure>
                </div>
            )}
        </div>
    );
}

export default GalleryViewer;
