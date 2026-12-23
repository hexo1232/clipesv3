<?php
// lista_precos.php — lista de preços independente, incluída no index.php
// Uso no index.php: include "lista_precos.php";  (dentro de uma tag php)
//
// ════════════════════════════════════════════════════════════════════════════
//  ✏️  EDITA APENAS ESTA SECÇÃO (CONFIGURAÇÃO)
// ════════════════════════════════════════════════════════════════════════════
//  - A numeração dos filmes é AUTOMÁTICA e contínua entre categorias.
//  - Para adicionar um filme: acrescenta uma linha  ['Nome do filme', preço],
//  - Para adicionar uma categoria: copia um bloco ['nome' => ..., 'filmes' => [...]]
//  - Para remover: apaga a linha ou o bloco.
// ════════════════════════════════════════════════════════════════════════════

$lista_config = [
    'titulo'        => 'MENU',
    'subtitulo'     => 'EXCLUSIVE CONTENT',
    'aberta_inicio' => false,        // true = a lista aparece já aberta; false = recolhida
    'moeda'         => '$',

    // Rodapé
    'total_pastas'  => 53,           // número mostrado no rodapé; null = conta os filmes da lista
    'preco_total'   => 250,          // "All for $250"

    'categorias' => [
        [
            'nome'   => 'CATEGORY 1',
            'filmes' => [
                ['Filme', 10],
                ['Filme', 10],
                ['Filme', 10],
            ],
        ],
        [
            'nome'   => 'CATEGORY 2',
            'filmes' => [
                ['Filme', 10],
                ['Filme', 10],
            ],
        ],
        [
            'nome'   => 'CATEGORY 3',
            'filmes' => [
                ['Filme', 10],
                ['Filme', 10],
            ],
        ],
        [
            'nome'   => 'CATEGORY 4',
            'filmes' => [
                ['Filme', 10],
                ['Filme', 10],
            ],
        ],
        [
            'nome'   => 'CATEGORY 5',
            'filmes' => [
                ['Filme', 10],
                ['Filme', 10],
            ],
        ],
        [
            'nome'   => 'CATEGORY 6',
            'filmes' => [
                ['Filme', 10],
                ['Filme', 10],
            ],
        ],
    ],
];

// ════════════════════════════════════════════════════════════════════════════
//  A PARTIR DAQUI NÃO É PRECISO EDITAR
// ════════════════════════════════════════════════════════════════════════════

if (!function_exists('lp_preco')) {
    function lp_preco($valor, string $moeda): string
    {
        $v = (float) $valor;
        $txt = (floor($v) == $v) ? number_format($v, 0) : number_format($v, 2);
        return $moeda . $txt;
    }
}

$lp = $lista_config;
$lp_total_filmes = 0;
foreach ($lp['categorias'] as $c) {
    $lp_total_filmes += count($c['filmes']);
}
$lp_total_pastas = $lp['total_pastas'] ?? $lp_total_filmes;
$lp_contador     = 0; // numeração automática, contínua entre categorias
?>

<style>
.pl-wrap { margin: 34px 0 0; }

.pl-box {
    background: rgba(24,10,12,0.88);
    border: 1px solid var(--border, rgba(255,255,255,0.10));
    border-radius: 22px;
    box-shadow: var(--shadow, 0 30px 90px rgba(0,0,0,0.6));
    overflow: hidden;
}

.pl-box > summary {
    list-style: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 20px 24px;
    user-select: none;
}
.pl-box > summary::-webkit-details-marker { display: none; }

.pl-head { display: flex; flex-direction: column; gap: 4px; }
.pl-head strong {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    letter-spacing: 3px;
    color: #fff;
}
.pl-head span {
    font-size: 0.74rem;
    font-weight: 800;
    letter-spacing: 2.6px;
    color: var(--gold, #ffb84d);
}

.pl-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.14);
    background: rgba(255,255,255,0.08);
    color: #fff;
    font-size: 0.82rem;
    font-weight: 900;
    white-space: nowrap;
}
.pl-toggle i { transition: transform .25s ease; }
.pl-box[open] .pl-toggle i { transform: rotate(180deg); }
.pl-box[open] .pl-toggle .pl-t-open  { display: none; }
.pl-box:not([open]) .pl-toggle .pl-t-close { display: none; }

