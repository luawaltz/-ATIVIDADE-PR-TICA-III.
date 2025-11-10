<?php
require_once __DIR__ . '/country_api.php';

$countryData = null;
$error = null;
$searchTerm = $_GET['country'] ?? '';

if (!empty($searchTerm)) {
    [$countryData, $error] = fetchCountryDetails($searchTerm);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌎 Detalhes de Países</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>🌍 Detalhes de Países</h1>
    </header>

    <main>
        <form method="GET" class="search-form">
            <input 
                type="text" 
                name="country" 
                placeholder="Pesquise o nome completo do país (ex: Brazil)" 
                value="<?= htmlspecialchars($searchTerm); ?>" 
                required
                aria-label="Nome do País"
            >
            <button type="submit">Pesquisar</button>
        </form>

        <?php if ($error): ?>
            <p class="error" role="alert"><?= htmlspecialchars($error); ?></p>

        <?php elseif ($countryData): 
            $commonName = $countryData->name->common ?? 'N/A';
            $flagUrl = $countryData->flags->svg ?? $countryData->flags->png ?? '';
        ?>
            <div class="country-card" role="region" aria-labelledby="country-name">
                <h2 id="country-name"><?= htmlspecialchars($commonName); ?></h2>
                
                <div class="flag-container">
                    <img 
                        src="<?= htmlspecialchars($flagUrl); ?>" 
                        alt="Bandeira Nacional do país <?= htmlspecialchars($commonName); ?>"
                        loading="lazy"
                    >
                </div>

                <div class="country-info">
                    <p><strong>Nome Oficial:</strong> <?= htmlspecialchars($countryData->name->official ?? 'N/A'); ?></p>
                    
                    <p><strong>Capital:</strong> 
                        <?php 
                        echo htmlspecialchars(implode(', ', $countryData->capital ?? ['N/A'])); 
                        ?>
                    </p>
                    
                    <p><strong>Continente/Região:</strong> <?= htmlspecialchars($countryData->region ?? 'N/A'); ?></p>
                    
                    <p><strong>População:</strong> <?= number_format($countryData->population ?? 0, 0, ',', '.'); ?></p>
                    
                    <p><strong>Idiomas:</strong>
                        <?php 
                        if (!empty($countryData->languages)) {
                            echo htmlspecialchars(implode(', ', (array)$countryData->languages));
                        } else {
                            echo "N/A";
                        }
                        ?>
                    </p>
                    
                    <p><strong>Moedas:</strong>
                        <?php
                        if (!empty($countryData->currencies)) {
                            $currencyList = [];
                            foreach ($countryData->currencies as $code => $info) {
                                $currencyList[] = htmlspecialchars("{$info->name} ({$code})");
                            }
                            echo implode(' / ', $currencyList);
                        } else {
                            echo "N/A";
                        }
                        ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>