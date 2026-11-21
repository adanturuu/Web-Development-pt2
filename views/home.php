<?php
ob_start();

// Products shown on the home page (swap for a database query later)
$products = [
    ['name' => 'Parka Raincoat',  'price' => 80,  'tag' => 'Best seller', 'rating' => 'Heavy rain',  'bg' => '#FFC400', 'fg' => '#0E2433', 'icon' => 'bi-umbrella-fill',        'levels' => [1, 2]],
    ['name' => 'Drizzle Poncho',  'price' => 35,  'tag' => 'Packs small', 'rating' => 'Light rain',  'bg' => '#2F5D6B', 'fg' => '#FFFFFF', 'icon' => 'bi-cloud-drizzle-fill',   'levels' => [0]],
    ['name' => 'Monsoon Trench',  'price' => 120, 'tag' => 'New',         'rating' => 'Downpour',    'bg' => '#0E2433', 'fg' => '#FFC400', 'icon' => 'bi-cloud-rain-heavy-fill', 'levels' => [2]],
    ['name' => 'Storm Shell Kids', 'price' => 45, 'tag' => 'Kids',        'rating' => 'Heavy rain',  'bg' => '#E4572E', 'fg' => '#FFFFFF', 'icon' => 'bi-balloon-fill',          'levels' => [0, 1]],
];
?>

<div class="wd">

    <!-- HERO -->
    <section class="wd-hero mb-5">
        <div class="rain" aria-hidden="true">
            <?php for ($i = 0; $i < 70; $i++): ?>
                <span class="drop" style="left:<?= mt_rand(0, 100) ?>%; animation-duration:<?= number_format(mt_rand(60, 140) / 100, 2) ?>s; animation-delay:-<?= number_format(mt_rand(0, 200) / 100, 2) ?>s; opacity:<?= number_format(mt_rand(35, 100) / 100, 2) ?>;"></span>
            <?php endfor; ?>
            <div class="puddle"></div>
            <?php for ($i = 0; $i < 6; $i++): ?>
                <span class="ripple" style="left:<?= mt_rand(5, 90) ?>%; animation-delay:-<?= number_format(mt_rand(0, 240) / 100, 2) ?>s;"></span>
            <?php endfor; ?>
        </div>

        <i class="bi bi-umbrella-fill hero-coat d-none d-md-block" aria-hidden="true"></i>

        <div class="inner">
            <h1>Let it <span>pour.</span></h1>
            <p class="lead fs-5 mb-4">Raincoats built for real downpours. Waterproof, light enough to carry, and bright enough that nobody loses you in the storm.</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="products.php" class="btn btn-slicker btn-lg"><i class="bi bi-bag-fill me-2"></i>Shop raincoats</a>
                <a href="#picker" class="btn btn-ghost btn-lg">Find my coat</a>
            </div>
        </div>
    </section>

    <!-- RAIN-LEVEL PICKER -->
    <section id="picker" class="picker shadow-sm mb-5">
        <h2 class="fw-bold mb-1">How hard is it raining?</h2>
        <p class="text-muted mb-4">Pick the weather and we will suggest the right coat.</p>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="d-grid gap-3" id="levels">
                    <button type="button" class="level-btn active" data-level="0"><div class="d-flex align-items-center gap-3"><i class="bi bi-cloud-drizzle-fill"></i><div><strong>Light drizzle</strong><div class="small opacity-75">Just enough to mess up your hair</div></div></div></button>
                    <button type="button" class="level-btn" data-level="1"><div class="d-flex align-items-center gap-3"><i class="bi bi-cloud-rain-fill"></i><div><strong>Steady rain</strong><div class="small opacity-75">The afternoon kind that will not stop</div></div></div></button>
                    <button type="button" class="level-btn" data-level="2"><div class="d-flex align-items-center gap-3"><i class="bi bi-cloud-lightning-rain-fill"></i><div><strong>Full monsoon</strong><div class="small opacity-75">Thunder, flooded roads, no mercy</div></div></div></button>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="pick-result d-flex flex-column justify-content-between" aria-live="polite">
                    <div>
                        <div class="small text-muted mb-1">We suggest</div>
                        <div class="display" id="pickName">Drizzle Poncho</div>
                        <p class="mb-0 mt-2" id="pickText">Folds into its own pocket and goes over a backpack. Ideal for short dashes between the car and the office.</p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <span class="display fs-3" id="pickPrice">$35.00</span>
                        <a href="products.php" class="btn btn-dark rounded-pill px-4">View coat</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section class="mb-5">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <div>
                <h2 class="fw-bold mb-1">Wet weather lineup</h2>
                <p class="text-muted mb-0">Four coats, one for every kind of sky.</p>
            </div>
            <a href="products.php" class="btn btn-outline-dark rounded-pill d-none d-sm-inline-block">All products</a>
        </div>

        <div class="row g-4" id="lineup">
            <?php foreach ($products as $p): ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="pcard shadow-sm" data-levels="<?= implode(',', $p['levels']) ?>">
                        <div class="art" style="background:<?= $p['bg'] ?>; color:<?= $p['fg'] ?>;">
                            <span class="tag"><?= htmlspecialchars($p['tag']) ?></span>
                            <span class="match"><i class="bi bi-check-lg me-1"></i>Good for this rain</span>
                            <i class="bi <?= $p['icon'] ?>" aria-hidden="true"></i>
                        </div>
                        <div class="body">
                            <h3 class="h5 fw-bold mb-1"><?= htmlspecialchars($p['name']) ?></h3>
                            <p class="text-muted small mb-3">Made for: <?= htmlspecialchars($p['rating']) ?></p>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="price">$<?= number_format($p['price'], 2) ?></span>
                                <a href="products.php" class="btn btn-sm btn-dark rounded-pill px-3">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- PROMISES -->
    <section class="row g-4 mb-5">
        <div class="col-md-4"><div class="promise"><i class="bi bi-droplet-half"></i><h3 class="h5 fw-bold mt-2">Sealed seams</h3><p class="text-muted mb-0">Every seam is taped, so water has nowhere to get in.</p></div></div>
        <div class="col-md-4"><div class="promise"><i class="bi bi-eye-fill"></i><h3 class="h5 fw-bold mt-2">Seen from far away</h3><p class="text-muted mb-0">Bright colours and reflective trim for grey, wet roads.</p></div></div>
        <div class="col-md-4"><div class="promise"><i class="bi bi-arrow-repeat"></i><h3 class="h5 fw-bold mt-2">30-day dry guarantee</h3><p class="text-muted mb-0">If it leaks, send it back and we will replace it.</p></div></div>
    </section>

    <!-- CTA -->
    <section class="wd-cta text-center">
        <h2 class="mb-3">Forecast says rain.<br>Be ready.</h2>
        <a href="products.php" class="btn btn-dark btn-lg rounded-pill px-5">Shop now</a>
    </section>

