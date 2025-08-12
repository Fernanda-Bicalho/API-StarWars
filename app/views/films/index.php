<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Catálogo Filmes Star Wars</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    margin: 0;
    min-height: 100vh;
    background: black url('https://www.transparenttextures.com/patterns/stardust.png');
    animation: moveStars 60s linear infinite;
    color: white;
  }

  @keyframes moveStars {
    from { background-position: 0 0; }
    to { background-position: -10000px 5000px; }
  }

  h1 {
    color: #fffbe6;
    text-shadow: 0 0 12px rgba(255, 255, 255, 0.8);
    margin-bottom: 40px;
    font-weight: bold;
    user-select: none; 
    pointer-events: none; 
    animation: titleGlow 4s ease-in-out infinite;
  }

  @keyframes titleGlow {
    0%, 100% { text-shadow: 0 0 12px rgba(255, 255, 255, 0.8); }
    50% { text-shadow: 0 0 20px rgba(255, 255, 200, 1), 0 0 35px rgba(255, 255, 150, 0.8); }
  }

  .carousel-item {
    text-align: center;
  }

 
  .film-card {
    position: relative;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
    border-radius: 30px;
    border: 3px solid transparent;
    color: #f9f9f9;
    margin: auto;
    padding: 2rem;
    max-width: 600px;
    overflow: hidden;
    transition: box-shadow 0.4s ease, border-color 0.4s ease;
    z-index: 0;
  }

  
  .film-card .card-title,
  .film-card .card-text {
    user-select: none;
  }

 
  .film-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
      45deg,
      #3a8ee6,
      #3ae68c,
      #e63a3a,
      #3a8ee6,
      #3ae68c,
      #e63a3a
    );
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    filter: blur(30px);
    opacity: 0.7;
    z-index: -1;
    border-radius: 16px;
  }

  @keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }


  .film-card.color-blue {
    border-color: #3a8ee6;
    box-shadow:
      0 0 12px #3a8ee6,
      0 0 20px #3a8ee6,
      0 0 30px #3a8ee6;
  }
  .film-card.color-green {
    border-color: #3ae68c;
    box-shadow:
      0 0 12px #3ae68c,
      0 0 20px #3ae68c,
      0 0 30px #3ae68c;
  }
  .film-card.color-red {
    border-color: #e63a3a;
    box-shadow:
      0 0 12px #e63a3a,
      0 0 20px #e63a3a,
      0 0 30px #e63a3a;
  }

  .film-card:hover {
    filter: brightness(1.15);
    box-shadow:
      0 0 25px 8px rgba(255, 255, 255, 0.8);
    z-index: 10;
  }

  .card-title {
    font-size: 2rem;
    margin-bottom: 1.5rem;
  }

  .card-text {
    font-size: 1.2rem;
    margin-bottom: 2rem;
  }

  .btn-custom {
    background-color: #ffe066;
    border: none;
    color: #333;
    font-weight: bold;
    border-radius: 50px;
    padding: 12px 28px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    font-size: 1.1rem;
    text-decoration: none;
    display: inline-block;
    margin-top: 1rem;
    user-select: none;
  }

  .btn-custom:hover {
    background-color: #ffdf40;
    transform: scale(1.1);
    color: #111;
  }

  @media (max-width: 768px) {
    .film-card {
      max-width: 90%;
      padding: 1.5rem;
    }
    .card-title {
      font-size: 1.5rem;
    }
    .card-text {
      font-size: 1rem;
      margin-bottom: 1.5rem;
    }
    .btn-custom {
      padding: 10px 20px;
      font-size: 1rem;
    }
  }


footer.container {
  max-width: none;
}


footer .d-flex.flex-wrap {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 2rem; 
  width: 100%;
  margin: 0 auto;
}


footer .d-flex.flex-wrap > .film-card {
  flex: 0 0 100%;
  max-width: 100%;
  box-sizing: border-box;
}


@media (min-width: 576px) {
  footer .d-flex.flex-wrap > .film-card {
    flex: 0 0 calc(50% - 2rem);
    max-width: calc(50% - 2rem);
  }
}

@media (min-width: 992px) {
  footer .d-flex.flex-wrap > .film-card {
    flex: 0 0 calc(25% - 2rem);
    max-width: calc(25% - 2rem);
  }
}

  
</style>
</head>
<body>

<div class="container py-5">
  <h1 class="text-center">Catálogo Filmes Star Wars</h1>

  <div id="filmCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
    <div class="carousel-inner">
      <?php foreach ($films as $index => $film): ?>
        <?php
          preg_match('/\/films\/(\d+)$/', $film['url'], $matches);
          $filmId = $matches[1] ?? null;

          $timestamp = strtotime($film['release_date'] ?? '');
          $releaseDate = $timestamp ? date('d/m/Y', $timestamp) : 'Data indisponível';

          $title = $film['title'] ?? 'Título indisponível';

          $activeClass = $index === 0 ? 'active' : '';

          $colorClass = '';
          switch ($index % 3) {
            case 0: $colorClass = 'color-blue'; break;
            case 1: $colorClass = 'color-green'; break;
            case 2: $colorClass = 'color-red'; break;
          }
        ?>
        <div class="carousel-item <?= $activeClass ?>">
          <div class="film-card <?= $colorClass ?>">
            <h2 class="card-title"><?= htmlspecialchars($title) ?></h2>
            <p class="card-text"><strong>Lançamento:</strong> <?= htmlspecialchars($releaseDate) ?></p>
            <?php if ($filmId): ?>
              <a href="index.php?action=detail&id=<?= urlencode($filmId) ?>" class="btn-custom">Ver Detalhes</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<footer class="container pb-5 mt-5">
  <div class="text-center mt-4">
    <button
      class="btn btn-custom rounded-pill"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#extraContent"
      aria-expanded="false"
      aria-controls="extraContent"
      style="margin-bottom: 1.5rem;"
    >
    Filmes Star Wars
    </button>
  </div>
  <div class="collapse mt-3" id="extraContent">
    
    <div class="d-flex flex-wrap justify-content-center gap-5" style="width: 100%; margin: 0 auto;">
      <?php foreach ($films as $index => $film): ?>
        <?php
          preg_match('/\/films\/(\d+)$/', $film['url'], $matches);
          $filmId = $matches[1] ?? null;

          $timestamp = strtotime($film['release_date'] ?? '');
          $releaseDate = $timestamp ? date('d/m/Y', $timestamp) : 'Data indisponível';

          $colorClass = '';
          switch ($index % 3) {
            case 0: $colorClass = 'color-blue'; break;
            case 1: $colorClass = 'color-green'; break;
            case 2: $colorClass = 'color-red'; break;
          }
        ?>
        <div class="film-card <?= $colorClass ?>" style="width: 22rem; min-height: 300px; padding: 1.5rem 2rem; display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 2rem;"><?= htmlspecialchars($film['title']) ?></h2>
            <p class="card-text" style="font-size: 1.4rem; margin-bottom: 1.5rem;"><small>Lançamento: <?= htmlspecialchars($releaseDate) ?></small></p>
          </div>
          <?php if ($filmId): ?>
            <a href="index.php?action=detail&id=<?= urlencode($filmId) ?>" class="btn-custom" style="padding: 14px 32px; font-size: 1.1rem; align-self: center;">Detalhes</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</footer>
</body>
</html>
