document.addEventListener('DOMContentLoaded', function() {
    // Select the button by its ID
    const myButton = document.getElementById('button');

    // Check if the button actually exists in the HTML
    if (myButton) {
        // Add a click event listener
        myButton.addEventListener('click', () => {
            // Log to the console for debugging (optional, can be removed in production)
            console.log('Bouton "Notre média en ligne" cliqué, redirection vers technologie.php');

            // Redirect the user to the specified page
            window.location.href = 'technologie.php';
        });
    } else {
        // Log a warning if the button isn't found, helpful for debugging
        console.warn('Le bouton avec l\'ID "button" n\'a pas été trouvé dans le DOM.');
    }
});