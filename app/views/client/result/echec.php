<div class="bg-gray-100 flex items-center justify-center h-screen">

  <div class="bg-white p-8 rounded-lg shadow-md max-w-md text-center">
    <div class="text-red-500 text-6xl mb-4">
      ❌
    </div>
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Échec de la commande</h1>
    <p class="text-gray-600 mb-6">
      Une erreur est survenue lors du traitement de votre commande. <br>
      Veuillez réessayer ou contacter le support client.
    </p>

    <div class="flex justify-center gap-4">
      <!-- <a href="/php/tastyfood_mvc/public/commande/<?= $platId ?>" class="px-5 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
        Réessayer
      </a> -->
      <a href="/php/tastyfood_mvc/public/plat/" class="px-5 py-2 border border-gray-300 rounded hover:bg-gray-100 transition">
        Retour à l'accueil
      </a>
    </div>
  </div>

</div>