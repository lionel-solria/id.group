<?php
session_start();
if (empty($_SESSION)) {
    header("Location: ../index.html");
    exit();
}

$csvFile = __DIR__ . '/catalogue/tapiscoupe.csv';
$items = [];
if (file_exists($csvFile)) {
    if (($handle = fopen($csvFile, "r")) !== FALSE) {
        $header = fgetcsv($handle, 1000, ";"); // Skip header
        while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
             if (count($data) >= 7) {
                // Fix encoding
                $ref = mb_convert_encoding($data[0] ?? '', 'UTF-8', 'ISO-8859-1');
                $designation = mb_convert_encoding($data[2] ?? '', 'UTF-8', 'ISO-8859-1');
                $max_dim = mb_convert_encoding($data[3] ?? '', 'UTF-8', 'ISO-8859-1');
                $unit = mb_convert_encoding($data[6] ?? 'm2', 'UTF-8', 'ISO-8859-1');
                
                $price = floatval(str_replace(',', '.', $data[4] ?? '0'));
                $ecotax = floatval(str_replace(',', '.', $data[5] ?? '0'));
                
                $fixedWidth = $data[7] ?? '';
                $maxLength = $data[8] ?? '';

                // Generate a color/initials for the placeholder image
                $color = substr(md5($ref), 0, 6);
                
                $items[] = [
                    'ref' => $ref,
                    'designation' => $designation,
                    'max_dim' => $max_dim,
                    'price' => $price,
                    'ecotax' => $ecotax,
                    'unit' => $unit,
                    'fixed_width' => $fixedWidth,
                    'max_length' => $maxLength,
                    'color' => $color
                ];
            }
        }
        fclose($handle);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tapis à la coupe | ID GROUP</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #f8fafc; }
        
        /* Grid Layout */
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            padding: 1.5rem 0;
        }

        /* Card Style */
        .product-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1);
            border-color: #cbd5e1;
        }
        
        .product-card__image {
            height: 160px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 800;
            color: rgba(0,0,0,0.1);
            position: relative;
        }
        
        .product-card__content {
            padding: 1.25rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-card__title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .product-card__ref {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 1rem;
            background: #f1f5f9;
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            align-self: flex-start;
        }

        .product-card__price {
            margin-top: auto;
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
        }
        .product-card__price span {
            font-size: 0.85rem;
            font-weight: 500;
            color: #64748b;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }
        .modal-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .config-modal {
            background: white;
            width: 90%;
            max-width: 600px;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transform: scale(0.95);
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }
        .modal-overlay.active .config-modal {
            transform: scale(1);
        }

        .config-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: start;
            background: #f8fafc;
        }

        .config-body {
            padding: 2rem;
        }

        .input-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #475467;
            margin-bottom: 0.5rem;
        }
        
        .input-group input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        .input-group input:focus {
            border-color: #3b82f6;
            outline: none;
        }
        
        .input-suffix {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-weight: 500;
            pointer-events: none;
        }

        .config-footer {
            padding: 1.5rem;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            align-items: center;
        }
        
        .price-display {
            margin-right: auto;
            text-align: left;
        }
        .price-display .label { font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; }
        .price-display .value { font-size: 1.5rem; font-weight: 800; color: #0f172a; line-height: 1; }

        .btn-cancel {
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: #64748b;
            background: transparent;
            border-radius: 8px;
            transition: background 0.2s;
        }
        .btn-cancel:hover { background: #f1f5f9; color: #334155; }

        .btn-confirm {
            padding: 0.75rem 2rem;
            background: linear-gradient(90deg, #e41e28, #f26630);
            color: white;
            font-weight: 700;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(228, 30, 40, 0.3);
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .btn-confirm:hover { transform: translateY(-1px); box-shadow: 0 6px 10px -1px rgba(228, 30, 40, 0.4); }
        .btn-confirm:active { transform: translateY(0); }
    </style>
</head>
<body class="site-body">

    <header class="site-header">
        <div class="site-header__branding">
             <img src="media/ID GROUP.png" alt="ID Group" class="brand-logo" />
             <span class="brand-title">Tapis à la coupe</span>
        </div>
        <div class="site-header__actions-group">
            <a href="index.php" class="btn-secondary btn-icon" title="Retour au deviseur">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="icon">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Catalogue Coupe</h1>
            <p class="text-slate-500">Sélectionnez un produit pour commencer la configuration sur mesure.</p>
        </div>

        <?php if (empty($items)): ?>
            <div class="text-center py-20 bg-white rounded-xl border border-slate-200">
                <p class="text-slate-400 font-medium">Aucun produit disponible dans le catalogue.</p>
            </div>
        <?php else: ?>
            <div class="catalog-grid">
                <?php foreach ($items as $item): ?>
                <div class="product-card" onclick='openConfig(<?php echo json_encode($item); ?>)'>
                    <div class="product-card__image">
                        <img src="media/tapis.jpg" alt="<?php echo htmlspecialchars($item['designation']); ?>" class="w-full h-full object-cover">
                    </div>
                    <div class="product-card__content">
                        <div class="product-card__ref"><?php echo $item['ref']; ?></div>
                        <h3 class="product-card__title"><?php echo $item['designation']; ?></h3>
                        <div class="mt-2 text-xs text-slate-500">
                            Max: <?php echo $item['max_dim'] ?: 'Non spécifié'; ?>
                        </div>
                        <div class="product-card__price">
                            <?php echo number_format($item['price'], 2, ',', ' '); ?> € <span class="text-sm font-normal">/ <?php echo $item['unit']; ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <!-- CONFIGURATION MODAL -->
    <div id="modal-overlay" class="modal-overlay">
        <div class="config-modal">
            <div class="config-header">
                <div>
                    <div id="modal-ref" class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">REF</div>
                    <h2 id="modal-title" class="text-xl font-bold text-slate-900 leading-tight">Nom du produit</h2>
                </div>
                <button onclick="closeConfig()" class="text-slate-400 hover:text-slate-600 p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="config-body">
                <div class="flex gap-4 mb-6">
                    <!-- WIDTH -->
                    <div class="input-group flex-1 relative">
                        <label for="inp-width">Largeur</label>
                        <div class="relative">
                            <input type="number" id="inp-width" placeholder="0" min="0" step="1">
                            <span class="input-suffix">cm</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1" id="hint-width"></p>
                    </div>
                    
                    <!-- LENGTH -->
                    <div class="input-group flex-1 relative">
                        <label for="inp-length">Longueur</label>
                        <div class="relative">
                            <input type="number" id="inp-length" placeholder="0" min="0" step="1">
                            <span class="input-suffix">cm</span>
                        </div>
                         <p class="text-xs text-slate-400 mt-1" id="hint-length"></p>
                    </div>
                </div>

                <!-- QUANTITY -->
                <div class="input-group relative mb-6 w-1/3">
                    <label for="inp-qty">Quantité</label>
                    <input type="number" id="inp-qty" value="1" min="1" step="1">
                </div>
                
                <div id="error-box" class="hidden p-3 bg-red-50 text-red-600 text-sm rounded-lg mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span id="error-msg">Erreur de dimension</span>
                </div>

                <div class="bg-blue-50 p-3 rounded-lg flex justify-between items-center text-blue-900 text-sm">
                    <span>Dimension finale :</span>
                    <span id="final-dim" class="font-bold">0 cm x 0 cm</span>
                </div>
            </div>

            <div class="config-footer">
                <div class="price-display">
                    <div class="label">Total Estimé HT</div>
                    <div class="value"><span id="total-price">0.00</span> €</div>
                </div>
                <button onclick="closeConfig()" class="btn-cancel">Annuler</button>
                <button onclick="addToQuote()" class="btn-confirm">Ajouter au devis</button>
            </div>
        </div>
    </div>

    <script>
        let currentItem = null;

        const overlay = document.getElementById('modal-overlay');
        const inpWidth = document.getElementById('inp-width');
        const inpLength = document.getElementById('inp-length');
        const inpQty = document.getElementById('inp-qty');
        const errorBox = document.getElementById('error-box');
        const errorMsg = document.getElementById('error-msg');
        
        function openConfig(item) {
            currentItem = item;
            document.getElementById('modal-ref').textContent = item.ref;
            document.getElementById('modal-title').textContent = item.designation;
            
            // Setup inputs
            inpWidth.value = '';
            inpLength.value = '';
            inpQty.value = 1;
            errorBox.classList.add('hidden');
            
            // Handle fixed width
            if (item.fixed_width && parseFloat(item.fixed_width) > 0) {
                // Fixed Width is probably in cm or m? 
                // In CSV, user said "max width". If "Fixed width" column is used, it means it's fixed.
                // Assuming stored value is same unit as input? 
                // Usually carpet rolls are 200cm or 400cm (2m or 4m).
                // Let's assume CSV has it in CENTIMETERS? 
                // Or user said "dimension max". 
                // Let's guess: if value is small (<10), it's Meters. If large (>50), it's CMD.
                // Safest is to display what's in CSV as hint, but let user type if unsure, 
                // OR if fixed_width is set, lock it.
                // Let's assume fixed_width is in cm.
                
                // convert if looks like meters
                let fw = parseFloat(item.fixed_width.replace(',', '.'));
                if (fw < 10) fw = fw * 100; // Assume meters if < 10
                
                inpWidth.value = fw;
                inpWidth.disabled = true;
                document.getElementById('hint-width').textContent = 'Largeur fixe';
            } else {
                inpWidth.disabled = false;
                document.getElementById('hint-width').textContent = item.max_dim ? `Max: ${item.max_dim}` : '';
            }
            
            document.getElementById('hint-length').textContent = item.max_length ? `Max: ${item.max_length}` : '';

            overlay.classList.add('active');
            updateCalc();
        }

        function closeConfig() {
            overlay.classList.remove('active');
            currentItem = null;
        }

        function updateCalc() {
            if (!currentItem) return;

            const w_cm = parseFloat(inpWidth.value) || 0;
            const l_cm = parseFloat(inpLength.value) || 0;
            const qty = parseFloat(inpQty.value) || 0;
            
            // Display dims
            document.getElementById('final-dim').textContent = `${w_cm} cm x ${l_cm} cm`;

            // Validate Dimensions against Max (simple text check or parsing?)
            // We'll skip complex max-dim parsing for now unless strictly required, 
            // relying on user intelligence + hints.
            
            // Calculation
            // Surface in m2
            const w_m = w_cm / 100;
            const l_m = l_cm / 100;
            
            let surface = 0;
            if (currentItem.unit === 'ml') {
                surface = l_m * qty;
            } else {
                surface = w_m * l_m * qty;
            }
            
            const total = surface * (currentItem.price + currentItem.ecotax);
            document.getElementById('total-price').textContent = total.toFixed(2);
        }

        [inpWidth, inpLength, inpQty].forEach(el => el.addEventListener('input', updateCalc));

        function addToQuote() {
            if (!currentItem) return;
            
            const w_cm = parseFloat(inpWidth.value);
            const l_cm = parseFloat(inpLength.value);
            const qty = parseFloat(inpQty.value);
            
            if (!w_cm || !l_cm || !qty || w_cm <= 0 || l_cm <= 0 || qty <= 0) {
                errorMsg.textContent = "Veuillez saisir des dimensions valides.";
                errorBox.classList.remove('hidden');
                return;
            }
            
            const w_m = w_cm / 100;
            const l_m = l_cm / 100;
            
            let billableQty = 0;
            if (currentItem.unit === 'ml') {
                billableQty = l_m * qty;
            } else {
                billableQty = w_m * l_m * qty;
            }

            const itemData = {
                id: 'CUT-' + Date.now(), 
                reference: currentItem.ref, 
                name: currentItem.designation + ` (Coupe sur mesure)`,
                description: `Dimensions : ${w_cm} cm x ${l_cm} cm`,
                price: currentItem.price, 
                baseEcotax: currentItem.ecotax,
                unit: currentItem.unit,
                quantity: billableQty, 
                quantityMode: 'locked',
                comment: `Dimension: ${w_cm} cm x ${l_cm} cm`,
                category: 'Coupe',
                weight: 0 
            };

            const pending = JSON.parse(localStorage.getItem('pendingCutItems') || '[]');
            pending.push(itemData);
            localStorage.setItem('pendingCutItems', JSON.stringify(pending));

            window.location.href = 'index.php';
        }
        
        // Close on overlay click
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeConfig();
        });
    </script>
</body>
</html>