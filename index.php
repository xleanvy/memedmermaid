<?php
$defaultCountry = 'us';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Memed Mermaid News</title>

    <style>
        body {
            background-color: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1f2937;
        }

        .navbar {
            background: #111827;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .hero {
            background: linear-gradient(135deg, #172554, #2563eb);
            color: white;
            padding: 45px 30px;
            border-radius: 18px;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 2.4rem;
        }

        .hero p {
            color: #dbeafe;
        }

        .filter-box {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        .news-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.10);
        }

        .news-image {
            width: 100%;
            height: 210px;
            object-fit: cover;
            background: #e5e7eb;
        }

        .news-title {
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.5;
        }

        .news-description {
            color: #6b7280;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .news-source {
            font-size: 0.8rem;
            color: #2563eb;
            font-weight: 600;
        }

        .btn-read {
            background: #2563eb;
            color: white;
            border-radius: 8px;
            padding: 8px 14px;
        }

        .btn-read:hover {
            background: #1d4ed8;
            color: white;
        }

        .section-title {
            font-weight: 800;
            margin-bottom: 20px;
        }

        footer {
            background: #111827;
            color: #9ca3af;
            margin-top: 50px;
            padding: 25px 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.8rem;
            }

            .news-image {
                height: 190px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">
            🌊 Memed Mermaid News
        </a>

        <span class="text-light small">
            News API Explorer
        </span>
    </div>
</nav>

<div class="container">

    <section class="hero">
        <h1>Discover the Latest News</h1>

        <p class="mb-0">
            Temukan berita terkini dari berbagai negara
            melalui Memed Mermaid News.
        </p>
    </section>

    <section class="filter-box">
        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label for="country" class="form-label fw-semibold">
                    Pilih Negara
                </label>

                <select id="country" class="form-select">
                    <option value="us">🇺🇸 United States</option>
                    <option value="gb">🇬🇧 United Kingdom</option>
                    <option value="id">🇮🇩 Indonesia</option>
                </select>
            </div>

            <div class="col-md-5">
                <label for="search" class="form-label fw-semibold">
                    Cari Berita
                </label>

                <input
                    type="search"
                    id="search"
                    class="form-control"
                    placeholder="Masukkan kata kunci berita..."
                >
            </div>

            <div class="col-md-2">
                <button
                    id="refresh"
                    class="btn btn-primary w-100"
                    type="button"
                >
                    ↻ Refresh
                </button>
            </div>

        </div>
    </section>

    <div id="status" aria-live="polite"></div>

    <section class="mb-4">
        <h3 class="section-title">📰 Latest Headlines</h3>

        <div id="articles" class="row g-4"></div>
    </section>

</div>

<footer>
    <div class="container">
        <p class="mb-1 fw-semibold text-white">
            Memed Mermaid News
        </p>

        <small>
            REST API Project | Group Assignment
        </small>
    </div>
</footer>

<script>
    const statusEl = document.getElementById('status');
    const listEl = document.getElementById('articles');
    const countryEl = document.getElementById('country');
    const searchEl = document.getElementById('search');
    const refreshEl = document.getElementById('refresh');

    let allArticles = [];

    function showStatus(type, message) {
        const div = document.createElement('div');

        div.className = 'alert alert-' + type;
        div.textContent = message;

        statusEl.replaceChildren(div);
    }

    function renderArticle(a) {
        const col = document.createElement('div');
        col.className = 'col-md-6 col-lg-4';

        const card = document.createElement('div');
        card.className = 'card news-card h-100';

        if (a.urlToImage && /^https?:\/\//.test(a.urlToImage)) {
            const img = document.createElement('img');

            img.src = a.urlToImage;
            img.className = 'news-image';
            img.alt = a.title || 'Gambar berita';
            img.loading = 'lazy';

            img.onerror = () => img.remove();

            card.appendChild(img);
        }

        const body = document.createElement('div');
        body.className = 'card-body d-flex flex-column';

        const source = document.createElement('div');
        source.className = 'news-source mb-2';

        source.textContent =
            a.source && a.source.name
                ? a.source.name
                : 'News Source';

        const title = document.createElement('h5');
        title.className = 'news-title';

        title.textContent = a.title || '(Tanpa judul)';

        const desc = document.createElement('p');
        desc.className = 'news-description';

        desc.textContent =
            a.description || 'Tidak ada deskripsi berita.';

        body.append(source, title, desc);

        const spacer = document.createElement('div');
        spacer.className = 'mt-auto';

        if (a.url && /^https?:\/\//.test(a.url)) {
            const link = document.createElement('a');

            link.href = a.url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';

            link.className = 'btn btn-read btn-sm';
            link.textContent = 'Baca Selengkapnya →';

            spacer.appendChild(link);
        }

        body.appendChild(spacer);

        card.appendChild(body);
        col.appendChild(card);

        listEl.appendChild(col);
    }

    function filterArticles() {
        const keyword = searchEl.value.toLowerCase().trim();

        listEl.replaceChildren();

        const filtered = allArticles.filter(article => {
            const title = article.title || '';
            const description = article.description || '';

            return (
                title.toLowerCase().includes(keyword) ||
                description.toLowerCase().includes(keyword)
            );
        });

        if (filtered.length === 0) {
            showStatus('warning', 'Berita tidak ditemukan.');
            return;
        }

        statusEl.replaceChildren();

        filtered.forEach(renderArticle);
    }

    async function loadNews(country) {
        listEl.replaceChildren();
        allArticles = [];

        showStatus('info', '⏳ Sedang memuat berita...');

        refreshEl.disabled = true;

        try {
            const res = await fetch(
                'api.php?country=' +
                encodeURIComponent(country) +
                '&pageSize=9'
            );

            const data = await res.json();

            if (!res.ok || !data.success) {
                throw new Error(
                    data.message || 'Gagal mengambil data berita.'
                );
            }

            allArticles = Array.isArray(data.articles)
                ? data.articles
                : [];

            if (allArticles.length === 0) {
                showStatus(
                    'warning',
                    'Tidak ada berita untuk negara ini.'
                );
                return;
            }

            filterArticles();

        } catch (err) {
            showStatus(
                'danger',
                'Terjadi kesalahan: ' + err.message
            );

        } finally {
            refreshEl.disabled = false;
        }
    }

    countryEl.value = <?php echo json_encode($defaultCountry); ?>;

    countryEl.addEventListener('change', () => {
        loadNews(countryEl.value);
    });

    searchEl.addEventListener('input', filterArticles);

    refreshEl.addEventListener('click', () => {
        loadNews(countryEl.value);
    });

    loadNews(countryEl.value);
</script>

</body>
</html>