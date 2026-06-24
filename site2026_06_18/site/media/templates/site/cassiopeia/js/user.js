document.addEventListener('DOMContentLoaded', function() {
  // Gestion des projets
  const tousLesTitres = document.querySelectorAll('.thema_projet_titre');
  const tousLesDetails = document.querySelectorAll('.thema_projet_detail');
  
  tousLesTitres.forEach(titre => {
    titre.style.cursor = 'pointer';
    
    titre.addEventListener('click', function(e) {
      e.stopPropagation();
      const detail = this.nextElementSibling;
      
      // Ferme tous les autres détails sauf celui-ci
      tousLesDetails.forEach(d => {
        if (d !== detail) {
          d.style.display = 'none';
          // Réinitialise l'état visuel des autres titres
          const otherTitle = d.previousElementSibling;
          if (otherTitle) otherTitle.classList.remove('active');
        }
      });
      
      // Bascule l'état courant
      detail.style.display = detail.style.display === 'block' ? 'none' : 'block';
      this.classList.toggle('active');
    });
  });

  // Gestion des tableaux - Version optimisée
  const lignesExpand = document.querySelectorAll('tr.projet_expand');
  
  lignesExpand.forEach(ligne => {
    const titre = ligne.querySelector('h4, h5');
    if (!titre) return;
    
    titre.style.cursor = 'pointer';
    
    titre.addEventListener('click', function(e) {
      e.stopPropagation();
      const nextTr = ligne.nextElementSibling;
      if (!nextTr) return;
      
      const desc = nextTr.querySelector('td.projet_desc');
      if (!desc) return;
      
      // Ferme toutes les autres descriptions
      document.querySelectorAll('td.projet_desc').forEach(d => {
        if (d !== desc) {
          d.style.display = 'none';
          // Réinitialise les flèches des autres lignes
          const otherTr = d.closest('tr')?.previousElementSibling;
          if (otherTr) {
            otherTr.classList.remove('down');
            otherTr.classList.add('right');
          }
        }
      });
      
      // Bascule l'état courant
      const isOpening = desc.style.display !== 'table-cell';
      desc.style.display = isOpening ? 'table-cell' : 'none';
      
      if (isOpening) {
        ligne.classList.remove('right');
        ligne.classList.add('down');
      } else {
        ligne.classList.remove('down');
        ligne.classList.add('right');
      }
    });
  });

  // Fermeture au clic ailleurs
  document.addEventListener('click', function() {
    tousLesDetails.forEach(d => d.style.display = 'none');
    document.querySelectorAll('.thema_projet_titre').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('td.projet_desc').forEach(d => d.style.display = 'none');
    document.querySelectorAll('tr.projet_expand').forEach(tr => {
      tr.classList.remove('down');
      tr.classList.add('right');
    });
  });
});