.pl-body {
    padding: 4px 24px 24px;
    border-top: 1px solid rgba(255,255,255,0.07);
}

.pl-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 18px;
    margin-top: 20px;
}

.pl-cat {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px;
    padding: 16px 18px;
}
.pl-cat h4 {
    font-size: 0.78rem;
    font-weight: 900;
    letter-spacing: 2px;
    color: var(--red2, #f87171);
    text-transform: uppercase;
    margin: 0 0 10px;
    padding-bottom: 9px;
    border-bottom: 1px dashed rgba(255,255,255,0.14);
}

.pl-cat ul { list-style: none; margin: 0; padding: 0; }
.pl-cat li {
    display: flex;
    align-items: baseline;
    gap: 8px;
    padding: 6px 0;
    font-size: 0.92rem;
    color: rgba(255,255,255,0.86);
}
.pl-num   { min-width: 28px; font-weight: 900; color: var(--muted, #9a9aab); }
.pl-nome  { flex: 1; }
.pl-preco { font-weight: 900; color: var(--gold, #ffb84d); white-space: nowrap; }

.pl-foot {
    margin-top: 22px;
    padding: 18px 20px;
    border-radius: 16px;
    text-align: center;
    background: rgba(220,38,38,0.12);
    border: 1px solid rgba(220,38,38,0.35);
}
.pl-foot p { margin: 0; color: rgba(255,255,255,0.86); font-size: 0.95rem; }
.pl-foot .pl-all {
    margin-top: 8px;
    font-size: 1.5rem;
    font-weight: 900;
    color: #fff;
}
.pl-foot .pl-all b { color: var(--gold, #ffb84d); }

@media (max-width: 760px) {
    .pl-box > summary { padding: 16px 16px; }
    .pl-body { padding: 4px 14px 18px; }
    .pl-head strong { font-size: 1.25rem; }
    .pl-toggle .pl-t-open, .pl-toggle .pl-t-close { font-size: 0.78rem; }
}
</style>

<section class="pl-wrap" id="price-list">
    <details class="pl-box"<?= !empty($lp['aberta_inicio']) ? ' open' : '' ?>>
        <summary>
            <div class="pl-head">
                <strong><?= htmlspecialchars($lp['titulo']) ?></strong>
                <span><?= htmlspecialchars($lp['subtitulo']) ?></span>
            </div>
            <span class="pl-toggle">
                <span class="pl-t-open">View price list</span>
                <span class="pl-t-close">Hide</span>
                <i class="fas fa-chevron-down"></i>
            </span>
        </summary>

        <div class="pl-body">
            <div class="pl-grid">
                <?php foreach ($lp['categorias'] as $cat): ?>
                    <div class="pl-cat">
                        <h4><?= htmlspecialchars($cat['nome']) ?></h4>
                        <ul>
                            <?php foreach ($cat['filmes'] as $filme): ?>
                                <?php $lp_contador++; ?>
                                <li>
                                    <span class="pl-num"><?= $lp_contador ?>-</span>
                                    <span class="pl-nome"><?= htmlspecialchars($filme[0]) ?></span>
                                    <span class="pl-preco"><?= htmlspecialchars(lp_preco($filme[1], $lp['moeda'])) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="pl-foot">
                <p>All folders in the Menu are available (<?= (int) $lp_total_pastas ?> Folders)</p>
                <p class="pl-all">All for <b><?= htmlspecialchars(lp_preco($lp['preco_total'], $lp['moeda'])) ?></b></p>
            </div>
        </div>
    </details>
</section>
