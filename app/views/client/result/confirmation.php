<title>Paiement Réussi</title>
<style>
    /* div {
        font-family: Arial, sans-serif;
        background-color: #f4f8f7;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    } */

    .confirmation-box {
        background-color: #ffffff;
        border: 1px solid #d4e5dd;
        border-radius: 10px;
        padding: 30px 40px;
        text-align: center;
        position: absolute;
        top: 50%;
        
        transform: translateY(-50%);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .confirmation-box h1 {
        color: #2d7a4b;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .confirmation-box p {
        color: #444;
        font-size: 16px;
    }

    .checkmark {
        font-size: 50px;
        color: #2d7a4b;
        margin-bottom: 15px;
    }

    .btn {
        margin-top: 40px;
        padding: 10px 20px;
        background-color: #2d7a4b;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    }

    .btn:hover {
        background-color: #25653e;
    }
</style>


<div class="confirmation-box">
    <div class="checkmark">✔️</div>
    <h1>Paiement Réussi</h1>
    <p>Merci pour votre achat ! Votre paiement a été traité avec succès.</p>
    <br>
    <a href="/php/tastyfood_mvc/public/plat" class="btn">Retour à l'accueil</a>
</div>