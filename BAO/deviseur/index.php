<?php
session_start();
if (empty($_SESSION)) {
  header("Location: ../index.html");
  exit();
}
$sessionData = json_encode($_SESSION);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Générateur de devis</title>
  <link rel="stylesheet" href="css/new-design.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
    rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"
    referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"
    referrerpolicy="no-referrer"></script>
  <script src="https://unpkg.com/split.js/dist/split.min.js" defer></script>
  <script>
    window.PHP_SESSION_DATA = <?php echo $sessionData ?: '{}'; ?>;
  </script>
  <script src="js/app.js" type="module" defer></script>
</head>

<body class="site-body">
  <!-- HEADER GLOBAL -->
  <header class="app-header" id="app-header">
    <div class="header-left">
      <div class="app-branding">
        <img src="media/ID GROUP.png" alt="ID Group" class="app-logo" />
      </div>

      <!-- Barre de recherche -->
      <div class="search-box">
        <input id="search" type="search" placeholder="Rechercher un produit..." />
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
          stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>

      <!-- Filtre Catégorie -->
      <select id="category-filter-select" class="header-select">
        <option value="">Toutes les catégories</option>
      </select>

      <!-- Sélecteur de Colonnes -->
      <div class="column-selector">
        <span class="label">Affichage :</span>
        <select id="grid-columns-select" class="header-select compact">
          <option value="2">2</option>
          <option value="3" selected>3</option>
          <option value="4">4</option>
          <option value="5">5</option>
        </select>
      </div>
    </div>

    <div class="header-center">
      <!-- Widget Identité Client -->
      <div id="client-identity" class="client-identity-widget" hidden>
        <div class="flex flex-col">
          <div class="flex items-center gap-2">
            <span id="client-identity-company" class="client-name"></span>
            <span id="client-identity-discount" class="discount-badge" hidden>-<span
                id="header-discount"></span>%</span>
          </div>
          <span id="client-identity-contact-name" class="client-contact"></span>
        </div>
        <!-- Hidden fields required by app.js -->
        <span id="client-identity-email" hidden></span>
        <span id="client-identity-phone" hidden></span>
        <span id="client-identity-meta" hidden></span>
      </div>
    </div>

    <div class="header-right">
      <!-- Webhook Switch -->
      <div class="webhook-switch-container">
        <label class="switch">
          <input type="checkbox" id="webhookToggle" checked>
          <span class="slider"></span>
        </label>
        <div class="switch-labels">
          <span id="envLabel" class="prod-label">PROD</span>
          <span class="env-sublabel">ENV</span>
        </div>
      </div>

      <!-- Actions -->
      <a id="btn-coupe-redirect" href="coupe.php" class="btn-prominent" title="Tapis à la coupe">
        <svg class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
        </svg>
        <span>Tapis à la Coupe</span>
      </a>

      <button id="generate-pdf" class="btn-primary btn-icon" title="Imprimer PDF">
        <svg class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
        </svg>
      </button>

      <button id="submit-order" class="btn-prominent-success" title="Recevoir mon devis et commander" disabled>
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Recevoir mon Devis</span>
      </button>

      <!-- Hidden webhook trigger -->
      <button id="send-order-webhook" hidden></button>

      <!-- Hidden file input for restore -->
      <input id="restore-cart-input" type="file" accept="application/json" hidden />


      <!-- Mobile Toggle (Footer access) -->
      <button id="mobile-view-toggle" class="btn-secondary btn-icon" hidden>
        <svg class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5" />
        </svg>
      </button>
    </div>
  </header>

  <!-- MAIN LAYOUT -->
  <main class="app-layout">
    <div id="main-layout" class="main-layout flex gap-4 h-full p-4">

      <!-- SIDEBAR: DEVIS -->
      <aside id="quote-panel" class="quote-sidebar rounded-2xl shadow-lg border border-slate-200">
        <div class="quote-panel__content flex flex-col h-full bg-white rounded-2xl overflow-hidden">

          <!-- Header Sidebar -->
          <header class="p-4 border-b border-slate-100 flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <h2 class="text-xl font-bold text-secondary">Devis en cours</h2>
              <span class="quote-count text-xs font-bold px-2 py-1 bg-blue-100 text-blue-700 rounded-full"
                id="quote-count-badge" hidden>0</span>
            </div>

            <!-- Actions Rapides -->
            <div class="grid grid-cols-3 gap-2">
              <button id="save-cart"
                class="flex flex-col items-center justify-center p-2 rounded hover:bg-slate-50 text-slate-600 transition-colors text-xs gap-1 border border-slate-200"
                title="Sauvegarder ce devis (fichier)">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                </svg>
                <span>Sauvegarder</span>
              </button>
              <button id="restore-cart"
                class="flex flex-col items-center justify-center p-2 rounded hover:bg-slate-50 text-slate-600 transition-colors text-xs gap-1 border border-slate-200"
                title="Charger un devis existant">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                <span>Restaurer</span>
              </button>
              <button id="clear-cart"
                class="flex flex-col items-center justify-center p-2 rounded hover:bg-red-50 text-red-500 transition-colors text-xs gap-1 border border-red-100"
                title="Tout supprimer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>Vider</span>
              </button>
            </div>

            <input type="text" id="quote-subject"
              class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm"
              placeholder="Sujet / Référence commande..." />
          </header>

          <!-- Liste des articles -->
          <div id="quote-list" class="flex-1 overflow-y-auto p-2 space-y-2"></div>

          <!-- Empty State -->
          <div id="quote-empty"
            class="flex flex-1 flex-col items-center justify-center p-6 text-center text-sm text-slate-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mb-2" fill="none"
              viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6l4 2" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            </svg>
            <p>Votre devis est vide.</p>
          </div>

          <!-- Commentaire -->
          <div class="p-4 border-t border-slate-100">
            <textarea id="general-comment"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none"
              placeholder="Commentaire général..." rows="2"></textarea>
          </div>

          <!-- Totaux -->
          <footer class="quote-summary-panel border-t border-slate-200 p-4 bg-slate-50">
            <dl class="space-y-2 text-sm text-slate-600">

              <!-- Total HT -->
              <div class="flex items-center justify-between">
                <dt>Total HT</dt>
                <dd id="summary-net" class="font-semibold text-slate-900">0,00 €</dd>
              </div>

              <!-- Eco-participation -->
              <div class="flex items-center justify-between">
                <dt class="text-slate-500">dont Éco-participation</dt>
                <dd id="summary-ecotax" class="text-slate-500">0,00 €</dd>
              </div>

              <!-- TVA -->
              <div class="flex items-center justify-between">
                <dt>TVA (20%)</dt>
                <dd id="summary-vat">0,00 €</dd>
              </div>

              <!-- Remise Control (Input only) -->
              <div class="flex items-center justify-between gap-3 pt-2 border-t border-slate-200">
                <dt class="flex-1">Remise globale (%)</dt>
                <dd>
                  <input id="discount" type="number" min="0" max="100" value="0"
                    class="h-7 w-16 text-center rounded border border-slate-200 bg-white text-sm" />
                </dd>
              </div>

              <!-- Total TTC -->
              <div class="flex items-center justify-between text-base font-bold text-secondary pt-2">
                <dt>Total TTC</dt>
                <dd id="summary-total">0,00 €</dd>
              </div>

              <!-- Hidden fields for compatibility if needed -->
              <div style="display:none">
                <span id="summary-products"></span>
                <span id="summary-discount"></span>
              </div>

            </dl>
          </footer>
        </div>
      </aside>

      <!-- PANNEAU CATALOGUE -->
      <section id="catalogue-panel" class="flex-1 flex flex-col min-w-0">
        <div
          class="catalog-scroll-area flex-1 overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-sm p-4">
          <div id="product-feedback" class="hidden mb-4 p-4 rounded bg-amber-50 text-amber-800"></div>
          <div id="product-grid" class="products-grid"></div>
        </div>
      </section>

    </div>
  </main>

  <!-- TEMPLATES -->
  <template id="product-card-template">
    <article class="product-card">
      <div class="product-image-frame">
        <img class="product-image" alt="" />
        <div class="product-reference-badge">
          <span class="product-reference"></span>
        </div>
      </div>
      <div class="card-body">
        <div class="flex items-center gap-2 mb-2">
          <span class="product-category-badge"></span>
          <span class="score-badge" data-score="NR"></span>
        </div>
        <h3 class="product-name"></h3>
        <p class="product-description" style="display:none"></p>
        <div class="product-actions">
          <div class="product-price-block">
            <span class="product-price-original"
              style="text-decoration: line-through; font-size: 0.8rem; color: #94a3b8;"></span>
            <span class="product-price-discounted"></span>
            <span class="price-unit product-unit"></span>
            <span class="product-ecotax text-[0.65rem] text-amber-600 font-semibold"></span>
            <span class="product-weight" style="display:none"></span>
          </div>

          <div class="flex gap-2">
            <button class="view-details btn-secondary btn-icon" title="Voir détails">
              <svg class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
            <button class="add-to-quote btn-primary btn-icon" title="Ajouter au devis">
              <svg class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </article>
  </template>

  <template id="quote-item-template">
    <div class="quote-item" data-expanded="false">
      <!-- Summary Row -->
      <div class="quote-summary flex justify-between items-start w-full">
        <div class="flex-1 cursor-pointer toggle-details-area">
          <div class="flex items-center gap-2">
            <span class="summary-chevron text-slate-400">►</span>
            <span class="quote-reference text-xs font-bold text-slate-500 uppercase"></span>
          </div>
          <span class="quote-name block font-semibold text-secondary text-sm mt-1"></span>
        </div>
        <div class="flex flex-col items-end">
          <div class="flex items-center gap-2 mb-1">
            <span class="text-xs bg-slate-100 px-2 py-0.5 rounded font-bold text-slate-600">x<span
                data-role="summary-quantity"></span></span>
            <span class="summary-total font-bold text-primary text-sm" data-role="summary-total"></span>
          </div>
          <button class="remove-item text-xs text-red-500 hover:underline">Retirer</button>
        </div>
      </div>

      <!-- Details Row (Hidden by default) -->
      <div class="quote-details hidden mt-3 pt-3 border-t border-slate-100">
        <div class="grid grid-cols-2 gap-2 text-xs text-slate-500 mb-2">
          <span>Unité: <span data-role="quantity-unit"></span></span>
          <span>Poids: <span class="quote-weight"></span></span>
        </div>

        <!-- Quantity Control -->
        <div class="quantity-control flex items-center justify-between bg-slate-50 p-2 rounded-lg mb-2">
          <span class="text-xs font-semibold">Qté:</span>
          <div class="flex items-center gap-2">
            <button class="qty-btn decrease">-</button>
            <span data-role="quantity-value" class="font-bold text-sm w-8 text-center"></span>
            <button class="qty-btn increase">+</button>
          </div>
        </div>

        <!-- Area Inputs (if needed) -->
        <div class="area-controls hidden bg-slate-50 p-2 rounded-lg mb-2" data-mode="area">
          <div class="flex gap-2 mb-1">
            <label class="flex-1 text-xs">L (m) <input type="number" min="0" step="0.01"
                class="length-input w-full border border-slate-300 rounded px-1" /></label>
            <label class="flex-1 text-xs">l (m) <input type="number" min="0" step="0.01"
                class="width-input w-full border border-slate-300 rounded px-1" /></label>
          </div>
          <p class="text-xs text-right">Surf: <span data-role="quantity-value"></span> m²</p>
        </div>

        <!-- Prices -->
        <div class="price-details text-xs bg-slate-50 p-2 rounded-lg">
          <div class="flex justify-between"><span>PU HT:</span> <span class="unit-price"></span></div>
          <div class="flex justify-between text-amber-600"><span>Ecotaxe:</span> <span class="line-ecotax"></span></div>
          <div class="flex justify-between font-bold border-t border-slate-200 mt-1 pt-1"><span>Total Ligne:</span>
            <span class="line-total-with-ecotax"></span>
          </div>
        </div>

        <textarea class="quote-comment w-full mt-2 text-xs border border-slate-200 rounded p-2"
          placeholder="Note..."></textarea>
      </div>
    </div>
  </template>

  <!-- MODALS -->
  <div id="product-modal" class="modal-backdrop" aria-hidden="true" hidden>
    <div class="modal-card">
      <button id="product-modal-close" class="modal-close-btn">×</button>
      <div class="modal-content">
        <div class="modal-img-col">
          <img id="product-modal-image" src="" alt="" />
        </div>
        <div class="modal-info-col">
          <h3 id="product-modal-title"></h3>
          <p id="product-modal-reference" class="text-xs font-bold text-slate-400 uppercase mt-1"></p>
          <div id="product-modal-description" class="mt-4 text-sm text-slate-600"></div>

          <div class="modal-meta-grid mt-4">
            <div class="meta-item">
              <span class="label">Unité</span>
              <span id="product-modal-unit" class="value"></span>
            </div>
            <div class="meta-item">
              <span class="label">Ecotaxe</span>
              <span id="product-modal-ecotax" class="value text-amber-600"></span>
            </div>
            <div class="meta-item">
              <span class="label">Poids</span>
              <span id="product-modal-weight" class="value"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="save-cart-modal" class="modal-backdrop" hidden>
    <div class="modal-card small">
      <form id="save-cart-form">
        <h3>Sauvegarder le panier</h3>
        <input type="text" id="save-cart-name" placeholder="Nom du projet..." required />
        <div class="modal-actions">
          <button type="button" id="save-cart-cancel" class="btn-secondary">Annuler</button>
          <button type="submit" class="btn-primary">Sauvegarder</button>
        </div>
      </form>
    </div>
  </div>

  <div id="order-confirmation-modal" class="modal-backdrop" hidden>
    <div class="modal-card">
      <button id="order-confirmation-close" class="modal-close-btn">×</button>
      <div class="flex flex-col gap-6">
        <div class="border-b border-slate-100 pb-4">
          <h2 class="text-2xl font-bold text-slate-800">Confirmation de la demande</h2>
          <p class="text-slate-500 mt-1">Veuillez vérifier le contenu de votre devis avant validation.</p>
        </div>

        <div class="bg-slate-50 rounded-xl p-6 border border-slate-100">
          <h3 class="font-bold text-sm text-slate-700 mb-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            RÉCAPITULATIF DE VOTRE SÉLECTION
          </h3>
          <ul id="order-confirmation-list" class="space-y-2 mb-4 max-h-48 overflow-y-auto pr-2 custom-scrollbar">
            <!-- Items injected via JS -->
          </ul>
          <div class="flex justify-between items-center pt-4 border-t border-slate-200">
            <span class="font-bold text-slate-600">Total HT Estimé</span>
            <span id="order-confirmation-total" class="font-extrabold text-xl text-primary"></span>
          </div>
        </div>

        <div class="bg-blue-50 rounded-xl p-5 border border-blue-100">
          <h3 class="font-bold text-blue-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            PROCHAINES ÉTAPES
          </h3>
          <div class="space-y-4">
            <div class="flex gap-4">
              <div
                class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                1</div>
              <div>
                <p class="font-semibold text-slate-800">Réception du Devis</p>
                <p class="text-sm text-slate-600">Vous allez recevoir un email contenant votre devis officiel.</p>
              </div>
            </div>
            <div class="flex gap-4">
              <div
                class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                2</div>
              <div>
                <p class="font-semibold text-slate-800">Signature Électronique</p>
                <p class="text-sm text-slate-600">Cet email contient un <strong class="text-blue-700">lien
                    sécurisé</strong> pour signer numériquement le document.</p>
              </div>
            </div>
            <div class="flex gap-4">
              <div
                class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                3</div>
              <div>
                <p class="font-semibold text-slate-800">Validation de Commande</p>
                <p class="text-sm text-slate-600">Votre commande sera définitivement validée <strong
                    class="text-blue-700">uniquement après cette signature</strong>.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3 mt-2">
          <button id="order-confirmation-cancel" class="btn-secondary px-6">Retour</button>
          <button id="order-confirmation-confirm" class="btn-prominent-success px-8 shadow-lg shadow-green-100">
            Confirmer et Recevoir le Devis
          </button>
        </div>
      </div>
    </div>
  </div>

  <footer id="site-footer" class="site-footer hidden">
    <!-- Footer content if needed -->
  </footer>

</body>

</html>