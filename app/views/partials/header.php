
<!-- Bandeau d'annonce -->
<div style="background:#1F1B16;color:#F5EFE6;text-align:center;font-size:13px;letter-spacing:.08em;text-transform:uppercase;padding:12px 24px">
    Livraison offerte dès 100 $ · Nouvelle collection de printemps
</div>

<!-- Logo, menu et panier -->
<header style="max-width:1280px;margin:0 auto;padding:22px 40px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px 32px">
    <a href="/" style="font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:600;font-size:30px">Hexashop</a>

    <nav style="display:flex;flex-wrap:wrap;gap:8px 32px;font-size:15px;font-weight:500">
    <a href="/">Accueil</a>
    <?php foreach ($categories as $cat): ?>
        <a href="/categorie/<?= (int) $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></a>
    <?php endforeach; ?>
    <a href="/produits">Produits</a>
    <a href="#">À propos</a>
    <a href="#">Contact</a>
    </nav>

    <a href="#" style="border:1.5px solid #1F1B16;border-radius:999px;padding:11px 22px;font-size:14px;font-weight:700">
        Panier (0)
    </a>
</header>
