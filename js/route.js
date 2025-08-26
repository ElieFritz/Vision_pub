
function initializeEvaluationButton() {
    
    const evaluationBtn = document.getElementById('evaluationGratuiteBtn');
    
    
    if (evaluationBtn) {
    
    evaluationBtn.addEventListener('click', () => {
    
    console.log('Bouton "Notre médias" cliqué, redirection vers technologie.php');
    
    window.location.href = 'technologie.php';
    
    });
    
    }
    
    }



