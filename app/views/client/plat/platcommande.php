<div class="bg-gray-100 min-h-screen flex items-center justify-center">
  <?php /* var_dump($plat); */ ?>
  <div class="bg-white shadow-lg rounded-lg p-8 max-w-2xl w-full">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Commande de plat</h2>

    <!-- Produit -->
    <div class="flex items-center gap-6 mb-6">
      <img src="https://via.placeholder.com/100" alt="Produit" class="w-28 h-28 rounded object-cover border">
      <div>
        <h3 class="text-lg font-semibold text-gray-700"><?= $plat->nom ?></h3>
        <p class="text-sm text-gray-500"><?= $plat->description ?></p>
        <p class="text-green-600 font-bold mt-2" >Prix unitaire : <span id="unitPrice"><?= $plat->prix ?></span> DH</p>
      </div>
    </div>

    <!-- Formulaire de commande -->
     
    <form class="space-y-6" action="/php/tastyfood_mvc/public/plat/commande/<?= $plat->id ?>" method="POST">
      <!-- Quantité -->
      <div>
        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantité :</label>
        <input type="number" id="quantity" name="quantite" min="1" max="50" value="1" class="w-24 border rounded px-3 py-2 text-center" required>
      </div>

      <!-- Total -->
      <div class="text-lg font-semibold text-gray-800">
        Total : <span id="totalPrice"></span> DH
      </div>

      <!-- Bouton de validation -->
      <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded font-semibold">
        Valider la commande
      </button>
    </form>
  </div>

  <script>
    const unitPrice = <?= json_encode((float)$plat->prix) ?>; // Prix unitaire en DH
    const quantityInput = document.getElementById("quantity").value;
    const totalPriceElement = document.getElementById("totalPrice");
console.log(unitPrice);
console.log(quantityInput);
console.log(totalPriceElement);



    quantityInput.addEventListener("input", () => {
      const quantity = parseInt(quantityInput) || 1;
      const total = unitPrice * quantity;
      //totalPriceElement.innerHTML = total.toFixed(2);
      document.getElementById("totalPrice").innerHTML = total.toFixed(2);
    });
  </script>
</div>