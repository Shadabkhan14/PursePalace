<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>KidoCart — Kids Clothing Blog</title>
  <link rel="stylesheet" href="blog.css">

  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="description" content="A small responsive blog about kids clothing (baby & toddler — boys and girls)." />
</head>

<body>
  <?php include 'header.php'; ?>
  <!-- Banner -->
  <header class="banner">
    <div class="overlay">
      <h1>Blog Page</h1>
      <p><a href="index.php">HOME</a>/ <a href="blog.php">Blog</a></p>
    </div>
  </header>
  <div class="container">
    <header>
      <div class="logo">
        <div>
          <div class="brand">KidoCart</div>
          <div style="font-size:12px;color:var(--muted)">Kids fashion & parenting tips</div>
        </div>
      </div>

      <nav class="nav" aria-label="Main navigation">
        <button class="tag active" data-filter="all">All</button>
        <button class="tag" data-filter="baby-boy">Baby Boy</button>
        <button class="tag" data-filter="baby-girl">Baby Girl</button>
        <button class="tag" data-filter="toddler-boy">Toddler Boy</button>
        <button class="tag" data-filter="toddler-girl">Toddler Girl</button>
        <!-- <a class="btn" href="#new">New Post</a> -->
      </nav>
    </header>

    <section class="hero">
      <div class="hero-card">
        <h1>Bright, comfy & playful — kids clothing trends</h1>
        <p>Tips on choosing soft fabrics, sizing guidance and playful style ideas for baby boys & girls and toddlers.
        </p>
        <div class="filters">
          <div class="search">
            <label for="q" style="display:none">Search posts</label>
            <input id="q" placeholder="Search posts, e.g. 'organic cotton'" />
          </div>
          <div style="display:flex; gap:8px">
            <select id="sort" style="padding:8px 10px; border-radius:10px; border:1px solid #e6e9ee">
              <option value="new">Newest</option>
              <option value="popular">Most popular</option>
            </select>
          </div>
        </div>

        <div style="margin-top:8px">
          <strong style="font-size:13px">Categories</strong>
          <div style="margin-top:8px" class="tags">
            <button class="tag" data-filter="baby-boy">Baby Boy</button>
            <button class="tag" data-filter="baby-girl">Baby Girl</button>
            <button class="tag" data-filter="toddler-boy">Toddler Boy</button>
            <button class="tag" data-filter="toddler-girl">Toddler Girl</button>
          </div>
        </div>
      </div>

      <aside class="sidebar">
        <h3 style="margin:0 0 10px 0">Popular posts</h3>
        <div class="popular-list">
          <a class="popular-item" href="#">
            <img src="images/top5.png" alt="" />
            <div>
              <div style="font-weight:700">Top 5 organic rompers</div>
              <div style="font-size:13px;color:var(--muted)">Why parents prefer organic</div>
            </div>
          </a>
          <a class="popular-item" href="#">
            <img src="images/sizechart.webp" alt="" />
            <div>
              <div style="font-weight:700">Sizing guide for toddlers</div>
              <div style="font-size:13px;color:var(--muted)">Measure once, buy right</div>
            </div>
          </a>
        </div>
      </aside>
    </section>

    <main style="display:grid; grid-template-columns:1fr 320px; gap:18px; align-items:start">
      <div>
        <div class="grid" id="posts">

          <!-- Post 1 -->
          <article class="card" data-category="baby-boy" data-popularity="95">
            <img src="images/top5.png" alt="baby boy outfit" />
            <div class="meta">
              <div class="category">Baby Boy</div>
              <div style="font-size:12px;color:var(--muted)">Aug 15, 2025</div>
            </div>
            <h3 class="title">5 Soft Rompers For Newborn Boys</h3>
            <p class="excerpt">Lightweight rompers that keep newborns snug — fabric guide, washing tips and favourite
              picks under $25.</p>
            <a href="#" style="margin-top:auto; color:var(--accent-2); font-weight:600; text-decoration:none">Read more
              →</a>
          </article>

          <!-- Post 2 -->
          <article class="card" data-category="baby-girl" data-popularity="88">
            <img src="images/shp11.jpeg" alt="baby girl outfit" />
            <div class="meta">
              <div class="category">Baby Girl</div>
              <div style="font-size:12px;color:var(--muted)">Jul 30, 2025</div>
            </div>
            <h3 class="title">Cute & Practical Dresses for Baby Girls</h3>
            <p class="excerpt">How to choose everyday dresses: easy snaps, breathable cotton and machine-wash friendly
              picks.</p>
            <a href="#" style="margin-top:auto; color:var(--accent-2); font-weight:600; text-decoration:none">Read more
              →</a>
          </article>

          <!-- Post 3 -->
          <article class="card" data-category="toddler-boy" data-popularity="80">
            <img src="images/shp21.png" alt="toddler boy outfit" />
            <div class="meta">
              <div class="category">Toddler Boy</div>
              <div style="font-size:12px;color:var(--muted)">Jun 12, 2025</div>
            </div>
            <h3 class="title">Play-Proof Outfits for Toddler Boys</h3>
            <p class="excerpt">Outfits that survive the playground: reinforced knees, easy-on shoes and washable
              fabrics.</p>
            <a href="#" style="margin-top:auto; color:var(--accent-2); font-weight:600; text-decoration:none">Read more
              →</a>
          </article>

          <!-- Post 4 -->
          <article class="card" data-category="toddler-girl" data-popularity="70">
            <img src="images/shp35.png" alt="toddler girl outfit" />
            <div class="meta">
              <div class="category">Toddler Girl</div>
              <div style="font-size:12px;color:var(--muted)">May 22, 2025</div>
            </div>
            <h3 class="title">Layering Ideas for Toddler Girls</h3>
            <p class="excerpt">Mix and match: leggings, tunics and light jackets — perfect for unpredictable weather.
            </p>
            <a href="#" style="margin-top:auto; color:var(--accent-2); font-weight:600; text-decoration:none">Read more
              →</a>
          </article>

          <!-- Post 5 -->
          <article class="card" data-category="baby-boy" data-popularity="60">
            <img src="images/shp28.png" alt="baby boy cap" />
            <div class="meta">
              <div class="category">Baby Boy</div>
              <div style="font-size:12px;color:var(--muted)">Apr 18, 2025</div>
            </div>
            <h3 class="title">Must-have Accessories: Caps & Booties</h3>
            <p class="excerpt">Small accessories that make life easier — how to size hats and choose soft booties.</p>
            <a href="#" style="margin-top:auto; color:var(--accent-2); font-weight:600; text-decoration:none">Read more
              →</a>
          </article>

          <!-- Post 6 -->
          <article class="card" data-category="toddler-girl" data-popularity="55">
            <img src="images/shp34.png" alt="toddler girl skirt" />
            <div class="meta">
              <div class="category">Toddler Girl</div>
              <div style="font-size:12px;color:var(--muted)">Mar 10, 2025</div>
            </div>
            <h3 class="title">Skirts & Leggings — Everyday combos</h3>
            <p class="excerpt">Comfort-focused styling: why leggings under skirts are a parent's best friend.</p>
            <a href="#" style="margin-top:auto; color:var(--accent-2); font-weight:600; text-decoration:none">Read more
              →</a>
          </article>
        </div>
      </div>
    </main>
  </div>

  <script>
    // Filtering logic
    const tags = document.querySelectorAll('.tag');
    const posts = Array.from(document.querySelectorAll('#posts article'));
    const qInput = document.getElementById('q');
    const sortSelect = document.getElementById('sort');

    function applyFilter() {
      const active = Array.from(tags).find(t => t.classList.contains('active'));
      const filter = active ? active.getAttribute('data-filter') : 'all';
      const q = qInput.value.trim().toLowerCase();
      const sort = sortSelect.value;

      let visible = posts.filter(p => {
        if (filter && filter !== 'all') {
          if (p.dataset.category !== filter) return false;
        }
        if (q) {
          const title = p.querySelector('.title').textContent.toLowerCase();
          const excerpt = p.querySelector('.excerpt').textContent.toLowerCase();
          if (!title.includes(q) && !excerpt.includes(q)) return false;
        }
        return true;
      });

      if (sort === 'popular') {
        visible.sort((a, b) => (Number(b.dataset.popularity) || 0) - (Number(a.dataset.popularity) || 0));
      } else {
        // newest by published date in the meta (simple lexicographic fallback)
        visible.sort((a, b) => b.querySelector('.meta div:nth-child(2)').textContent.localeCompare(a.querySelector('.meta div:nth-child(2)').textContent));
      }

      // update DOM order and visibility
      const container = document.getElementById('posts');
      // hide all
      posts.forEach(p => p.style.display = 'none');
      visible.forEach(v => { v.style.display = 'flex'; container.appendChild(v) });
    }

    // tag click handlers
    tags.forEach(t => t.addEventListener('click', e => {
      // if tag has no data-filter (eg. miscellaneous) ignore
      const filter = t.getAttribute('data-filter');
      if (!filter) return;
      // remove active from group siblings and set this one
      tags.forEach(x => x.classList.remove('active'));
      t.classList.add('active');
      applyFilter();
    }));

    qInput.addEventListener('input', () => applyFilter());
    sortSelect.addEventListener('change', () => applyFilter());


    // init
    applyFilter();
  </script>

  <?php include 'footer.php'; ?>

</body>

</html>