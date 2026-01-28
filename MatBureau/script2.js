document.addEventListener("DOMContentLoaded", function() {
    var listeProduits = document.getElementById("liste-produits");
    var totalElement = document.getElementById("total");
    var total = 0;
  
    // Ajouter un produit au panier
    function ajouterAuPanier(nom, prix) {
      var produitElement = document.createElement("li");
      produitElement.textContent = nom + " - " + prix + "€";
      listeProduits.appendChild(produitElement);
      total += prix;
      totalElement.textContent = "Total : " + total + "€";
    }
  
    // Écouter les clics sur les produits
    var produits = document.querySelectorAll(".produit");
    produits.forEach(function(produit) {
      produit.addEventListener("click", function() {
        var nom = produit.getAttribute("data-nom");
        var prix = parseFloat(produit.getAttribute("data-prix"));
        ajouterAuPanier(nom, prix);
      });
    });
  });
  