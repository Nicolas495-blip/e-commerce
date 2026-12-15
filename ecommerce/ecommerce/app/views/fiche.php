<?php $p = $produit; ?>
<div class="single-product section">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="left-image">
          <img src="/assets/images/<?= htmlspecialchars($p['photo']) ?>"
               alt="<?= htmlspecialchars($p['nom']) ?>">
        </div>
      </div>
      <div class="col-lg-6 align-self-center">
        <div class="right-content">
          <h4><?= htmlspecialchars($p['nom']) ?></h4>
          <span class="price"><?= number_format($p['prix'], 2, ',', ' ') ?> €</span>
          <ul class="stars">
            <?php for ($i = 1; $i <= (int)$p['note']; $i++): ?>
              <li><i class="fa fa-star"></i></li>
            <?php endfor; ?>
          </ul>
          <span><?= nl2br(htmlspecialchars($p['description'])) ?></span>

          <div class="quantity-content">
            <div class="left-content"><h6>Quantité</h6></div>
            <div class="right-content">
              <div class="quantity buttons_added">
                <input type="button" value="-" class="minus">
                <input type="number" step="1" min="1" value="1" class="input-text qty text">
                <input type="button" value="+" class="plus">
              </div>
            </div>
          </div>

          <div class="total">
            <h4 id="total" data-prix="<?= (float)$p['prix'] ?>">
              Total : <?= number_format($p['prix'], 2, ',', ' ') ?> €
            </h4>
            <div class="main-border-button"><a href="#">Ajouter au panier</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Met à jour le total quand la quantité change (adaptez les sélecteurs au HTML du template)
(function () {
  const qte = document.querySelector('.quantity input.qty');
  const total = document.getElementById('total');
  if (!qte || !total) return;
  const maj = () => {
    const n = Math.max(1, parseInt(qte.value) || 1);
    const t = (n * parseFloat(total.dataset.prix)).toFixed(2).replace('.', ',');
    total.textContent = 'Total : ' + t + ' €';
  };
  document.querySelectorAll('.quantity .plus, .quantity .minus')
    .forEach(b => b.addEventListener('click', () => setTimeout(maj, 0)));
  qte.addEventListener('input', maj);
})();
</script>