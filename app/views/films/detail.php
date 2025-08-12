<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($film['title'] ?? 'Detalhe do Filme') ?></title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<style>
  body {
    background: black url('https://www.transparenttextures.com/patterns/stardust.png');
    color: #f9f9f9;
    min-height: 100vh;
    padding: 2rem 1rem;
  }
  .glass-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(12px);
    border-radius: 30px;
    border: 1.5px solid rgba(255, 255, 255, 0.2);
    box-shadow:
      0 4px 20px rgba(58, 142, 230, 0.3),
      0 0 30px rgba(58, 142, 230, 0.2);
    padding: 2rem;
    user-select: none; 
  }
  h1 {
    text-align: center;
    margin-bottom: 2rem;
    text-shadow: 0 0 10px rgba(58, 142, 230, 0.7);
  }
  .synopsis {
    margin-top: 0.5rem;
    margin-bottom: 2rem;
    font-size: 1.1rem;
    line-height: 1.6;
    white-space: normal;
  }
  a.btn-back {
    display: inline-block;
    margin-top: 2rem;
    background-color: #3a8ee6;
    color: #fff;
    padding: 0.6rem 1.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.2s ease;
    pointer-events: auto; 
  }
  a.btn-back:hover {
    background-color: #2b6ac4;
    transform: scale(1.05);
    color: #fff;
  }

 
  .characters-container {
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid;
    border-image-slice: 1;
    border-width: 2px;
    border-image-source: linear-gradient(to right, #3a8ee6, #e53e3e);
    border-radius: 15px;
    padding: 1rem;
    max-width: 400px;
    margin-top: 0.5rem;
    margin-bottom: 2rem;
  }

  .characters-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem 1rem;
    list-style: none;
    padding-left: 0;
    margin: 0;
  }
  .characters-grid li {
    color: #f9f9f9;
    user-select: none;
    pointer-events: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 600;
    font-size: 0.9rem;
    border-radius: 18px;   
  }

 
  @media (max-width: 576px) {
    .glass-card {
      padding: 1.2rem;
      border-radius: 20px;
      max-width: 100% !important;
    }
    h1 {
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
    }
    .characters-container {
      max-width: 100%;
    }
    .characters-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 0.5rem 0.75rem;
    }
    .characters-grid li {
      white-space: normal;
      pointer-events: none;
      user-select: none;
      font-size: 1rem;
    }
  }


  @media (max-width: 768px) {
    .glass-card {
      max-width: 100% !important;
      padding: 1.5rem;
    }
    .characters-container {
      max-width: 100%;
    }
    .characters-grid {
      grid-template-columns: 1fr; 
      gap: 0.5rem 0.75rem;
    }
  }

 
  .container {
    max-width: 100% !important;
    padding-left: 1rem;
    padding-right: 1rem;
  }
</style>
</head>
<body>

<div class="container">
  <div class="glass-card mx-auto" style="max-width: 720px;">
    <h1><?= htmlspecialchars($film['title'] ?? 'Sem título') ?></h1>

    <p><strong>Nº Episódio:</strong> <?= htmlspecialchars($film['episode_id'] ?? 'Desconhecido') ?></p>

    <p><strong>Sinopse:</strong></p>
    <p class="synopsis"><?= htmlspecialchars(str_replace(["\r", "\n"], ' ', $film['opening_crawl'] ?? 'Sem sinopse')) ?></p>

    <p><strong>Data de lançamento:</strong>
      <?php 
        $timestamp = strtotime($film['release_date'] ?? '');
        echo $timestamp ? date('d/m/Y', $timestamp) : 'Data indisponível';
      ?>
    </p>

    <p><strong>Diretor(a):</strong> <?= htmlspecialchars($film['director'] ?? 'Desconhecido') ?></p>
    <p><strong>Produtor(es):</strong> <?= htmlspecialchars($film['producer'] ?? 'Desconhecido') ?></p>

    <p><strong>Personagens:</strong></p>
    <?php if (!empty($film['character_names'])): ?>
      <div class="characters-container">
        <ul class="characters-grid">
          <?php foreach ($film['character_names'] as $name): ?>
            <li><?= htmlspecialchars($name) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php else: ?>
      <p>Sem personagens listados.</p>
    <?php endif; ?>

    <p><strong>Idade do filme:</strong> <?= htmlspecialchars($idadeFilme) ?></p>

    <a href="/films" class="btn-back">← Voltar à lista</a>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