</div>

<script>
// Rain level: 0 = drizzle, 1 = steady, 2 = monsoon
const picks = [
    { name: 'Drizzle Poncho', price: '$35.00', drops: 20, speed: 1.6, text: 'Folds into its own pocket and goes over a backpack. Ideal for short dashes between the car and the office.' },
    { name: 'Parka Raincoat', price: '$80.00', drops: 45, speed: 1.0, text: 'Our best seller. Hooded, fully waterproof and roomy enough for a jacket underneath.' },
    { name: 'Monsoon Trench', price: '$120.00', drops: 70, speed: 0.6, text: 'Heavy-duty shell with storm flaps and a long cut. Keeps you dry when the road turns into a river.' }
];
const drops = document.querySelectorAll('.drop');

function setLevel(level) {
    const p = picks[level];

    // Suggestion card
    document.getElementById('pickName').textContent = p.name;
    document.getElementById('pickPrice').textContent = p.price;
    document.getElementById('pickText').textContent = p.text;

    // Rain in the hero gets lighter or heavier
    drops.forEach((d, i) => {
        d.style.display = i < p.drops ? '' : 'none';
        if (!d.dataset.dur) d.dataset.dur = parseFloat(d.style.animationDuration);
        d.style.animationDuration = (d.dataset.dur * p.speed) + 's';
    });

    // Product lineup: dim coats that don't suit this rain
    document.querySelectorAll('#lineup .pcard').forEach(card => {
        const fits = card.dataset.levels.split(',').map(Number).includes(level);
        card.classList.toggle('dim', !fits);
    });
}

document.querySelectorAll('#levels .level-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#levels .level-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        setLevel(Number(btn.dataset.level));
    });
});

setLevel(0);
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>